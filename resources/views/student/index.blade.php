@extends('layouts.app')

@section('title', 'Student Panel · Sakanak')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <div class="bg-white rounded-2xl p-6 border border-sky-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Student Panel — Available Apartments</h1>
            <p class="text-sm text-slate-600 mt-1">Browse available apartments, inspect photos/videos, request visits, and negotiate the price with the owner.</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl border border-sky-300 text-sky-700 hover:bg-sky-50 text-xs font-bold self-start sm:self-auto cursor-pointer">
                Switch Account / Role
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Card: Apartment Details -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-sky-200 shadow-sm overflow-hidden">
            <div class="bg-sky-400 text-white px-5 py-3.5 flex items-center justify-between">
                <span class="font-bold text-sm">Apartment Details</span>
                <span class="text-xs font-semibold bg-white/25 px-2.5 py-0.5 rounded-full">Student</span>
            </div>

            @if ($selected)
                @php
                    $triplePrice = (float) $selected->triple_price;
                    $doublePrice = (float) $selected->double_price;
                    $visitDate = $selected->inspection_date ? $selected->inspection_date->format('Y-m-d') : now()->addDays(3)->format('Y-m-d');
                @endphp

                <div class="p-5 space-y-4">
                    @if ($selected->photos->isNotEmpty())
                        <div class="space-y-2">
                            <img id="main-photo" src="{{ $selected->photos->first()->url() }}" alt="{{ $selected->title }}"
                                 class="w-full h-36 object-cover rounded-xl border border-sky-200" />
                            <div class="grid grid-cols-5 gap-2">
                                @foreach ($selected->photos as $photo)
                                    <button type="button" onclick="setMainPhoto('{{ $photo->url() }}', this)"
                                            class="photo-thumb rounded-lg cursor-pointer {{ $loop->first ? 'ring-2 ring-sky-500' : '' }}">
                                        <img src="{{ $photo->url() }}" alt="Photo {{ $loop->iteration }} of {{ $selected->title }}"
                                             class="h-14 w-full object-cover rounded-lg border border-sky-200" />
                                    </button>
                                @endforeach
                            </div>
                            <div class="text-[11px] font-semibold text-slate-500">{{ $selected->photos->count() }} photo(s) uploaded by the owner</div>
                        </div>
                    @else
                        <div class="w-full h-36 rounded-xl custom-img-slot text-xs font-semibold px-3">Add your image here ({{ $selected->title }})</div>
                    @endif

                    <div class="rounded-xl border border-sky-200 bg-sky-50/60 px-3.5 py-2.5 flex items-center justify-between gap-3 text-xs">
                        <span class="font-bold text-sky-900">Video Tour Available</span>
                        @if ($selected->video_path)
                            <a href="{{ Storage::disk('uploads')->url($selected->video_path) }}" target="_blank" class="font-semibold text-sky-700 hover:underline">{{ $selected->video_original_name }}</a>
                        @else
                            <span class="font-semibold text-sky-700">{{ $selected->video_original_name ?? 'No tour uploaded yet' }}</span>
                        @endif
                    </div>

                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">{{ $selected->title }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $selected->details }}</p>
                    </div>

                    <div class="rounded-xl bg-sky-50/80 border border-sky-200 p-3.5 space-y-2 text-sm">
                        <div class="flex justify-between"><span class="font-bold text-sky-600">{{ number_format($triplePrice) }} EGP</span><span class="text-slate-700">Bed in triple room</span></div>
                        <div class="flex justify-between"><span class="font-bold text-sky-600">{{ number_format($doublePrice) }} EGP</span><span class="text-slate-700">Bed in double room</span></div>
                    </div>

                    <div class="flex flex-wrap gap-2 text-xs font-semibold">
                        <span class="px-2.5 py-1 rounded-lg bg-sky-100 text-sky-800">Wi-Fi</span>
                        <span class="px-2.5 py-1 rounded-lg bg-sky-100 text-sky-800">Washer</span>
                        <span class="px-2.5 py-1 rounded-lg bg-sky-100 text-sky-800">Water Heater</span>
                        <span class="px-2.5 py-1 rounded-lg bg-sky-100 text-sky-800">Security</span>
                    </div>

                    <form method="POST" action="{{ route('student.visit', $selected) }}" class="space-y-2">
                        @csrf
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="visit_date" class="block text-xs font-bold text-slate-700 mb-1">Inspection Date</label>
                                <input id="visit_date" name="visit_date" type="date" value="{{ old('visit_date', $visitDate) }}"
                                       class="w-full px-3 py-2 rounded-xl border border-sky-200 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400" />
                            </div>
                            <div>
                                <label for="visit_bed" class="block text-xs font-bold text-slate-700 mb-1">Bed Type</label>
                                <select id="visit_bed" name="bed_type" class="w-full px-3 py-2 rounded-xl border border-sky-200 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400">
                                    <option value="Triple">Triple</option>
                                    <option value="Double">Double</option>
                                </select>
                            </div>
                        </div>
                        <input name="message" type="text" placeholder="Message to the owner (optional)" maxlength="500"
                               class="w-full px-3.5 py-2 rounded-xl border border-sky-200 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400" />
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-sky-400 hover:bg-sky-500 text-white font-bold text-sm transition cursor-pointer">
                            Request Visit
                        </button>
                    </form>

                    <form method="POST" action="{{ route('student.offers.store', $selected) }}" class="space-y-2 rounded-xl border border-sky-200 bg-sky-50/50 p-3.5">
                        @csrf
                        <div class="text-xs font-bold text-sky-800">Negotiate the price with the owner</div>
                        <div class="grid grid-cols-2 gap-2">
                            <input name="amount" type="number" min="1" step="50" required value="{{ (int) $selected->price_per_bed }}"
                                   placeholder="Your offer (EGP)"
                                   class="w-full px-3 py-2 rounded-xl border border-sky-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-sky-400" />
                            <select name="bed_type" class="w-full px-3 py-2 rounded-xl border border-sky-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-sky-400">
                                <option value="Triple">Triple bed</option>
                                <option value="Double">Double bed</option>
                            </select>
                        </div>
                        <input name="message" type="text" placeholder="Note for the owner (optional)" maxlength="500"
                               class="w-full px-3.5 py-2 rounded-xl border border-sky-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-sky-400" />
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-sky-500 hover:bg-sky-600 text-white font-bold text-sm transition cursor-pointer">
                            Send Offer
                        </button>
                    </form>
                </div>
            @else
                <div class="p-6 text-sm text-slate-600">No apartments match the current filters.</div>
            @endif
        </div>

        <!-- Right Card: Browse Accommodations -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-sky-200 shadow-sm overflow-hidden">
            <div class="bg-sky-400 text-white px-5 py-3.5 flex items-center justify-between">
                <span class="font-bold text-sm">Available Apartments</span>
                <span class="text-xs font-semibold bg-white/25 px-2.5 py-0.5 rounded-full">{{ $apartments->count() }} listings</span>
            </div>

            <div class="p-5 space-y-4">
                <form method="GET" action="{{ route('student.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
                    <input name="q" type="text" value="{{ $search }}" placeholder="Search"
                           class="px-3 py-2 rounded-xl border border-sky-200 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400" />
                    <select name="price" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-sky-200 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400">
                        <option value="0" @selected($maxPrice === 0)>Any price</option>
                        <option value="1000" @selected($maxPrice === 1000)>Up to 1,000 EGP</option>
                        <option value="2000" @selected($maxPrice === 2000)>Up to 2,000 EGP</option>
                        <option value="3000" @selected($maxPrice === 3000)>Up to 3,000 EGP</option>
                    </select>
                    <select name="cat" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-sky-200 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400">
                        <option value="ALL" @selected($category === 'ALL')>Youth / Girls</option>
                        <option value="Youth" @selected($category === 'Youth')>Youth</option>
                        <option value="Girls" @selected($category === 'Girls')>Girls</option>
                    </select>
                    <select name="uni" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-sky-200 bg-sky-50/40 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400">
                        <option value="ALL" @selected($university === 'ALL')>Universities</option>
                        @foreach ($universities as $option)
                            <option value="{{ $option }}" @selected($university === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </form>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @forelse ($apartments as $apartment)
                        @php $cardPhoto = $apartment->photos->first(); @endphp
                        <a href="{{ route('student.index', ['apt' => $apartment->id, 'q' => $search, 'price' => $maxPrice, 'cat' => $category, 'uni' => $university]) }}"
                           class="rounded-xl border p-3.5 space-y-2.5 cursor-pointer transition block {{ $selected && $selected->id === $apartment->id ? 'border-sky-500 ring-2 ring-sky-200 bg-sky-50/40' : 'border-sky-200 bg-white hover:border-sky-400' }}">
                            @if ($cardPhoto)
                                <img src="{{ $cardPhoto->url() }}" alt="{{ $apartment->title }}" class="w-full h-24 object-cover rounded-xl border border-sky-200" />
                            @else
                                <div class="w-full h-24 rounded-xl custom-img-slot text-xs font-semibold px-3">Add your image here ({{ $apartment->title }})</div>
                            @endif
                            <h3 class="font-bold text-sm text-slate-900 leading-snug">{{ $apartment->title }}</h3>
                            <p class="text-xs text-slate-500">{{ $apartment->location }}</p>
                            <div class="flex flex-wrap gap-1.5">
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded-md bg-sky-100 text-sky-800">{{ $apartment->category }}</span>
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700">{{ $apartment->beds_label }}</span>
                            </div>
                            <div class="text-sm font-extrabold text-slate-900">From {{ number_format((float) $apartment->price_per_bed) }} EGP / month</div>
                        </a>
                    @empty
                        <div class="md:col-span-3 rounded-xl border border-sky-200 bg-sky-50/40 p-4 text-sm text-slate-600">
                            No apartments match these filters.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Negotiation thread for the signed-in student -->
    <div class="bg-white rounded-2xl border border-sky-200 shadow-sm overflow-hidden">
        <div class="bg-sky-400 text-white px-5 py-3 font-bold text-sm">My Offers &amp; Counter-Offers ({{ $offers->count() }})</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-sky-100 bg-sky-50/60 text-xs font-bold text-slate-600">
                        <th class="py-3 px-4">Property</th>
                        <th class="py-3 px-4">Bed</th>
                        <th class="py-3 px-4">Amount</th>
                        <th class="py-3 px-4">Sent By</th>
                        <th class="py-3 px-4">Message</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100">
                    @forelse ($offers as $offer)
                        <tr>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $offer->apartment->title }}</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $offer->bed_type }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-800">{{ number_format((float) $offer->amount) }} EGP</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $offer->from_role === 'owner' ? 'Owner counter' : 'You' }}</td>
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
                            <td class="py-3.5 px-4 text-right">
                                @if ($offer->status === 'pending' && $offer->from_role === 'owner')
                                    <div class="flex flex-col items-end gap-2">
                                        <form method="POST" action="{{ route('student.offers.accept', $offer) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-400 hover:bg-sky-500 text-white text-xs font-bold cursor-pointer">Accept</button>
                                        </form>
                                        <form method="POST" action="{{ route('student.offers.counter', $offer) }}" class="flex items-center gap-1.5">
                                            @csrf
                                            <input name="amount" type="number" min="1" step="50" required placeholder="EGP"
                                                   class="w-20 px-2 py-1 rounded-lg border border-sky-200 bg-sky-50/40 text-xs" />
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
                            <td colspan="7" class="py-4 px-4 text-sm text-slate-500">You have not made any offers yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- My visit requests -->
    <div class="bg-white rounded-2xl border border-sky-200 shadow-sm overflow-hidden">
        <div class="bg-sky-400 text-white px-5 py-3 font-bold text-sm">My Visit Requests ({{ $visitRequests->count() }})</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-sky-100 bg-sky-50/60 text-xs font-bold text-slate-600">
                        <th class="py-3 px-4">Property</th>
                        <th class="py-3 px-4">Bed Type</th>
                        <th class="py-3 px-4">Visit Date</th>
                        <th class="py-3 px-4">Message</th>
                        <th class="py-3 px-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100">
                    @forelse ($visitRequests as $visitRequest)
                        <tr>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $visitRequest->apartment->title }}</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $visitRequest->bed_type }}</td>
                            <td class="py-3.5 px-4 text-slate-700">{{ optional($visitRequest->visit_date)->format('Y/m/d') }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $visitRequest->message }}</td>
                            <td class="py-3.5 px-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold
                                    @class([
                                        'bg-amber-100 text-amber-800' => $visitRequest->status === 'pending',
                                        'bg-emerald-100 text-emerald-700' => $visitRequest->status === 'Accepted',
                                        'bg-rose-100 text-rose-700' => $visitRequest->status === 'Rejected',
                                    ])">{{ ucfirst($visitRequest->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 px-4 text-sm text-slate-500">No visit requests yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</section>

<script>
    function setMainPhoto(url, button) {
        document.getElementById('main-photo').src = url;
        document.querySelectorAll('.photo-thumb').forEach(function (thumb) {
            thumb.classList.remove('ring-2', 'ring-sky-500');
        });
        button.classList.add('ring-2', 'ring-sky-500');
    }
</script>
@endsection
