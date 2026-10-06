@extends('layouts.app')

@section('content')
@php
    $heroImages = !empty($settings?->hero_slides)
        ? collect($settings->hero_slides)->map(fn($p) => asset('storage/' . $p))->values()->all()
        : ['https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1600&q=70'];
    // Optional: set $settings->hero_video (storage path, mp4) to enable the video layer.
    $heroVideo = !empty($settings?->hero_video) ? asset('storage/' . $settings->hero_video) : null;
    $roomsList = $roomsList ?? collect();
    $inp = fn($k, $d = null) => old($k, session('inputs.' . $k, $d));
    $fallbackRoom = 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=70';

    $attractions = [
        ['City Park', 'images/attractions/city-park.jpg', '5 min drive, 1.5 km', 'Green space in Parklands, good for a morning walk.'],
        ['National Museum', 'images/attractions/museum.jpg', '5 min drive, 2.5 km', 'Kenya\'s heritage, art and botanical gardens.'],
        ['KICC and city centre', 'images/attractions/kicc.jpg', '10 min drive, 4 km', 'Business district, Maasai Market and the KICC tower.'],
        ['Karura Forest', 'images/attractions/karura.jpg', '15 min drive, 5.5 km', 'Waterfalls, cycling tracks and shaded trails.'],
        ['Village Market', 'images/attractions/village-market.jpg', '20 min drive, 8.5 km', 'Shopping and dining in Gigiri.'],
        ['Nairobi National Park', 'images/attractions/national-park.jpeg', '35 min drive, 18 km', 'Game drives with the city skyline behind.'],
    ];
    $reviews = [
        ['Elena and Marcus V.', 'Honeymoon', 'The attention to detail, from check-in to the private dinner, made our honeymoon unforgettable.'],
        ['Jonathan K.', 'Business traveller', 'Flawless conference facilities, and a quiet, well-designed suite to come back to each evening.'],
        ['Thea S.', 'Leisure traveller', 'The concierge arranged our Karura Forest trip and every detail felt personal.'],
    ];
@endphp

