{{-- resources/views/suites.blade.php --}}
@extends('layouts.app')

@section('title', 'Our Luxury Suites | Decale Palace Hotel')
@section('meta_description', 'Rooms and suites at Decale Palace Hotel in Eastleigh, Nairobi. See rates, details and amenities for every room.')

@section('content')

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .snap-x { scroll-snap-type: x mandatory; }
    .snap-center { scroll-snap-align: center; }
</style>

@php
    // Amenity name -> icon. Matches on whole words, falls back to a check mark.
    $amenityIcons = [
        '/\b(wifi|wi-fi|internet)\b/i'                            => 'M5 12.55a11 11 0 0 1 14.08 0M1.42 9a16 16 0 0 1 21.16 0M8.53 16.11a6 6 0 0 1 6.95 0M12 20h.01',
        '/\b(breakfast|coffee|tea|kettle)\b/i'                    => 'M18 8h1a4 4 0 0 1 0 8h-1M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8zM6 1v3M10 1v3M14 1v3',
        '/\b(bed|beds|king|queen|twin|single|double)\b/i'         => 'M2 4v16M2 8h18a2 2 0 0 1 2 2v10M2 17h20M6 8v9',
        '/\b(tv|television)\b/i'                                  => 'M2 7h20v15H2zM17 2l-5 5-5-5',
        '/\b(air|ac|a\/c|conditioning|heating)\b/i'               => 'M12 2v20M4.93 4.93l14.14 14.14M2 12h20M19.07 4.93 4.93 19.07',
        '/\b(bath|bathroom|shower|tub)\b/i'                       => 'M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4v-3zM6 12V6a2 2 0 0 1 2-2h1M7 19l-1 2M17 19l1 2',
        '/\b(safe|lock|locks|security)\b/i'                       => 'M5 11h14v10H5zM8 11V7a4 4 0 0 1 8 0v4',
        '/\b(desk|workspace|work)\b/i'                            => 'M4 5h16v11H4zM2 19h20',
        '/\b(fridge|minibar|mini-bar|refrigerator)\b/i'           => 'M6 2h12v20H6zM6 10h12M9 5v2M9 13v3',
        '/\b(view|balcony|window)\b/i'                            => 'M3 3h18v18H3zM12 3v18M3 12h18',
        '/\b(parking)\b/i'                                        => 'M9 17V7h4a3 3 0 0 1 0 6H9M3 3h18v18H3z',
        '/\b(service|bell)\b/i'                                   => 'M3 18h18M5 18a7 7 0 0 1 14 0M12 8V6M10 6h4',
    ];
    $iconFor = function ($label) use ($amenityIcons) {
        foreach ($amenityIcons as $pattern => $path) {
            if (preg_match($pattern, (string) $label)) return $path;
        }
        return 'M20 6 9 17l-5-5';
    };
@endphp

