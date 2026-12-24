@extends('layouts.app')

@section('title', 'Owner Dashboard · Sakanak')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <div class="bg-white rounded-2xl p-6 border border-sky-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Owner Dashboard (Property Owner)</h1>
            <p class="text-sm text-slate-600 mt-1">Upload apartment photos and video tour, publish listings, upload the scanned lease contract, track your apartment status, and manage student requests and price offers.</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl border border-sky-300 text-sky-700 hover:bg-sky-50 text-xs font-bold self-start sm:self-auto cursor-pointer">
                Switch Account / Role
            </button>
        </form>
    </div>

    @if (auth()->user()->owner_status === 'pending')
        <div class="rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 text-sm font-semibold">
            Your owner account is waiting for admin approval. Your listings stay in review until an admin publishes them.
        </div>
    @elseif (auth()->user()->owner_status === 'rejected')
        <div class="rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm font-semibold">
            Your owner account was not approved by the admin, so new listings cannot be published.
        </div>
    @endif

    <!-- Add New Property -->
    <div class="bg-white rounded-2xl border border-sky-200 p-6 shadow-sm space-y-4">
        <h2 class="text-base font-extrabold text-sky-700">+ Add New Property (Photos, Video Tour &amp; Apartment Status)</h2>

        <form method="POST" action="{{ route('owner.apartments.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input name="title" type="text" required value="{{ old('title') }}" placeholder="Property Title / Address (e.g., 3-Room Apt — Damaris)"
                       class="px-3.5 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 text-sm" />
                <input name="rooms" type="text" required value="{{ old('rooms') }}" placeholder="Rooms &amp; Area (e.g., 3 Rooms · 110 sqm)"
                       class="px-3.5 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 text-sm" />
                <input name="price" type="number" min="1" step="50" required value="{{ old('price') }}" placeholder="Price per Bed (EGP)"
                       class="px-3.5 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 text-sm" />
                <select name="status" class="px-3.5 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 text-sm">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status') === $status)>Status: {{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <select name="category" class="px-3.5 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 text-sm">
                    <option value="Youth" @selected(old('category') === 'Youth')>Category: Youth</option>
                    <option value="Girls" @selected(old('category') === 'Girls')>Category: Girls</option>
                </select>
                <input name="university" type="text" required value="{{ old('university') }}" placeholder="Nearest University (e.g., Minia University)"
                       class="px-3.5 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 text-sm" />
                <input name="location" type="text" value="{{ old('location') }}" placeholder="Short label (e.g., Damaris · 120m)"
                       class="px-3.5 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 text-sm" />
                <input name="details" type="text" value="{{ old('details') }}" placeholder="Details (e.g., Damaris · Building 7 · 3rd Floor · 110 sqm)"
                       class="px-3.5 py-2.5 rounded-xl border border-sky-200 bg-sky-50/40 text-sm" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-xl border border-sky-200 bg-sky-50/50 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-800">Upload Apartment Photos (up to 5 photos)</span>
                        <label class="px-3 py-1 rounded-lg bg-sky-400 hover:bg-sky-500 text-white text-xs font-bold cursor-pointer">
                            Select Photos
                            <input type="file" name="photos[]" accept="image/*" multiple class="hidden" onchange="showFileCount(this, 'photo-count')" />
                        </label>
                    </div>
                    <div class="grid grid-cols-5 gap-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <div class="h-14 rounded-lg custom-img-slot text-[10px] font-bold">Photo {{ $i }}</div>
                        @endfor
                    </div>
                    <div id="photo-count" class="text-xs font-semibold text-sky-700"></div>
                </div>

                <div class="rounded-xl border border-sky-200 bg-sky-50/50 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-800">Upload Apartment Video Tour</span>
                        <label class="px-3 py-1 rounded-lg bg-sky-400 hover:bg-sky-500 text-white text-xs font-bold cursor-pointer">
                            Select Video
                            <input type="file" name="video" accept="video/*" class="hidden" onchange="showVideoName(this, 'video-slot')" />
                        </label>
                    </div>
                    <div id="video-slot" class="h-14 rounded-xl custom-img-slot text-xs font-semibold px-3">
                        Add your apartment video tour file here (no video attached yet)
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-400 hover:bg-sky-500 text-white font-bold text-sm transition cursor-pointer">
                    Publish Listing with Photos &amp; Video
                </button>
            </div>
        </form>
    </div>

    <!-- 3 KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-sky-200 p-5 shadow-sm">
            <div class="text-sm font-bold text-slate-800">My Listings</div>
            <div class="text-xs text-slate-500 mt-1">{{ $apartments->count() }} properties (Yours only)</div>
        </div>
        <div class="bg-white rounded-2xl border border-sky-200 p-5 shadow-sm">
            <div class="text-sm font-bold text-slate-800">Student Requests</div>
            <div class="text-xs text-slate-500 mt-1">{{ $visitRequests->where('status', 'pending')->count() }} pending of {{ $visitRequests->count() }} requests on your property</div>
        </div>
        <div class="bg-white rounded-2xl border border-sky-200 p-5 shadow-sm">
            <div class="text-sm font-bold text-slate-800">Apartment Status Overview</div>
            <div class="text-xs text-slate-500 mt-1">{{ $availableCount }} Available · {{ $bookedCount }} Booked</div>
        </div>
    </div>

    <!-- My Property Listings -->
    <div class="bg-white rounded-2xl border border-sky-200 shadow-sm overflow-hidden">
        <div class="bg-sky-400 text-white px-5 py-3 font-bold text-sm">My Property Listings &amp; Apartment Status Tracker</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-sky-100 bg-sky-50/60 text-xs font-bold text-slate-600">
                        <th class="py-3 px-4">Property &amp; Media</th>
                        <th class="py-3 px-4">Rooms</th>
                        <th class="py-3 px-4">Price per</th>
                        <th class="py-3 px-4">Apartment Status</th>
                        <th class="py-3 px-4">Review</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100">
                    @forelse ($apartments as $apartment)
                        <tr>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $apartment->title }}</div>
                                <div class="text-xs text-slate-500">
                                    {{ $apartment->photos_count }} Photos ·
                                    {{ $apartment->video_original_name ? 'Video: '.$apartment->video_original_name : 'Video slot ready' }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $apartment->rooms }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800">{{ number_format((float) $apartment->price_per_bed) }} EGP</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold
                                    @class([
                                        'bg-slate-100 text-slate-600' => $apartment->paused,
                                        'bg-emerald-100 text-emerald-700' => ! $apartment->paused && str_contains($apartment->status, 'Available'),
                                        'bg-amber-100 text-amber-800' => ! $apartment->paused && ! str_contains($apartment->status, 'Available'),
                                    ])">
                                    {{ $apartment->paused ? 'Paused' : $apartment->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold
                                    @class([
                                        'bg-emerald-100 text-emerald-700' => $apartment->review_status === 'published',
                                        'bg-amber-100 text-amber-800' => $apartment->review_status === 'pending',
                                        'bg-rose-100 text-rose-700' => $apartment->review_status === 'rejected',
                                    ])">{{ ucfirst($apartment->review_status) }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                                <form method="POST" action="{{ route('owner.apartments.status', $apartment) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-400 hover:bg-sky-500 text-white text-xs font-bold cursor-pointer">Update Status</button>
                                </form>
                                <form method="POST" action="{{ route('owner.apartments.pause', $apartment) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-300 text-rose-600 text-xs font-bold cursor-pointer">{{ $apartment->paused ? 'Resume' : 'Pause' }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 px-4 text-sm text-slate-500">No listings yet. Add your first property above.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Lease contract scans -->
    <div class="bg-white rounded-2xl border border-sky-200 shadow-sm overflow-hidden">
        <div class="bg-sky-400 text-white px-5 py-3 font-bold text-sm">Lease Contract Scan (PDF or photo of the signed contract)</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-sky-100 bg-sky-50/60 text-xs font-bold text-slate-600">
                        <th class="py-3 px-4">Property</th>
                        <th class="py-3 px-4">Uploaded Scan</th>
                        <th class="py-3 px-4 text-right">Upload / Replace</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100">
                    @forelse ($apartments as $apartment)
                        <tr>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $apartment->title }}</td>
                            <td class="py-3.5 px-4">
                                @if ($apartment->contract)
                                    <a href="{{ route('owner.contracts.view', $apartment->contract) }}" target="_blank" class="font-semibold text-sky-700 hover:underline">
                                        {{ $apartment->contract->original_name }}
                                    </a>
                                    <div class="text-xs text-slate-500">
                                        @if ($apartment->contract->size_bytes >= 1024)
                                            {{ number_format($apartment->contract->size_bytes / 1024) }} KB
                                        @else
                                            {{ number_format($apartment->contract->size_bytes) }} B
                                        @endif
                                        · uploaded {{ $apartment->contract->updated_at->format('Y/m/d') }}
                                    </div>
                                @else
                                    <span class="text-xs font-semibold text-slate-500">No scan uploaded yet</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <form method="POST" action="{{ route('owner.apartments.contract', $apartment) }}" enctype="multipart/form-data" class="flex items-center justify-end gap-2">
                                    @csrf
                                    <input type="file" name="contract" accept="application/pdf,image/*" required class="text-xs" />
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-500 hover:bg-sky-600 text-white text-xs font-bold cursor-pointer">Upload Scan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-4 px-4 text-sm text-slate-500">Add a property first, then upload its signed contract scan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Student Requests -->
    <div class="bg-white rounded-2xl border border-sky-200 shadow-sm overflow-hidden">
        <div class="bg-sky-400 text-white px-5 py-3 font-bold text-sm">Student Requests Received on Your Property ({{ $visitRequests->count() }} Requests)</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-sky-100 bg-sky-50/60 text-xs font-bold text-slate-600">
                        <th class="py-3 px-4">Name</th>
                        <th class="py-3 px-4">Property</th>
                        <th class="py-3 px-4">Bed Type</th>
                        <th class="py-3 px-4">Message</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100">
                    @forelse ($visitRequests as $visitRequest)
                        <tr>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $visitRequest->student_name }}</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $visitRequest->apartment->title }}</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $visitRequest->bed_type }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $visitRequest->message }}</td>
                            <td class="py-3.5 px-4 text-right">
                                @if ($visitRequest->status === 'pending')
                                    <form method="POST" action="{{ route('owner.requests.decide', $visitRequest) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="decision" value="Accepted" />
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-400 hover:bg-sky-500 text-white text-xs font-bold mr-1 cursor-pointer">Accept</button>
                                    </form>
                                    <form method="POST" action="{{ route('owner.requests.decide', $visitRequest) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="decision" value="Rejected" />
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-300 text-rose-600 text-xs font-bold cursor-pointer">Reject</button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $visitRequest->status === 'Accepted' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $visitRequest->status }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 px-4 text-sm text-slate-500">No student requests yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Price negotiations -->
    <div class="bg-white rounded-2xl border border-sky-200 shadow-sm overflow-hidden">
        <div class="bg-sky-400 text-white px-5 py-3 font-bold text-sm">Price Negotiations with Students ({{ $offers->count() }})</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-sky-100 bg-sky-50/60 text-xs font-bold text-slate-600">
                        <th class="py-3 px-4">Student</th>
                        <th class="py-3 px-4">Property</th>
                        <th class="py-3 px-4">Bed</th>
                        <th class="py-3 px-4">Offer</th>
                        <th class="py-3 px-4">Sent By</th>
                        <th class="py-3 px-4">Message</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100">
                    @forelse ($offers as $offer)
                        <tr>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $offer->student->name }}</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $offer->apartment->title }}</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $offer->bed_type }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-800">{{ number_format((float) $offer->amount) }} EGP</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $offer->from_role === 'owner' ? 'You' : 'Student' }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $offer->message }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold
                                    @class([
                                        'bg-amber-100 text-amber-800' => $offer->status === 'pending',
                                        'bg-emerald-100 text-emerald-700' => $offer->status === 'accepted',
                                        'bg-rose-100 text-rose-700' => $offer->status === 'rejected',
                                        'bg-slate-100 text-slate-600' => $offer->status === 'countered',
                                    ])">{{ ucfirst($offer->status) }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-right align-top">
                                @if ($offer->status === 'pending' && $offer->from_role === 'student')
                                    <div class="flex flex-col items-end gap-1.5 min-w-[230px]">
                                        <div class="flex items-center gap-1.5">
                                            <form method="POST" action="{{ route('owner.offers.accept', $offer) }}">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-400 hover:bg-sky-500 text-white text-xs font-bold cursor-pointer">Accept</button>
                                            </form>
                                            <form method="POST" action="{{ route('owner.offers.reject', $offer) }}">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-300 text-rose-600 text-xs font-bold cursor-pointer">Reject</button>
                                            </form>
                                        </div>
                                        <form method="POST" action="{{ route('owner.offers.counter', $offer) }}" class="flex items-center gap-1.5">
                                            @csrf
                                            <input name="amount" type="number" min="1" step="50" required placeholder="Counter EGP"
                                                   class="w-28 px-2 py-1 rounded-lg border border-sky-200 bg-sky-50/40 text-xs" />
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-sky-300 text-sky-700 text-xs font-bold cursor-pointer">Counter</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-4 px-4 text-sm text-slate-500">No price offers yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</section>

<script>
    function showFileCount(input, targetId) {
        const count = input.files ? input.files.length : 0;
        document.getElementById(targetId).textContent = count > 0 ? count + ' photo(s) selected' : '';
    }

    function showVideoName(input, targetId) {
        const slot = document.getElementById(targetId);
        if (input.files && input.files.length > 0) {
            slot.textContent = 'Video selected: ' + input.files[0].name;
        } else {
            slot.textContent = 'Add your apartment video tour file here (no video attached yet)';
        }
    }
</script>
@endsection