<style>
    .rise{opacity:0;transform:translateY(10px);animation:rise .9s cubic-bezier(.2,.7,.2,1) forwards}
    @keyframes rise{to{opacity:1;transform:none}}
    .reveal-line{display:block;overflow:hidden}
    .reveal-line>span{display:block;transform:translateY(105%);animation:line 1s cubic-bezier(.2,.7,.2,1) forwards}
    @keyframes line{to{transform:none}}
    .kenburns{animation:kb 14s ease-out forwards}
    @keyframes kb{from{transform:scale(1.06)}to{transform:scale(1)}}
    .lazy-sec{content-visibility:auto;contain-intrinsic-size:1px 700px}
    @keyframes pop{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
    @media (prefers-reduced-motion:reduce){.rise,.reveal-line>span,.kenburns{animation:none;opacity:1;transform:none}.hero-video{display:none}}
    input:focus,select:focus,a:focus-visible,button:focus-visible{outline:2px solid #D4AF37;outline-offset:2px}
</style>

@foreach(['message' => '#10b981', 'error' => '#C8102E'] as $key => $bg)
    @if(session($key))
        <div style="background: {{ $bg }}" class="text-white text-center text-sm font-medium px-4 py-3">{{ session($key) }}</div>
    @endif
@endforeach

<main>
{{-- HERO: video layer (optional) over a slideshow of images --}}
<section x-data="{ i: 0, n: {{ count($heroImages) }} }" x-init="if (n > 1) setInterval(() => i = (i + 1) % n, 6000)"
         class="relative h-[78svh] min-h-[460px] md:h-[86svh] bg-[#0F0F0F] overflow-hidden">
    @foreach($heroImages as $idx => $src)
        <img src="{{ $src }}" alt="{{ $idx === 0 ? 'Decale Palace Hotel' : '' }}"
             width="1600" height="900"
             @if($idx === 0) fetchpriority="high" loading="eager" @else loading="lazy" @endif decoding="async"
             class="absolute inset-0 w-full h-full object-cover transition-opacity duration-[1500ms] {{ $idx === 0 ? 'opacity-100' : 'opacity-0' }}"
             :class="{ 'opacity-100 kenburns': i === {{ $idx }}, 'opacity-0': i !== {{ $idx }} }">
    @endforeach

    @if($heroVideo)
        <video class="hero-video absolute inset-0 w-full h-full object-cover" autoplay muted loop playsinline preload="metadata"
               poster="{{ $heroImages[0] }}" aria-hidden="true">
            <source src="{{ $heroVideo }}" type="video/mp4">
        </video>
    @endif

    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-black/30"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 md:px-8 h-full flex flex-col justify-end pb-28 md:pb-32 text-white">
        <p class="rise text-xs md:text-sm text-[#D4AF37] tracking-wide mb-3" style="animation-delay:.2s">Nairobi, Kenya</p>
        <h1 class="font-luxury font-semibold text-3xl md:text-5xl leading-tight">
            <span class="reveal-line"><span style="animation-delay:.35s">Decale Palace Hotel</span></span>
        </h1>
        <p class="rise mt-3 max-w-sm md:max-w-md text-sm md:text-base text-white/80 leading-relaxed" style="animation-delay:.9s">
            A quiet hotel in the heart of the capital. Pay at the hotel, no deposit required.
        </p>
    </div>

    @if(count($heroImages) > 1)
        <div class="absolute z-10 right-5 md:right-8 bottom-28 md:bottom-32 flex gap-1.5" aria-hidden="true">
            @foreach($heroImages as $idx => $s)
                <span class="h-[3px] w-6 transition-colors duration-500" :class="i === {{ $idx }} ? 'bg-[#D4AF37]' : 'bg-white/40'"></span>
            @endforeach
        </div>
    @endif
</section>

{{-- BOOKING BAR: overlaps hero and next section --}}
<section id="booking" class="relative z-20 -mt-20 md:-mt-14 px-4 md:px-8 scroll-mt-4">
    <form action="{{ route('bookings.check') }}" method="POST"
          x-data="{ ci: '{{ $inp('check_in') }}' }"
          class="max-w-6xl mx-auto bg-white border-t-4 border-[#D4AF37] shadow-xl p-5 md:p-6">
        @csrf
        @if($errors->any())
            <p class="mb-4 border-l-4 border-[#C8102E] bg-red-50 text-red-700 text-sm px-4 py-3">{{ $errors->first() }}</p>
        @endif
        <div class="grid grid-cols-2 md:grid-cols-12 gap-3 md:gap-4 items-end">
            <label class="col-span-2 md:col-span-3 text-xs text-gray-600">Email
                <input type="email" name="email" required placeholder="you@example.com" value="{{ $inp('email') }}"
                       class="mt-1 w-full border border-gray-300 px-3 py-3 text-sm text-black">
            </label>
            <label class="md:col-span-2 text-xs text-gray-600">Check in
                <input type="date" name="check_in" required min="{{ date('Y-m-d') }}" x-model="ci"
                       class="mt-1 w-full border border-gray-300 px-3 py-3 text-sm text-black">
            </label>
            <label class="md:col-span-2 text-xs text-gray-600">Check out
                <input type="date" name="check_out" required value="{{ $inp('check_out') }}"
                       :min="ci ? new Date(new Date(ci).getTime() + 864e5).toISOString().slice(0,10) : '{{ date('Y-m-d', strtotime('+1 day')) }}'"
                       class="mt-1 w-full border border-gray-300 px-3 py-3 text-sm text-black">
            </label>
            <label class="md:col-span-2 text-xs text-gray-600">Room
                <select name="room_type" required class="mt-1 w-full border border-gray-300 bg-white px-3 py-3 text-sm text-black">
                    <option value="">Select room</option>
                    @foreach($roomsList as $room)
                        <option value="{{ $room->id }}" @selected($inp('room_type') == $room->id)>{{ $room->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="md:col-span-1 text-xs text-gray-600">Guests
                <input type="number" name="guests" min="1" required value="{{ $inp('guests', 1) }}"
                       class="mt-1 w-full border border-gray-300 px-3 py-3 text-sm text-black">
            </label>
            <button type="submit" class="col-span-2 md:col-span-2 bg-[#0F0F0F] text-[#D4AF37] py-3.5 text-sm font-semibold hover:bg-[#C8102E] hover:text-white transition-colors">
                Check availability
            </button>
        </div>
    </form>
</section>

{{-- AVAILABILITY / SUCCESS MODAL --}}
@if(session('success') || session('available') !== null || $errors->has('check_in') || session('error'))
<div x-data="{ open: true }" x-show="open" @keydown.escape.window="open = false"
     class="fixed inset-0 z-[100] flex items-center justify-center bg-black/75 px-4" role="dialog" aria-modal="true">
    <div class="w-full max-w-md bg-white shadow-2xl max-h-[92svh] overflow-y-auto" style="animation:pop .35s ease-out">
        <div class="flex items-start justify-between px-6 pt-6">
            <h2 class="font-luxury text-2xl text-[#0F0F0F]">
                @if(session('success')) Booking confirmed
                @elseif(session('available') == true) A room is available
                @else Not available @endif
            </h2>
            <button @click="open = false" class="text-2xl leading-none text-gray-500 hover:text-black" aria-label="Close">&times;</button>
        </div>
        <div class="h-[3px] w-12 bg-[#D4AF37] mx-6 mt-3"></div>

        @if(session('success'))
            <div class="p-6 space-y-4">
                <p class="text-gray-700">{{ session('success') }}</p>
                <p class="text-sm text-gray-500">We have sent the details to your email.</p>
                <button @click="open = false" class="w-full bg-[#0F0F0F] text-[#D4AF37] py-3.5 text-sm font-semibold hover:bg-[#D4AF37] hover:text-[#0F0F0F] transition-colors">Close</button>
            </div>
        @elseif(session('available') == true)
            <div class="p-6">
                <p class="flex justify-between border-b border-gray-200 pb-3 text-sm">
                    <span class="text-gray-500">Dates</span>
                    <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse(session('inputs.check_in'))->format('M d') }} to {{ \Carbon\Carbon::parse(session('inputs.check_out'))->format('M d') }}</span>
                </p>
                <form action="{{ route('bookings.store') }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <input type="hidden" name="check_in" value="{{ session('inputs.check_in') }}">
                    <input type="hidden" name="check_out" value="{{ session('inputs.check_out') }}">
                    <input type="hidden" name="room_type" value="{{ session('inputs.room_type') }}">
                    <input type="hidden" name="guests" value="{{ session('inputs.guests') }}">
                    <label class="block text-xs text-gray-600">Full name
                        <input type="text" name="guest_name" required placeholder="e.g. John Doe" class="mt-1 w-full border border-gray-300 px-3 py-3 text-sm text-black">
                    </label>
                    <label class="block text-xs text-gray-600">Email
                        <input type="email" name="guest_email" required readonly value="{{ session('inputs.email') }}" class="mt-1 w-full border border-gray-200 bg-gray-100 px-3 py-3 text-sm text-gray-600 cursor-not-allowed">
                    </label>
                    <label class="block text-xs text-gray-600">Phone number
                        <input type="text" name="guest_phone" required placeholder="+254 700 000 000" class="mt-1 w-full border border-gray-300 px-3 py-3 text-sm text-black">
                    </label>
                    <button type="submit" class="w-full bg-[#0F0F0F] text-[#D4AF37] py-3.5 text-sm font-semibold hover:bg-[#C8102E] hover:text-white transition-colors">Book room</button>
                </form>
            </div>
        @else
            <div class="p-6 space-y-4">
                <p class="text-gray-600 text-sm">{{ session('error') ?? $errors->first('check_in') ?? 'The selected room type is not available for these dates. Try different dates or another room.' }}</p>
                <button @click="open = false" class="w-full border border-gray-300 py-3.5 text-sm font-semibold text-gray-800 hover:bg-gray-100 transition-colors">Choose other dates</button>
            </div>
        @endif
    </div>
</div>
@endif
{{-- INTRO --}}
<section class="max-w-7xl mx-auto px-5 md:px-8 pt-16 md:pt-24 pb-16 md:pb-24 grid md:grid-cols-12 gap-12 md:gap-16 items-center">

    {{-- Text --}}
    <div class="md:col-span-5">
        <span class="block w-12 h-px bg-[#D4AF37]" aria-hidden="true"></span>

        <h2 class="mt-6 font-luxury text-4xl md:text-5xl text-[#0F0F0F] leading-[1.1]">Calm, in the middle of Nairobi</h2>

        <p class="mt-6 text-gray-600 leading-relaxed max-w-md">Decale Palace Hotel pairs classic architecture with modern comforts. Rooms are quiet, service is attentive, and the city's business district and landmarks are a short drive away.</p>

        <div class="mt-8 pt-5 border-t border-[#0F0F0F]/10 max-w-md">
            <p class="text-sm text-gray-500">Weekend stays from KSh 15,000. <a href="#booking" class="text-[#C8102E] underline underline-offset-4 hover:text-[#0F0F0F] transition-colors">Book your dates</a></p>
        </div>

        <a href="/about" class="inline-block mt-8 border border-[#0F0F0F] px-6 py-3 text-sm font-semibold hover:bg-[#0F0F0F] hover:text-[#D4AF37] transition-colors">About the hotel</a>
    </div>

    {{-- Image with offset gold frame --}}
    <div class="md:col-span-7">
        <figure class="group relative mb-3 mr-3 md:mb-5 md:mr-5">
            {{-- Offset frame: settles toward the photo on hover --}}
            <span class="absolute inset-0 translate-x-3 translate-y-3 md:translate-x-5 md:translate-y-5 border border-[#D4AF37] transition-transform duration-500 ease-out group-hover:translate-x-2 group-hover:translate-y-2 motion-reduce:transition-none" aria-hidden="true"></span>

            <img src="{{ asset('images/about/hotel-exterior.png') }}" alt="Decale Palace Hotel exterior" width="1000" height="700" loading="lazy" decoding="async"
                 class="relative w-full aspect-[4/3] object-cover">

            <figcaption class="absolute bottom-0 left-0 bg-[#0F0F0F] text-white pl-5 pr-6 py-3 flex items-center gap-3">
                <span class="w-6 h-px bg-[#D4AF37]" aria-hidden="true"></span>
                <span class="font-luxury text-base md:text-lg">Eastleigh, Nairobi</span>
            </figcaption>
        </figure>
    </div>
</section>

{{-- ROOMS --}}
<style>
    /* Horizontal track: hidden scrollbar, snap to cards */
    .rooms-track {
        scroll-snap-type: x mandatory;
        scrollbar-width: none;
        -ms-overflow-style: none;
        -webkit-overflow-scrolling: touch;
    }
    .rooms-track::-webkit-scrollbar { display: none; }
    .rooms-track > .room-slide { scroll-snap-align: start; }

    /* Flip card */
    .room-flip { perspective: 1400px; }
    .room-flip-inner {
        position: relative;
        width: 100%;
        height: 100%;
        transform-style: preserve-3d;
        transition: transform .8s cubic-bezier(.4, .2, .2, 1);
    }
    .room-face {
        position: absolute;
        inset: 0;
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
        border-radius: 14px;
        overflow: hidden;
    }
    .room-back { transform: rotateY(180deg); }

    @media (hover: hover) {
        .room-flip:hover .room-flip-inner { transform: rotateY(180deg); }
    }
    .room-flip:focus-within .room-flip-inner,
    .room-flip.is-flipped .room-flip-inner { transform: rotateY(180deg); }

    @media (prefers-reduced-motion: reduce) {
        .room-flip-inner { transition-duration: .01ms; }
        .rooms-track { scroll-behavior: auto !important; }
    }
</style>

<section class="lazy-sec bg-[#0F0F0F] text-white py-16 md:py-24" id="rooms-section">
    <div class="max-w-7xl mx-auto px-5 md:px-8">
        <div class="flex items-end justify-between gap-4 mb-10">
            <h2 class="font-luxury text-3xl md:text-4xl">Rooms and suites</h2>
            <a href="{{ route('suites') }}" class="text-sm text-[#D4AF37] underline underline-offset-4 whitespace-nowrap">See all</a>
        </div>

        @php
            // Small inline icon paths (stroke icons) matched against amenity names
            $amenIcon = function ($label) {
                $l = strtolower((string) $label);
                if (str_contains($l, 'wifi') || str_contains($l, 'wi-fi') || str_contains($l, 'internet')) {
                    return 'M5 12.55a11 11 0 0 1 14.08 0M1.42 9a16 16 0 0 1 21.16 0M8.53 16.11a6 6 0 0 1 6.95 0M12 20h.01';
                }
                if (str_contains($l, 'breakfast') || str_contains($l, 'coffee') || str_contains($l, 'tea')) {
                    return 'M18 8h1a4 4 0 0 1 0 8h-1M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8zM6 1v3M10 1v3M14 1v3';
                }
                if (str_contains($l, 'bed')) {
                    return 'M2 4v16M2 8h18a2 2 0 0 1 2 2v10M2 17h20M6 8v9';
                }
                if (str_contains($l, 'tv') || str_contains($l, 'television')) {
                    return 'M2 7h20v15H2zM17 2l-5 5-5-5';
                }
                return 'M20 6 9 17l-5-5';
            };
        @endphp

        @if(count($roomsList ?? []))
            <div class="relative">
                <div class="rooms-track flex gap-6 overflow-x-auto pb-2" id="rooms-track" tabindex="-1">
                    @foreach($roomsList as $room)
                        @php
                            $rate = 132;
                            $cur = (float) ($room->price_per_night ?? 0);
                            $prev = $room->previous_price_per_night ? (float) $room->previous_price_per_night : null;
                            $disc = ($prev && $prev > $cur) ? round((($prev - $cur) / $prev) * 100) : 0;
                            $amen = is_array($room->amenities) ? $room->amenities : (json_decode($room->amenities ?? '[]', true) ?: []);
                            $img = (is_array($room->images) && count($room->images)) ? asset('storage/' . $room->images[0]) : $fallbackRoom;
                        @endphp

                        <article class="room-slide flex-none w-[86%] sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-3rem)/3)]">
                            <div class="room-flip h-[420px] sm:h-[440px]" tabindex="0" aria-label="{{ $room->name }}">
                                <div class="room-flip-inner">

                                    {{-- FRONT --}}
                                    <div class="room-face room-front bg-[#1a1a1a]">
                                        <img src="{{ $img }}" alt="{{ $room->name }}" width="800" height="600" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>

                                        <a href="{{ route('suites') }}"
                                           class="absolute top-5 left-0 bg-[#D4AF37] text-[#0F0F0F] text-xs font-semibold tracking-widest px-3 py-5 hover:bg-white transition-colors"
                                           style="writing-mode: vertical-rl; transform: rotate(180deg);">BOOK</a>

                                        <div class="absolute inset-x-0 bottom-0 p-6">
                                            <p class="text-sm text-[#D4AF37] font-semibold">
                                                @if($disc > 0)<s class="text-white/50 font-normal mr-1">KES {{ number_format($prev) }}</s>@endif
                                                KES {{ number_format($cur) }}
                                                <span class="text-white/70 font-normal">(${{ number_format($cur / $rate, 2) }}) per night</span>
                                            </p>
                                            <div class="mt-2 flex items-end justify-between gap-3">
                                                <h3 class="font-luxury text-2xl leading-tight">{{ $room->name }}</h3>
                                                @if($disc > 0)
                                                    <span class="shrink-0 bg-[#C8102E] text-white text-xs font-semibold px-3 py-1.5 rounded-full">Save {{ $disc }}%</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- BACK --}}
                                    <div class="room-face room-back bg-[#161616] border border-white/10 p-7 flex flex-col">
                                        <p class="text-sm text-[#D4AF37] font-semibold">
                                            @if($disc > 0)<s class="text-white/40 font-normal mr-1">KES {{ number_format($prev) }}</s>@endif
                                            KES {{ number_format($cur) }}
                                            <span class="text-white/50 font-normal">(${{ number_format($cur / $rate, 2) }}) per night</span>
                                        </p>
                                        <h3 class="font-luxury text-2xl mt-2">{{ $room->name }}</h3>
                                        <p class="mt-3 text-sm text-white/60 leading-relaxed">{{ Str::limit(strip_tags($room->description), 110) }}</p>

                                        @if(count($amen))
                                            <ul class="mt-5 grid grid-cols-2 gap-x-4 gap-y-3 text-sm text-white/70">
                                                @foreach(array_slice($amen, 0, 4) as $a)
                                                    <li class="flex items-center gap-2 min-w-0">
                                                        <svg class="w-4 h-4 shrink-0 text-[#D4AF37]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $amenIcon($a) }}"/></svg>
                                                        <span class="truncate">{{ $a }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif

                                        <div class="mt-auto pt-5">
                                            <a href="{{ route('suites') }}" class="inline-block bg-[#D4AF37] px-6 py-3 text-xs font-semibold tracking-widest text-[#0F0F0F] hover:bg-white transition-colors">VIEW DETAILS</a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Controls --}}
                <div class="mt-10 flex items-center justify-center gap-4" id="rooms-controls">
                    <button type="button" id="rooms-prev" aria-label="Previous rooms"
                            class="w-12 h-12 border border-white/30 text-white hover:border-[#D4AF37] hover:text-[#D4AF37] transition-colors flex items-center justify-center">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>
                    <div class="flex items-center gap-2" id="rooms-dots" role="tablist" aria-label="Room pages"></div>
                    <button type="button" id="rooms-next" aria-label="Next rooms"
                            class="w-12 h-12 border border-white/30 text-white hover:border-[#D4AF37] hover:text-[#D4AF37] transition-colors flex items-center justify-center">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        @else
            <p class="bg-[#0F0F0F] py-12 text-center text-white/50">No suites are listed right now. Please check back soon.</p>
        @endif
    </div>
