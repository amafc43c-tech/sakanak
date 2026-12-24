@extends('layouts.app')

@section('title', 'Admin Dashboard · Sakanak')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <div class="bg-white rounded-2xl p-6 border border-sky-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Admin Dashboard (Full System Overview)</h1>
            <p class="text-sm text-slate-600 mt-1">
                Logged in as {{ auth()->user()->name }} — approve owners, review listings, manage platform bookings, users, and commission.
            </p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl border border-rose-300 text-rose-600 hover:bg-rose-50 text-xs font-bold self-start sm:self-auto cursor-pointer">
                Lock Admin Data
            </button>
        </form>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-sky-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Owners Pending Approval:</div>
            <div class="text-3xl font-extrabold text-sky-500 mt-1">{{ $pendingOwners->count() }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sky-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Published Listings:</div>
            <div class="text-3xl font-extrabold text-sky-500 mt-1">{{ $publishedCount }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sky-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Bookings This Month:</div>
            <div class="text-3xl font-extrabold text-sky-500 mt-1">{{ $bookingsThisMonth }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sky-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Monthly Commission:</div>
            <div class="text-3xl font-extrabold text-sky-500 mt-1">{{ number_format($monthlyCommission) }} EGP</div>
        </div>
    </div>

    <!-- Owners Pending Approval -->
    <div class="bg-white rounded-2xl border border-sky-200 shadow-sm overflow-hidden">
        <div class="bg-sky-100/80 border-b border-sky-200 px-5 py-3 font-extrabold text-sm text-slate-900">Owners Pending Approval ({{ $pendingOwners->count() }})</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-sky-100 bg-sky-50/50 text-xs font-bold text-slate-600">
                        <th class="py-3 px-4">Name</th>
                        <th class="py-3 px-4">Phone</th>
                        <th class="py-3 px-4">Address</th>
                        <th class="py-3 px-4">Doc Preview</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4 text-right">Buttons</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100">
                    @forelse ($pendingOwners as $owner)
                        @php
                            $ownerListing = $owner->apartments->first();
                            $scan = $ownerListing?->contract;
                        @endphp
                        <tr>
                            <td class="py-3.5 px-4 font-bold text-slate-900">{{ $owner->name }}</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $owner->phone }}</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $ownerListing->title ?? 'No listing yet' }}</td>
                            <td class="py-3.5 px-4">
                                @if ($scan && $scan->isImage())
                                    <a href="{{ route('admin.contracts.view', $scan) }}" target="_blank">
                                        <img src="{{ route('admin.contracts.view', $scan) }}" alt="Contract scan" class="w-10 h-8 object-cover rounded border border-sky-200" />
                                    </a>
                                @elseif ($scan)
                                    <a href="{{ route('admin.contracts.view', $scan) }}" target="_blank" class="w-12 h-8 rounded custom-img-slot text-[10px] font-bold">PDF</a>
                                @else
                                    <div class="w-12 h-8 rounded custom-img-slot text-[10px] font-bold">Doc</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                @if ($owner->created_at->isToday())
                                    Today
                                @elseif ($owner->created_at->isYesterday())
                                    Yesterday
                                @else
                                    {{ $owner->created_at->format('Y/m/d') }}
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.owners.decide', $owner) }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="decision" value="approved" />
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-400 hover:bg-sky-500 text-white text-xs font-bold cursor-pointer">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.owners.decide', $owner) }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="decision" value="rejected" />
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-300 text-rose-600 text-xs font-bold cursor-pointer">Reject</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 px-4 text-sm text-slate-500">No owners are waiting for approval.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Latest Listings -->
    <div class="bg-white rounded-2xl border border-sky-200 shadow-sm overflow-hidden">
        <div class="bg-sky-100/80 border-b border-sky-200 px-5 py-3 font-extrabold text-sm text-slate-900">Latest Listings (Review &amp; Publish)</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-sky-100 bg-sky-50/50 text-xs font-bold text-slate-600">
                        <th class="py-3 px-4">Name</th>
                        <th class="py-3 px-4">Address</th>
                        <th class="py-3 px-4">Amount Size</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Buttons</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100">
                    @forelse ($listings as $listing)
                        <tr>
                            <td class="py-3.5 px-4 font-bold text-slate-900">{{ $listing->title }}</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $listing->owner->name }}</td>
                            <td class="py-3.5 px-4 text-slate-800">{{ number_format((float) $listing->price_per_bed) }} EGP / bed</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold
                                    @class([
                                        'bg-emerald-100 text-emerald-700' => $listing->review_status === 'published',
                                        'bg-amber-100 text-amber-800' => $listing->review_status === 'pending',
                                        'bg-rose-100 text-rose-700' => $listing->review_status === 'rejected',
                                    ])">
                                    {{ $listing->review_status === 'published' ? 'Published' : ($listing->review_status === 'pending' ? 'Pending Review' : 'Rejected') }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.apartments.review', $listing) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-400 hover:bg-sky-500 text-white text-xs font-bold cursor-pointer">Review</button>
                                </form>
                                @if ($listing->review_status === 'rejected')
                                    <form method="POST" action="{{ route('admin.apartments.destroy', $listing) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-300 text-rose-600 text-xs font-bold cursor-pointer">Delete</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.apartments.hide', $listing) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-sky-200 text-slate-700 text-xs font-bold cursor-pointer">Hide</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 px-4 text-sm text-slate-500">No listings yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Latest Bookings -->
    <div class="bg-white rounded-2xl border border-sky-200 shadow-sm overflow-hidden">
        <div class="bg-sky-100/80 border-b border-sky-200 px-5 py-3 font-extrabold text-sm text-slate-900">Latest Platform Bookings</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-sky-100 bg-sky-50/50 text-xs font-bold text-slate-600">
                        <th class="py-3 px-4">Bookings ID</th>
                        <th class="py-3 px-4">Product</th>
                        <th class="py-3 px-4">Amount</th>
                        <th class="py-3 px-4">Commission (50%)</th>
                        <th class="py-3 px-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100">
                    @forelse ($bookings as $booking)
                        <tr>
                            <td class="py-3.5 px-4 font-bold text-slate-900">{{ $booking->code }}</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $booking->product }}</td>
                            <td class="py-3.5 px-4 text-slate-800">{{ number_format((float) $booking->amount) }} EGP</td>
                            <td class="py-3.5 px-4 text-slate-800">{{ number_format((float) $booking->commission) }} EGP</td>
                            <td class="py-3.5 px-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $booking->status === 'Completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">{{ $booking->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 px-4 text-sm text-slate-500">No bookings yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-2xl bg-sky-100/90 border border-sky-200 px-5 py-3.5 text-xs sm:text-sm text-slate-700">
        <strong class="font-extrabold text-slate-900">System Admin Access:</strong> You have full access to view, manage, and audit all data across students, owners, and listings.
    </div>

</section>
@endsection
