<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\Booking;
use App\Models\Offer;
use App\Models\VisitRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();

        $search = trim((string) $request->query('q', ''));
        $maxPrice = (int) $request->query('price', 0);
        $category = (string) $request->query('cat', 'ALL');
        $university = (string) $request->query('uni', 'ALL');

        $apartments = Apartment::query()
            ->with('photos')
            ->where('review_status', Apartment::REVIEW_PUBLISHED)
            ->where('paused', false)
            ->where('status', '!=', 'Fully Booked')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', '%'.$search.'%')
                        ->orWhere('location', 'like', '%'.$search.'%')
                        ->orWhere('details', 'like', '%'.$search.'%');
                });
            })
            ->when($maxPrice > 0, fn ($query) => $query->where('price_per_bed', '<=', $maxPrice))
            ->when($category !== 'ALL', fn ($query) => $query->where('category', $category))
            ->when($university !== 'ALL', fn ($query) => $query->where('university', $university))
            ->orderBy('price_per_bed')
            ->get();

        $selected = $apartments->firstWhere('id', (int) $request->query('apt')) ?? $apartments->first();

        $offers = Offer::query()
            ->with('apartment')
            ->where('student_id', $student->id)
            ->latest()
            ->limit(20)
            ->get();

        $universities = Apartment::query()
            ->where('review_status', Apartment::REVIEW_PUBLISHED)
            ->distinct()
            ->orderBy('university')
            ->pluck('university');

        return view('student.index', [
            'apartments' => $apartments,
            'selected' => $selected,
            'offers' => $offers,
            'universities' => $universities,
            'search' => $search,
            'maxPrice' => $maxPrice,
            'category' => $category,
            'university' => $university,
            'visitRequests' => VisitRequest::query()
                ->with('apartment')
                ->where('student_id', $student->id)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    public function requestVisit(Request $request, Apartment $apartment): RedirectResponse
    {
        $data = $request->validate([
            'visit_date' => ['required', 'date'],
            'bed_type' => ['required', Rule::in(['Triple', 'Double'])],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        $student = $request->user();

        VisitRequest::create([
            'apartment_id' => $apartment->id,
            'student_id' => $student->id,
            'student_name' => $student->name,
            'bed_type' => $data['bed_type'],
            'message' => $data['message'] ?? 'Visit requested from the student panel',
            'visit_date' => $data['visit_date'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('student.index', ['apt' => $apartment->id])
            ->with('status', 'Visit requested for '.$apartment->title.' on '.$data['visit_date'].'.');
    }

    public function storeOffer(Request $request, Apartment $apartment): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'bed_type' => ['required', Rule::in(['Triple', 'Double'])],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        $student = $request->user();

        Offer::create([
            'apartment_id' => $apartment->id,
            'student_id' => $student->id,
            'owner_id' => $apartment->owner_id,
            'amount' => $data['amount'],
            'bed_type' => $data['bed_type'],
            'message' => $data['message'] ?? null,
            'from_role' => 'student',
            'status' => Offer::PENDING,
        ]);

        return redirect()
            ->route('student.index', ['apt' => $apartment->id])
            ->with('status', 'Offer sent to the owner: '.number_format((float) $data['amount']).' EGP.');
    }

    public function acceptOffer(Request $request, Offer $offer): RedirectResponse
    {
        abort_unless($offer->student_id === $request->user()->id, 403);
        abort_unless($offer->from_role === 'owner' && $offer->isPending(), 403);

        $offer->update(['status' => Offer::ACCEPTED]);

        Booking::create([
            'code' => Booking::nextCode(),
            'apartment_id' => $offer->apartment_id,
            'product' => $offer->apartment->title,
            'student_name' => $request->user()->name,
            'amount' => $offer->amount,
            'commission' => round((float) $offer->amount * Booking::COMMISSION_RATE, 2),
            'status' => 'Awaiting Signature',
        ]);

        return redirect()
            ->route('student.index', ['apt' => $offer->apartment_id])
            ->with('status', 'Counter-offer accepted. The owner was notified and a booking was created.');
    }

    public function counterOffer(Request $request, Offer $offer): RedirectResponse
    {
        abort_unless($offer->student_id === $request->user()->id, 403);
        abort_unless($offer->from_role === 'owner' && $offer->isPending(), 403);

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
            'from_role' => 'student',
            'status' => Offer::PENDING,
        ]);

        $offer->update(['status' => Offer::COUNTERED]);

        return redirect()
            ->route('student.index', ['apt' => $offer->apartment_id])
            ->with('status', 'Your counter-offer was sent to the owner.');
    }
}