</section>

<script>
(function () {
    var track = document.getElementById('rooms-track');
    if (!track) return;

    var prev = document.getElementById('rooms-prev');
    var next = document.getElementById('rooms-next');
    var dotsWrap = document.getElementById('rooms-dots');
    var controls = document.getElementById('rooms-controls');
    var pages = 1;

    function step() {
        var slide = track.querySelector('.room-slide');
        if (!slide) return track.clientWidth;
        var gap = parseFloat(getComputedStyle(track).columnGap) || 24;
        return slide.getBoundingClientRect().width + gap;
    }

    function pageWidth() { return track.clientWidth; }

    function buildDots() {
        pages = Math.max(1, Math.round(track.scrollWidth / pageWidth()));
        dotsWrap.innerHTML = '';
        controls.style.display = pages <= 1 && track.scrollWidth <= track.clientWidth + 2 ? 'none' : 'flex';
        for (var i = 0; i < pages; i++) {
            (function (i) {
                var b = document.createElement('button');
                b.type = 'button';
                b.setAttribute('aria-label', 'Go to page ' + (i + 1));
                b.className = 'w-2.5 h-2.5 rounded-full transition-colors bg-white/30';
                b.addEventListener('click', function () {
                    track.scrollTo({ left: i * pageWidth(), behavior: 'smooth' });
                });
                dotsWrap.appendChild(b);
            })(i);
        }
        update();
    }

    function update() {
        var max = track.scrollWidth - track.clientWidth;
        var ratio = max > 0 ? track.scrollLeft / max : 0;
        var active = Math.round(ratio * (pages - 1));
        Array.prototype.forEach.call(dotsWrap.children, function (d, i) {
            d.classList.toggle('bg-[#D4AF37]', i === active);
            d.classList.toggle('bg-white/30', i !== active);
        });
        prev.disabled = track.scrollLeft <= 2;
        next.disabled = track.scrollLeft >= max - 2;
        prev.classList.toggle('opacity-40', prev.disabled);
        next.classList.toggle('opacity-40', next.disabled);
    }

    prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
    next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
    track.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });
    window.addEventListener('resize', buildDots);

    // Touch devices: tap a card to flip it, tap again (or another card) to flip back
    if (window.matchMedia('(hover: none)').matches) {
        var cards = track.querySelectorAll('.room-flip');
        cards.forEach(function (card) {
            card.addEventListener('click', function (e) {
                if (e.target.closest('a')) return; // let links work
                var wasFlipped = card.classList.contains('is-flipped');
                cards.forEach(function (c) { c.classList.remove('is-flipped'); });
                if (!wasFlipped) card.classList.add('is-flipped');
            });
        });
    }

    buildDots();
})();
</script>

