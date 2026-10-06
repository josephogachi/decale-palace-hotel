{{-- resources/views/about.blade.php --}}
@extends('layouts.app') 

@section('title', 'About Decale Jewel Stone | Luxury Hotel in Nairobi')
@section('meta_description', 'Discover the heritage and luxury of Decale Jewel Stone Hotel. Located near Nairobi CBD, we offer unparalleled five-star hospitality, dining, and elegant suites.')

@section('content')

{{-- 1. Our Story Section (Editorial Split Layout) --}}
{{-- Note: Increased top padding (pt-32) so it sits beautifully below your global navbar --}}
<section class="pt-32 pb-24 md:pb-32 bg-[#FDFCFB] relative overflow-hidden">
    <div class="max-w-[85rem] mx-auto px-6 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-24">
            
            {{-- Left Side: The Narrative (SEO Rich Text) --}}
            <div class="w-full lg:w-1/2">
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-[1px] bg-[#C8102E]"></span>
                        <p class="text-[#C8102E] font-bold uppercase tracking-[0.2em] text-xs">Our Heritage</p>
                    </div>
                    <h1 class="font-luxury text-4xl md:text-5xl lg:text-6xl text-[#0F0F0F] leading-tight mb-6 tracking-tight">
                        The Decale <br>
                        <span class="text-[#D4AF37] italic font-medium">Story</span>
                    </h1>
                </div>
                
                <div class="space-y-6 text-gray-500 font-light text-sm md:text-base leading-relaxed">
                    <p>
                        Born from a vision to create an oasis of tranquility within the vibrant pulse of Nairobi, <strong>Decale Jewel Stone</strong> stands as a testament to uncompromising quality and architectural brilliance. Located seamlessly between the lush greenery of Parklands and the bustling Central Business District, our hotel bridges the gap between urban convenience and secluded luxury.
                    </p>
                    <p>
                        Every element of Decale has been meticulously curated. From the imported Orbita smart locks ensuring your absolute security, to the bespoke furnishings gracing our suites, we believe that true luxury lies in the details. 
                    </p>
                    <p>
                        More than just a destination, we are curators of experience. Whether you are hosting a global summit in our state-of-the-art conference halls, indulging in international gastronomy at our signature restaurant, or simply seeking refuge in our premium suites, our dedicated team is here to anticipate your every need.
                    </p>
                </div>

                {{-- Signature --}}
                <div class="mt-10 pt-10 border-t border-gray-100 flex items-center gap-6">
                    <div class="w-14 h-14 rounded-full bg-[#0F0F0F] flex items-center justify-center text-[#D4AF37] font-luxury text-2xl italic">
                        D
                    </div>
                    <div>
                        <p class="text-[#0F0F0F] font-bold uppercase tracking-widest text-xs mb-1">Decale Management</p>
                        <p class="text-gray-400 text-[10px] uppercase tracking-[0.2em]">Excellence is our standard</p>
                    </div>
                </div>
            </div>

            {{-- Right Side: Staggered Imagery --}}
            <div class="w-full lg:w-1/2 relative h-[500px] md:h-[600px]">
    {{-- Main Image (The larger background image) --}}
    <div class="absolute top-0 right-0 w-[80%] h-[80%] rounded-2xl overflow-hidden shadow-2xl z-10 group">
        <img src="{{ asset('images/about/story-main.jpg') }}" 
             alt="Decale Hotel Luxury Suite" 
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-[2s] ease-out">
    </div>
    
    {{-- Overlapping Image (The smaller image layered on top) --}}
    <div class="absolute bottom-0 left-0 w-[55%] h-[55%] rounded-2xl overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.2)] border-8 border-[#FDFCFB] z-20 group">
        <img src="{{ asset('images/about/story-detail.jpg') }}" 
             alt="Decale Hotel Interior Details" 
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-[2s] ease-out">
    </div>

    {{-- Accent Box --}}
    <div class="absolute top-1/2 -left-4 w-24 h-24 bg-[#D4AF37]/10 rounded-full blur-2xl z-0"></div>
</div>

        </div>
    </div>
</section>

{{-- 2. The Decale Philosophy (Dark Mode Section) --}}
@php
    $philosophies = [
        [
            'title' => 'Uncompromising Quality',
            'desc' => 'From 800-thread-count Egyptian cotton linens to world-class culinary ingredients, we refuse to settle for anything less than extraordinary.'
        ],
        [
            'title' => 'Intuitive Service',
            'desc' => 'Our staff is trained to anticipate your needs before you even express them, providing service that is deeply personal yet beautifully discreet.'
        ],
        [
            'title' => 'Sustainable Luxury',
            'desc' => 'We blend modern luxury with a deep respect for our environment, utilizing smart-room technology to minimize our footprint without sacrificing comfort.'
        ]
    ];
@endphp

<section class="py-24 bg-[#0F0F0F] relative border-t-4 border-[#D4AF37]">
    <div class="max-w-[85rem] mx-auto px-6 relative z-10">
        
        <div class="text-center mb-16">
            <h2 class="font-luxury text-4xl text-white tracking-tight mb-4">Our Core Ethos</h2>
            <div class="h-[1px] w-12 bg-[#C8102E] mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 lg:gap-16">
            @foreach($philosophies as $index => $item)
                <div class="text-center group cursor-default">
                    <div class="text-[#D4AF37] font-luxury text-5xl mb-6 opacity-50 group-hover:opacity-100 group-hover:-translate-y-2 transition-all duration-500">
                        0{{ $index + 1 }}
                    </div>
                    <h3 class="text-lg font-bold text-white uppercase tracking-widest mb-4 group-hover:text-[#D4AF37] transition-colors duration-300">
                        {{ $item['title'] }}
                    </h3>
                    <p class="text-gray-400 font-light text-sm leading-relaxed max-w-sm mx-auto">
                        {{ $item['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. Final CTA Banner --}}
<section class="py-24 bg-[#F9F8F6] relative overflow-hidden text-center">
    <div class="max-w-3xl mx-auto px-6 relative z-10">
        <h2 class="font-luxury text-4xl md:text-5xl text-[#0F0F0F] mb-6">Experience the Masterpiece</h2>
        <p class="text-gray-500 font-light mb-10 text-sm md:text-base">
            Your journey into unparalleled luxury begins here. Whether joining us for an evening of fine dining or a week-long corporate retreat, we await your arrival.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="/rooms" class="bg-[#0F0F0F] text-[#D4AF37] px-10 py-4 text-[11px] uppercase font-bold tracking-widest hover:bg-[#C8102E] hover:text-white transition-all duration-500 rounded-lg shadow-lg">
                Book Your Stay
            </a>
            <a href="/contact" class="px-10 py-4 text-[11px] uppercase font-bold tracking-widest text-[#0F0F0F] border border-[#0F0F0F]/20 hover:border-[#D4AF37] hover:text-[#D4AF37] transition-all duration-300 rounded-lg">
                Contact Us
            </a>
        </div>
    </div>
</section>

@endsection