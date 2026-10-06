{{-- resources/views/dining.blade.php --}}
@extends('layouts.app')

@section('title', 'Culinary Excellence | Decale Dining')

@section('content')

{{-- 1. Hero Section --}}
<section class="relative h-[60vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-[#0F0F0F]/50 z-10"></div>
<img src="{{ asset('images/dining/dining-hero.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="Decale Dining">    
    <div class="relative z-20 text-center px-6">
        <div class="flex items-center justify-center gap-3 mb-4">
            <span class="w-12 h-[1px] bg-[#D4AF37]"></span>
            <p class="text-[#D4AF37] font-bold uppercase tracking-[0.3em] text-xs">A Taste of Nairobi</p>
            <span class="w-12 h-[1px] bg-[#D4AF37]"></span>
        </div>
        <h1 class="font-luxury text-5xl md:text-7xl text-white">Fine <span class="italic text-[#D4AF37]">Dining</span></h1>
    </div>
</section>

{{-- 2. Culinary Introduction --}}
<section class="py-20 bg-[#FDFCFB] border-b border-gray-100">
    <div class="max-w-3xl mx-auto px-6 text-center">
        <h2 class="font-luxury text-3xl text-[#0F0F0F] mb-6">World-Class Gastronomy</h2>
        <p class="text-gray-500 font-light leading-relaxed">
            From our artisan coffee roasted in the Kenyan highlands to our chef's signature fusion dishes, 
            every ingredient is sourced locally and prepared with international flair. 
            Whether you are here for a business lunch or a romantic dinner, we set the stage for a memorable experience.
        </p>
    </div>
</section>

{{-- 3. The Dynamic Digital Menu --}}
<section class="py-24 bg-[#FDFCFB]">
    <div class="max-w-6xl mx-auto px-6">
        
        @forelse($menuCategories as $categoryName => $items)
            <div class="mb-32">
                {{-- Category Header --}}
                <div class="flex flex-col items-center mb-16">
                    <h3 class="font-luxury text-4xl text-[#0F0F0F] mb-2 uppercase tracking-tight">{{ $categoryName }}</h3>
                    <div class="w-16 h-[2px] bg-[#D4AF37]"></div>
                </div>

                {{-- Menu Items Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-20 gap-y-12">
                    @foreach($items as $item)
                        <div class="group flex items-start gap-6 border-b border-gray-50 pb-8 hover:border-[#D4AF37]/30 transition-colors">
                            
                            {{-- Optional Dish Image --}}
                            @if($item->image)
                                <div class="w-20 h-20 rounded-full overflow-hidden flex-shrink-0 shadow-lg border-2 border-white">
                                    <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover" alt="{{ $item->name }}">
                                </div>
                            @endif

                            <div class="flex-grow">
                                <div class="flex justify-between items-baseline mb-2">
                                    <h4 class="font-bold text-[#0F0F0F] uppercase tracking-wide text-sm group-hover:text-[#C8102E] transition-colors">
                                        {{ $item->name }}
                                    </h4>
                                    <span class="text-[#D4AF37] font-bold text-sm">KES {{ number_format($item->price) }}</span>
                                </div>
                                <p class="text-gray-400 text-xs font-light leading-relaxed italic">
                                    {{ $item->description }}
                                </p>
                                
                                {{-- Dietary Tags --}}
                                @if($item->tags)
                                    <div class="mt-3 flex gap-2">
                                        @foreach(is_string($item->tags) ? json_decode($item->tags, true) : $item->tags as $tag)
                                            <span class="text-[9px] uppercase font-bold tracking-tighter text-[#C8102E]/70 px-2 py-0.5 rounded border border-[#C8102E]/20">
                                                {{ $tag }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-center py-20">
                <p class="font-luxury text-xl text-gray-400 italic">Our seasonal menu is currently being updated. Please check back shortly.</p>
            </div>
        @endforelse

    </div>
</section>

{{-- 4. Bar & Beverage Highlight --}}
<section class="py-24 bg-[#0F0F0F] relative overflow-hidden">
    {{-- Decorative Background Text --}}
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[15rem] font-bold text-white/[0.02] pointer-events-none select-none">
        LOUNGE
    </div>

    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 items-center gap-16 relative z-10">
        <div class="rounded-2xl overflow-hidden shadow-2xl rotate-2 hover:rotate-0 transition-transform duration-700">
            <img src="{{ asset('images/dining/cocktail.jpg') }}" alt="Signature Cocktails">
        </div>
        <div>
            <p class="text-[#D4AF37] font-bold uppercase tracking-[0.3em] text-[10px] mb-4">Evening Elegance</p>
            <h2 class="font-luxury text-4xl text-white mb-6">The Jewel Stone Lounge</h2>
            <p class="text-gray-400 font-light leading-relaxed mb-8">
                Unwind with our curated selection of international wines, aged spirits, and signature cocktails. 
                Our mixologists are ready to craft your favorites in an atmosphere of sophisticated jazz and low-lit luxury.
            </p>
            <a href="/contact" class="inline-block border border-[#D4AF37] text-[#D4AF37] px-10 py-4 text-[11px] uppercase font-bold tracking-widest hover:bg-[#D4AF37] hover:text-white transition-all duration-500 rounded-lg">
                Book a Table
            </a>
        </div>
    </div>
</section>

{{-- 5. Quick Info Cards --}}
<section class="py-20 bg-[#FDFCFB]">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10">
        <div class="p-10 bg-white shadow-sm border border-gray-100 rounded-2xl text-center">
            <h5 class="font-bold text-[#0F0F0F] uppercase text-xs tracking-widest mb-4">Breakfast</h5>
            <p class="text-gray-400 text-sm font-light">Daily: 06:30 AM — 10:30 AM</p>
        </div>
        <div class="p-10 bg-[#0F0F0F] shadow-xl rounded-2xl text-center border-t-4 border-[#D4AF37]">
            <h5 class="font-bold text-[#D4AF37] uppercase text-xs tracking-widest mb-4">Lunch & Dinner</h5>
            <p class="text-white text-sm font-light">Daily: 12:00 PM — 11:00 PM</p>
        </div>
        <div class="p-10 bg-white shadow-sm border border-gray-100 rounded-2xl text-center">
            <h5 class="font-bold text-[#0F0F0F] uppercase text-xs tracking-widest mb-4">Room Service</h5>
            <p class="text-gray-400 text-sm font-light">Available 24 Hours</p>
        </div>
    </div>
</section>

@endsection