{{-- DINING --}}
<section class="lazy-sec max-w-7xl mx-auto px-5 md:px-8 py-16 md:py-24 grid md:grid-cols-12 gap-12 md:gap-16 items-center">

    {{-- Images --}}
    <div class="md:col-span-6 grid grid-cols-5 gap-3 order-2 md:order-1">
        <img src="{{ asset('images/dining/restaurant-ambiance.jpg') }}" alt="Restaurant interior" width="700" height="900" loading="lazy" decoding="async"
             class="col-span-3 w-full h-full aspect-[3/4] object-cover">

        {{-- Second image sits lower, over a soft gold tint block --}}
        <div class="group col-span-2 relative mt-12 mb-3 mr-3">
            <span class="absolute inset-0 translate-x-3 translate-y-3 bg-[#D4AF37]/20 transition-transform duration-500 ease-out group-hover:translate-x-1.5 group-hover:translate-y-1.5 motion-reduce:transition-none" aria-hidden="true"></span>
            <img src="{{ asset('images/dining/signature-dish.jpg') }}" alt="Signature dish" width="500" height="500" loading="lazy" decoding="async"
                 class="relative w-full aspect-[3/4] object-cover">
        </div>
    </div>

    {{-- Text --}}
    <div class="md:col-span-6 order-1 md:order-2 md:pl-6">
        <h2 class="font-luxury text-4xl md:text-5xl text-[#0F0F0F] leading-[1.1]">Restaurant and coffee house</h2>
        <p class="mt-6 text-gray-600 leading-relaxed max-w-lg">International dishes made with Kenyan produce, for business lunches, quiet dinners and evening drinks.</p>

        <dl class="mt-10 space-y-6 max-w-lg">
            <div>
                <dt class="font-luxury text-xl text-[#0F0F0F]">Restaurant</dt>
                <dd class="mt-1 text-sm text-gray-500 leading-relaxed">Plated dishes from our chefs, with premium cuts and fresh local ingredients.</dd>
            </div>
            <div>
                <dt class="font-luxury text-xl text-[#0F0F0F]">Family Dinning Section</dt>
                <dd class="mt-1 text-sm text-gray-500 leading-relaxed">Cool and Privacy family section with comfortable seating</dd>
            </div>
            <div>
                <dt class="font-luxury text-xl text-[#0F0F0F]">Street View</dt>
                <dd class="mt-1 text-sm text-gray-500 leading-relaxed">Ample and refreshing Street long balcony that gives you a view of the busy Eastleigh.</dd>
            </div>
        </dl>

        <div class="mt-10 flex flex-wrap gap-3">
            <a href="/dining" class="bg-[#0F0F0F] text-[#D4AF37] px-6 py-3 text-sm font-semibold hover:bg-[#C8102E] hover:text-white transition-colors">View menus</a>
            <a href="/reserve-table" class="border border-[#0F0F0F] px-6 py-3 text-sm font-semibold hover:bg-[#0F0F0F] hover:text-[#D4AF37] transition-colors">Reserve a table</a>
        </div>
    </div>
