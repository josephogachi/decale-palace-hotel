{{-- resources/views/suites.blade.php --}}
@extends('layouts.app')

@section('title', 'Our Luxury Suites | Decale Jewel Stone')

@section('content')

<style>
    /* Custom Scrollbar for the horizontal image galleries */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .snap-x { scroll-snap-type: x mandatory; }
    .snap-center { scroll-snap-align: center; }
</style>

{{-- 1. Elegant Header --}}
<section class="pt-32 pb-16 bg-[#FDFCFB]">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <div class="inline-flex items-center gap-3 mb-4 bg-[#D4AF37]/10 px-4 py-1 rounded-full">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#C8102E] opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-[#C8102E]"></span>
            </span>
            <p class="text-[#0F0F0F] font-bold uppercase tracking-[0.2em] text-[10px]">Live Availability</p>
        </div>
        <h1 class="font-luxury text-5xl md:text-7xl text-[#0F0F0F] mb-6">The <span class="text-[#D4AF37] italic">Collection</span></h1>
        <p class="text-gray-500 font-light max-w-2xl mx-auto text-sm md:text-base">
            From intimate deluxe rooms to expansive presidential suites, discover a space tailored to your journey.
        </p>
    </div>
</section>

{{-- 2. Modern Suites Gallery --}}
<section class="pb-32 bg-[#FDFCFB]">
    <div class="max-w-[90rem] mx-auto px-4 md:px-10">
        <div class="space-y-32">
            @foreach($rooms as $room)
                @php
                    $images = is_string($room->images) ? json_decode($room->images, true) : $room->images;
                    $amenities = is_string($room->amenities) ? json_decode($room->amenities, true) : $room->amenities;
                @endphp

                <div class="group relative grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                    
                    {{-- Left: The Creative Multi-Image Slider (7 Columns) --}}
                    <div class="lg:col-span-7 relative">
                        <div class="flex overflow-x-auto snap-x no-scrollbar gap-4 rounded-3xl pb-4">
                            @if(!empty($images))
                                @foreach($images as $img)
                                    <div class="flex-none w-[85%] md:w-[70%] lg:w-[80%] snap-center aspect-[16/10] rounded-2xl overflow-hidden shadow-2xl bg-gray-200">
                                        <img src="{{ asset('storage/' . $img) }}" 
                                             alt="{{ $room->name }}" 
                                             class="w-full h-full object-cover transform transition-transform duration-700 group-hover:scale-105">
                                    </div>
                                @endforeach
                            @else
                                <div class="w-full aspect-[16/10] bg-gray-200 rounded-2xl flex items-center justify-center">
                                    <span class="text-gray-400 font-luxury italic text-xl">Image coming soon</span>
                                </div>
                            @endif
                        </div>
                        {{-- Hint for User --}}
                        <div class="absolute bottom-10 right-10 z-20 hidden md:flex items-center gap-2 bg-white/90 backdrop-blur px-4 py-2 rounded-full text-[10px] uppercase font-bold tracking-widest text-[#0F0F0F] shadow-lg animate-bounce">
                            Scroll to see more <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 8l4 4m0 0l-4 4m4-4H3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                    </div>

                    {{-- Right: Content & Pricing (5 Columns) --}}
                    <div class="lg:col-span-5 lg:sticky lg:top-32">
                        <div class="flex items-start justify-between mb-4">
                            <h2 class="font-luxury text-4xl text-[#0F0F0F] tracking-tight">{{ $room->name }}</h2>
                            
                            {{-- Dynamic Price Drop Badge --}}
                            @if($room->previous_price_per_night)
                                <div class="bg-[#C8102E] text-white text-[10px] font-bold px-3 py-1 rounded-bl-xl rounded-tr-xl animate-pulse uppercase tracking-tighter">
                                    Save {{ round((($room->previous_price_per_night - $room->price_per_night) / $room->previous_price_per_night) * 100) }}%
                                </div>
                            @endif
                        </div>

                        <div class="flex items-baseline gap-3 mb-6">
                            <span class="text-3xl font-bold text-[#D4AF37]">KSh {{ number_format($room->price_per_night) }}</span>
                            @if($room->previous_price_per_night)
                                <span class="text-gray-400 line-through text-sm italic">KSh {{ number_format($room->previous_price_per_night) }}</span>
                            @endif
                            <span class="text-gray-400 text-xs uppercase tracking-widest font-light">/ Night</span>
                        </div>

                        {{-- Rich Description --}}
                        <div class="text-gray-500 font-light leading-relaxed mb-8 prose prose-sm max-w-none">
                            {!! $room->description !!}
                        </div>

                        {{-- Creative Amenities Cluster --}}
                        @if(!empty($amenities))
                            <div class="mb-10">
                                <p class="text-[10px] uppercase tracking-[0.3em] font-bold text-[#0F0F0F] mb-4">Suite Highlights</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($amenities as $amenity)
                                        <span class="px-4 py-2 bg-white border border-gray-100 rounded-lg text-[11px] font-medium text-[#0F0F0F] shadow-sm flex items-center gap-2 hover:border-[#D4AF37] transition-colors cursor-default">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#D4AF37]"></span>
                                            {{ $amenity }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Footer Action --}}
                        <div class="pt-8 border-t border-gray-100 flex items-center justify-between">
                            <div class="text-[10px] text-gray-400 uppercase tracking-widest leading-tight">
                                Best Rate <br> <span class="text-[#0F0F0F] font-bold">Guaranteed</span>
                            </div>
                            <a href="{{ route('booking', ['room_id' => $room->id]) }}" 
   class="bg-[#0F0F0F] text-[#D4AF37] px-8 py-4 text-[11px] uppercase font-bold tracking-widest hover:bg-[#C8102E] hover:text-white transition-all duration-300 rounded-lg">
    Reserve Suite
</a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. Experience Section (Dark Break) --}}
<section class="py-24 bg-[#0F0F0F]">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="font-luxury text-4xl text-white mb-6">The Decale Promise</h2>
        <p class="text-gray-400 font-light text-sm md:text-base leading-loose italic">
            "We do not just provide a bed; we provide a sanctuary. From the thread count of your linens to the speed of your Wi-Fi, every detail is engineered for excellence."
        </p>
        <div class="mt-10 h-[1px] w-24 bg-[#D4AF37] mx-auto"></div>
    </div>
</section>

@endsection