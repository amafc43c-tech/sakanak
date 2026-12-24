<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\ApartmentPhoto;
use App\Models\Booking;
use App\Models\Contract;
use App\Models\Offer;
use App\Models\VisitRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OwnerController extends Controller
{
    public function index(Request $request): View
    {
        $owner = $request->user();

        $apartments = $owner->apartments()
            ->withCount('photos')
            ->with('contract')
            ->latest()
            ->get();

        $apartmentIds = $apartments->pluck('id');

        return view('owner.dashboard', [
            'apartments' => $apartments,
            'visitRequests' => VisitRequest::query()
                ->with('apartment')
                ->whereIn('apartment_id', $apartmentIds)
                ->latest()
                ->get(),
            'offers' => Offer::query()
                ->with(['apartment', 'student'])
                ->where('owner_id', $owner->id)
                ->latest()
                ->get(),
            'statuses' => Apartment::STATUSES,
            'availableCount' => $apartments->filter->isAvailable()->count(),
            'bookedCount' => $apartments->filter->isBooked()->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $owner = $request->user();

        if ($owner->owner_status === 'rejected') {
            return back()->withErrors(['title' => 'Your owner account was not approved, so you cannot publish new listings.']);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'rooms' => ['required', 'string', 'max:60'],
            'price' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'status' => ['required', Rule::in(Apartment::STATUSES)],
            'category' => ['required', Rule::in(Apartment::CATEGORIES)],
            'university' => ['required', 'string', 'max:80'],
            'location' => ['nullable', 'string', 'max:80'],
            'details' => ['nullable', 'string', 'max:160'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'max:5120'],
            'video' => ['nullable', 'file', 'mimes:mp4,mov,webm,avi', 'max:51200'],
        ]);

        $apartment = $owner->apartments()->create([
            'title' => $data['title'],
            'location' => $data['location'] ?? null,
            'details' => $data['details'] ?? null,
            'rooms' => $data['rooms'],
            'category' => $data['category'],
            'university' => $data['university'],
            'beds_label' => $data['status'],
            'price_per_bed' => $data['price'],
            'triple_price' => $data['price'],
            'double_price' => $data['price'],
            'inspection_date' => now()->addDays(7)->toDateString(),
            'status' => $data['status'],
            'review_status' => Apartment::REVIEW_PENDING,
            'paused' => false,
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $position => $photo) {
                $path = $photo->store('photos/'.$apartment->id, 'uploads');

                ApartmentPhoto::create([
                    'apartment_id' => $apartment->id,
                    'path' => $path,
                    'position' => $position,
                ]);
            }
        }

        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $apartment->update([
                'video_path' => $video->store('videos/'.$apartment->id, 'uploads'),
                'video_original_name' => $video->getClientOriginalName(),
            ]);
        }

        return redirect()
            ->route('owner.index')
            ->with('status', 'Listing "'.$apartment->title.'" saved. It stays in review until an admin publishes it.');
    }

    public function cycleStatus(Request $request, Apartment $apartment): RedirectResponse
    {
        $this->authorizeOwner($request, $apartment);

        $apartment->update([
            'status' => $apartment->nextStatus(),
            'paused' => false,
        ]);

        return redirect()->route('owner.index')->with('status', 'Status updated to '.$apartment->status.'.');
    }

    public function togglePause(Request $request, Apartment $apartment): RedirectResponse
    {
        $this->authorizeOwner($request, $apartment);

        $apartment->update(['paused' => ! $apartment->paused]);

        return redirect()
            ->route('owner.index')
            ->with('status', $apartment->title.($apartment->paused ? ' is paused.' : ' is live again.'));
    }

    public function uploadContract(Request $request, Apartment $apartment): RedirectResponse
    {
        $this->authorizeOwner($request, $apartment);

        $request->validate([
            'contract' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $file = $request->file('contract');
        $path = $file->store('contracts/'.$apartment->id, 'local');

        $existing = $apartment->contract;

        if ($existing) {
            Storage::disk('local')->delete($existing->path);
            $existing->delete();
        }

        Contract::create([
            'apartment_id' => $apartment->id,
            'owner_id' => $request->user()->id,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
        ]);

        return redirect()
            ->route('owner.index')
            ->with('status', 'Lease contract scan uploaded for '.$apartment->title.'.');
    }

    public function viewContract(Request $request, Contract $contract): StreamedResponse
    {
        abort_unless($contract->owner_id === $request->user()->id, 403);

        return $this->streamContract($contract);
    }

    public function decideVisit(Request $request, VisitRequest $visitRequest): RedirectResponse
    {
        abort_unless($visitRequest->apartment->owner_id === $request->user()->id, 403);

        $data = $request->validate([
            'decision' => ['required', Rule::in(['Accepted', 'Rejected'])],
        ]);

        $visitRequest->update(['status' => $data['decision']]);

        return redirect()
            ->route('owner.index')
            ->with('status', 'Request from '.$visitRequest->student_name.' marked '.$data['decision'].'.');
    }

    public function acceptOffer(Request $request, Offer $offer): RedirectResponse
    {
        $this->authorizeOwnerOffer($request, $offer);

        $offer->update(['status' => Offer::ACCEPTED]);

        Booking::create([
            'code' => Booking::nextCode(),
            'apartment_id' => $offer->apartment_id,
            'product' => $offer->apartment->title,
            'student_name' => $offer->student->name,
            'amount' => $offer->amount,
            'commission' => round((float) $offer->amount * Booking::COMMISSION_RATE, 2),
            'status' => 'Awaiting Signature',
        ]);

        return redirect()
            ->route('owner.index')
            ->with('status', 'Offer accepted at '.number_format((float) $offer->amount).' EGP. A booking was created.');
    }

    public function rejectOffer(Request $request, Offer $offer): RedirectResponse
    {
        $this->authorizeOwnerOffer($request, $offer);

        $offer->update(['status' => Offer::REJECTED]);

        return redirect()->route('owner.index')->with('status', 'Offer rejected.');
    }

    public function counterOffer(Request $request, Offer $offer): RedirectResponse
    {
        $this->authorizeOwnerOffer($request, $offer);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        Offer::create([
            'apartment_id' => $offer->apartment_id,
            'student_id' => $offer->student_id,
            'owner_id' => $offer->owner_id,
            'parent_id' => $offer->id,
            'amount' => $data['amount'],
            'bed_type' => $offer->bed_type,
            'message' => $data['message'] ?? null,
            'from_role' => 'owner',
            'status' => Offer::PENDING,
        ]);

        $offer->update(['status' => Offer::COUNTERED]);

        return redirect()
            ->route('owner.index')
            ->with('status', 'Counter-offer of '.number_format((float) $data['amount']).' EGP sent to the student.');
    }

    private function authorizeOwner(Request $request, Apartment $apartment): void
    {
        abort_unless($apartment->owner_id === $request->user()->id, 403);
    }

    private function authorizeOwnerOffer(Request $request, Offer $offer): void
    {
        abort_unless($offer->owner_id === $request->user()->id, 403);
        abort_unless($offer->isPending(), 403);
    }

    private function streamContract(Contract $contract): StreamedResponse
    {
        $disk = Storage::disk('local');

        abort_unless($disk->exists($contract->path), 404);

        return $disk->response($contract->path, $contract->original_name, [
            'Content-Type' => $contract->mime_type ?: 'application/octet-stream',
        ]);
    }
}