</section>

{{-- EVENTS --}}
<section class="lazy-sec bg-[#FDFCFB] border-y border-gray-200 py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-5 md:px-8">
        <div class="flex items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="font-luxury text-3xl md:text-4xl text-[#0F0F0F]">Conferences and events</h2>
                <p class="mt-3 text-gray-600 max-w-md text-sm">Meeting rooms and halls for corporate days, weddings and galas.</p>
            </div>
            <a href="/events" class="text-sm text-[#C8102E] underline underline-offset-4 whitespace-nowrap">All venues</a>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            @forelse($conferenceHalls ?? [] as $hall)
                <article class="bg-white border border-gray-200 flex flex-col">
                    <img src="{{ asset('storage/' . $hall->image_url) }}" alt="{{ $hall->name }}" width="800" height="600" loading="lazy" decoding="async" class="w-full aspect-[4/3] object-cover">
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="font-luxury text-xl text-[#0F0F0F]">{{ $hall->name }}</h3>
                        <p class="mt-1 text-sm text-[#C8102E]">Up to {{ $hall->capacity }} guests</p>
                        <p class="mt-3 text-sm text-gray-500 leading-relaxed flex-grow">{{ Str::limit(strip_tags($hall->description), 110) }}</p>
                        <p class="mt-4 text-xs text-gray-400">
                            @if(isset($hall->features) && is_iterable($hall->features)){{ collect($hall->features)->take(5)->implode(', ') }}@else A/V equipment, high-speed WiFi, catering @endif
                        </p>
                        <a href="/events" class="mt-5 inline-block self-start border border-[#0F0F0F] px-5 py-2.5 text-sm font-semibold hover:bg-[#0F0F0F] hover:text-[#D4AF37] transition-colors">Explore venue</a>
                    </div>
                </article>
            @empty
                <p class="col-span-full border border-dashed border-gray-300 py-12 text-center text-gray-400">No event spaces are listed right now.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- WHY DECALE PALACE --}}