{{-- 1. Hero --}}
<section class="pt-16 pb-16 md:pt-24 md:pb-24 bg-[#FDFCFB]">
    <div class="max-w-7xl mx-auto px-6 md:px-10 grid gap-12 md:grid-cols-12 md:gap-16 items-end">

        <div class="md:col-span-7">
            <h1 class="font-luxury text-5xl md:text-7xl text-[#0F0F0F] leading-[1.05]">Choose your <span class="text-[#D4AF37] italic">room</span></h1>
            <p class="mt-6 text-gray-600 leading-relaxed max-w-md">Elegant rooms and suites in the heart of Eastleigh. Pick the one that suits your stay.</p>
        </div>

        {{-- Quick index of every room --}}
        @if(count($rooms))
            <nav class="md:col-span-5" aria-label="Jump to a room">
                <ul class="space-y-3">
                    @foreach($rooms as $room)
                        <li>
                            <a href="#suite-{{ $room->id }}" class="group flex items-baseline justify-between gap-6 text-[#0F0F0F] hover:text-[#C8102E] transition-colors">
                                <span class="font-luxury text-xl">{{ $room->name }}</span>
                                <span class="text-sm text-gray-500 group-hover:text-[#C8102E] transition-colors whitespace-nowrap">KSh {{ number_format($room->price_per_night) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endif
    </div>
</section>

{{-- 2. Suites --}}
<section class="pb-24 md:pb-32 bg-[#FDFCFB]">
    <div class="max-w-[90rem] mx-auto px-4 md:px-10">
        <div class="space-y-24 md:space-y-32">
            @forelse($rooms as $room)
                @php
                    $images    = is_string($room->images) ? json_decode($room->images, true) : $room->images;
                    $amenities = is_string($room->amenities) ? json_decode($room->amenities, true) : $room->amenities;
                    $hasDrop   = $room->previous_price_per_night && $room->previous_price_per_night > $room->price_per_night;

                    // Optional room facts: shown only when the room has them (rename fields to match your table)
                    $guests = data_get($room, 'max_guests') ?? data_get($room, 'capacity');
                    $bed    = data_get($room, 'bed_type');
                    $size   = data_get($room, 'size');
                    $facts  = array_values(array_filter([
                        $guests ? 'Up to ' . $guests . ' ' . ((int) $guests === 1 ? 'guest' : 'guests') : null,
                        $bed,
                        $size ? $size . (is_numeric($size) ? ' m²' : '') : null,
                    ]));
                @endphp

                <div id="suite-{{ $room->id }}" class="group relative grid grid-cols-1 lg:grid-cols-12 gap-10 items-start scroll-mt-28">

                    {{-- Left: image slider --}}
                    <div class="suite-slider lg:col-span-7 relative">
                        <div class="suite-track flex overflow-x-auto snap-x no-scrollbar gap-3 pb-1">
                            @if(!empty($images))
                                @foreach($images as $img)
                                    <div class="flex-none w-[88%] md:w-[72%] lg:w-[82%] snap-center aspect-[16/10] rounded-sm overflow-hidden bg-gray-200">
                                        <img src="{{ asset('storage/' . $img) }}"
                                             alt="{{ $room->name }}"
                                             loading="lazy" decoding="async"
                                             class="w-full h-full object-cover transform transition-transform duration-700 group-hover:scale-105 motion-reduce:transition-none">
                                    </div>
                                @endforeach
                            @else
                                <div class="w-full aspect-[16/10] bg-gray-200 rounded-sm flex items-center justify-center">
                                    <span class="text-gray-400 font-luxury italic text-xl">Image coming soon</span>
                                </div>
                            @endif
                        </div>

                        @if(!empty($images) && count($images) > 1)
                            <div class="absolute bottom-6 right-4 md:right-[18%] lg:right-[20%] z-10 flex gap-2">
                                <button type="button" data-slide="prev" aria-label="Previous photo"
                                        class="w-10 h-10 bg-white/90 text-[#0F0F0F] flex items-center justify-center hover:bg-[#0F0F0F] hover:text-[#D4AF37] transition-colors">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                                </button>
                                <button type="button" data-slide="next" aria-label="Next photo"
                                        class="w-10 h-10 bg-white/90 text-[#0F0F0F] flex items-center justify-center hover:bg-[#0F0F0F] hover:text-[#D4AF37] transition-colors">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                                </button>
                            </div>
                        @endif
                    </div>

                    {{-- Right: all the room information --}}
                    <div class="lg:col-span-5 lg:sticky lg:top-28">

                        <div class="flex items-start justify-between gap-4">
                            <h2 class="font-luxury text-4xl text-[#0F0F0F] leading-tight">{{ $room->name }}</h2>

                            @if($hasDrop)
                                <span class="shrink-0 mt-2 bg-[#C8102E] text-white text-[11px] font-semibold px-3 py-1 rounded-sm">
                                    Save {{ round((($room->previous_price_per_night - $room->price_per_night) / $room->previous_price_per_night) * 100) }}%
                                </span>
                            @endif
                        </div>

                        <div class="mt-4 flex items-baseline flex-wrap gap-x-3 gap-y-1">
                            <span class="text-3xl font-semibold text-[#D4AF37]">KSh {{ number_format($room->price_per_night) }}</span>
                            @if($room->previous_price_per_night)
                                <span class="text-gray-400 line-through text-sm">KSh {{ number_format($room->previous_price_per_night) }}</span>
                            @endif
                            <span class="text-gray-400 text-sm">per night</span>
                        </div>

                        @if(count($facts))
                            <p class="mt-4 text-sm text-gray-600">{{ implode('  ·  ', $facts) }}</p>
                        @endif

                        {{-- Description --}}
                        <div class="mt-6 text-gray-600 leading-relaxed prose prose-sm max-w-none">
                            {!! $room->description !!}
                        </div>

                        {{-- Amenities --}}
                        @if(!empty($amenities))
                            <div class="mt-8">
                                <h3 class="font-luxury text-xl text-[#0F0F0F]">In this room</h3>
                                <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-4">
                                    @foreach($amenities as $amenity)
                                        <li class="flex items-center gap-3 text-sm text-gray-700 min-w-0">
                                            <span class="w-9 h-9 shrink-0 bg-[#D4AF37]/10 text-[#B08D1A] flex items-center justify-center rounded-sm">
                                                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $iconFor($amenity) }}"/></svg>
                                            </span>
                                            <span class="leading-snug">{{ $amenity }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Action --}}
                        <div class="mt-10 flex items-center justify-between gap-6">
                            <p class="text-xs text-gray-500 leading-snug">Best rate<br><span class="text-[#0F0F0F] font-semibold">guaranteed</span></p>
                            <a href="{{ route('booking', ['room_id' => $room->id]) }}"
                               class="bg-[#0F0F0F] text-[#D4AF37] px-8 py-3.5 text-sm font-semibold hover:bg-[#C8102E] hover:text-white transition-colors">
                                Reserve suite
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="py-16 text-center text-gray-400">No suites are listed right now. Please check back soon.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- 3. Promise --}}
<section class="py-20 md:py-28 bg-[#0F0F0F]">
    <div class="max-w-3xl mx-auto px-6 text-center">
        <h2 class="font-luxury text-4xl md:text-5xl text-white leading-[1.1]">The Decale promise</h2>
        <p class="mt-6 text-white/60 leading-loose italic">
            "We do not just provide a bed; we provide a sanctuary. From the thread count of your linens to the speed of your Wi-Fi, every detail is engineered for excellence."
        </p>
    </div>
</section>

<script>
(function () {
    // Previous / next buttons for each suite's photo slider
    document.querySelectorAll('.suite-slider').forEach(function (slider) {
        var track = slider.querySelector('.suite-track');
        slider.querySelectorAll('[data-slide]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var first = track.firstElementChild;
                var step = first ? first.getBoundingClientRect().width + 12 : track.clientWidth;
                track.scrollBy({ left: btn.getAttribute('data-slide') === 'next' ? step : -step, behavior: 'smooth' });
            });
        });
    });
})();
</script>

@endsection