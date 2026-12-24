<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\Booking;
use App\Models\Contract;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $monthBookings = Booking::query()
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->get();

        $pendingOwners = User::query()
            ->where('role', User::ROLE_OWNER)
            ->where('owner_status', 'pending')
            ->withCount('apartments')
            ->with('apartments.contract')
            ->latest()
            ->get();

        return view('admin.dashboard', [
            'pendingOwners' => $pendingOwners,
            'listings' => Apartment::query()
                ->with('owner')
                ->latest()
                ->limit(15)
                ->get(),
            'bookings' => Booking::query()->latest()->limit(15)->get(),
            'publishedCount' => Apartment::where('review_status', Apartment::REVIEW_PUBLISHED)->count(),
            'bookingsThisMonth' => $monthBookings->count(),
            'monthlyCommission' => $monthBookings->sum(fn ($booking) => (float) $booking->commission),
        ]);
    }

    public function decideOwner(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === User::ROLE_OWNER, 404);

        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
        ]);

        $user->update(['owner_status' => $data['decision']]);

        return redirect()
            ->route('admin.index')
            ->with('status', $user->name.' was '.$data['decision'].'.');
    }

    public function reviewApartment(Request $request, Apartment $apartment): RedirectResponse
    {
        $apartment->update(['review_status' => Apartment::REVIEW_PUBLISHED]);

        return redirect()->route('admin.index')->with('status', $apartment->title.' is published.');
    }

    public function hideApartment(Request $request, Apartment $apartment): RedirectResponse
    {
        $apartment->update(['review_status' => Apartment::REVIEW_PENDING]);

        return redirect()->route('admin.index')->with('status', $apartment->title.' was moved back to pending review.');
    }

    public function destroyApartment(Request $request, Apartment $apartment): RedirectResponse
    {
        foreach ($apartment->photos as $photo) {
            Storage::disk('uploads')->delete($photo->path);
        }

        if ($apartment->video_path) {
            Storage::disk('uploads')->delete($apartment->video_path);
        }

        if ($apartment->contract) {
            Storage::disk('local')->delete($apartment->contract->path);
        }

        $title = $apartment->title;
        $apartment->delete();

        return redirect()->route('admin.index')->with('status', $title.' was deleted.');
    }

    public function viewContract(Request $request, Contract $contract): StreamedResponse
    {
        $disk = Storage::disk('local');

        abort_unless($disk->exists($contract->path), 404);

        return $disk->response($contract->path, $contract->original_name, [
            'Content-Type' => $contract->mime_type ?: 'application/octet-stream',
        ]);
    }
}