<section class="lazy-sec bg-[#0F0F0F] text-white py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-5 md:px-8 grid md:grid-cols-12 gap-10">
        <h2 class="md:col-span-4 font-luxury text-3xl md:text-4xl leading-tight">Why guests choose Decale Palace</h2>
        <div class="md:col-span-8 grid sm:grid-cols-3 gap-8 text-sm">
            <div class="border-t-2 border-[#D4AF37] pt-4"><h3 class="font-semibold text-base">Secure stay</h3><p class="mt-2 text-white/60 leading-relaxed">Orbita smart locks on every room and discreet 24/7 surveillance.</p></div>
            <div class="border-t-2 border-[#D4AF37] pt-4"><h3 class="font-semibold text-base">Central location</h3><p class="mt-2 text-white/60 leading-relaxed">Close to Parklands, the business district and Nairobi's landmarks.</p></div>
            <div class="border-t-2 border-[#D4AF37] pt-4"><h3 class="font-semibold text-base">Personal service</h3><p class="mt-2 text-white/60 leading-relaxed">Our concierge plans dining, transfers and events around you.</p></div>
        </div>
    </div>
</section>

{{-- NEARBY --}}
<section class="lazy-sec max-w-7xl mx-auto px-5 md:px-8 py-16 md:py-24">
    <h2 class="font-luxury text-3xl md:text-4xl text-[#0F0F0F]">Around the hotel</h2>
    <p class="mt-3 text-gray-600 text-sm max-w-lg">Drive times from Decale Palace to Nairobi's main places to visit.</p>
    <div class="mt-10 grid grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-8 md:gap-x-6">
        @foreach($attractions as [$name, $path, $dist, $desc])
            <figure>
                <img src="{{ asset($path) }}" alt="{{ $name }}" width="600" height="450" loading="lazy" decoding="async" class="w-full aspect-[4/3] object-cover bg-gray-100">
                <figcaption class="mt-3">
                    <h3 class="font-luxury text-lg text-[#0F0F0F]">{{ $name }}</h3>
                    <p class="text-xs text-[#C8102E] mt-0.5">{{ $dist }}</p>
                    <p class="text-sm text-gray-500 mt-1.5 leading-relaxed hidden sm:block">{{ $desc }}</p>
                </figcaption>
            </figure>
        @endforeach
    </div>
</section>

{{-- GUEST NOTES --}}
<section class="lazy-sec bg-[#FDFCFB] border-t border-gray-200 py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-5 md:px-8">
        <h2 class="font-luxury text-3xl md:text-4xl text-[#0F0F0F]">What guests say</h2>
        <div class="mt-10 grid md:grid-cols-3 gap-8">
            @foreach($reviews as [$name, $type, $text])
                <blockquote class="border-l-2 border-[#D4AF37] pl-5">
                    <p class="text-gray-700 leading-relaxed">&ldquo;{{ $text }}&rdquo;</p>
                    <footer class="mt-4 text-sm"><span class="font-semibold text-[#0F0F0F]">{{ $name }}</span><span class="text-gray-500">, {{ $type }}</span></footer>
                </blockquote>
            @endforeach
        </div>
    </div>
</section>
</main>
@endsection