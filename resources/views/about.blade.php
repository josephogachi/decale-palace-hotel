{{-- resources/views/about.blade.php --}}
@extends('layouts.app')

@section('title', 'About Decale Palace Hotel | Luxury Hotel in Eastleigh, Nairobi')
@section('meta_description', 'Discover Decale Palace Hotel in Eastleigh, Nairobi. Elegant rooms, a restaurant and coffee house, and attentive service.')

@section('content')

{{-- 1. About --}}
<section class="pt-32 pb-20 md:pt-44 md:pb-28 bg-white">
    <div class="max-w-7xl mx-auto px-6 grid gap-14 lg:grid-cols-12 lg:gap-20 items-center">

        <div class="lg:col-span-6">
            <h1 class="font-luxury text-5xl md:text-6xl lg:text-7xl text-[#0F0F0F] leading-[1.1]">
                The Decale <span class="text-[#D4AF37] italic">Story</span>
            </h1>
            <p class="mt-8 text-gray-600 leading-relaxed max-w-xl">
                <strong class="font-semibold text-[#0F0F0F]">Decale Palace Hotel</strong> is a comfortable, well-appointed hotel in the heart of Eastleigh, Nairobi. We pair classic architecture with modern comforts, offering elegant rooms, a restaurant and coffee house, and attentive service for business and leisure guests alike. With the city centre a short drive away, it is an easy base for work, family visits and exploring Nairobi.
            </p>
        </div>

        <div class="lg:col-span-6 grid grid-cols-5 gap-3">
            <img src="{{ asset('images/about/story-main.jpg') }}" alt="Decale Palace Hotel luxury suite" loading="lazy" decoding="async"
                 class="col-span-3 w-full h-full aspect-[3/4] object-cover bg-gray-100">

            <div class="group col-span-2 relative mt-12 mb-3 mr-3">
                <span class="absolute inset-0 translate-x-3 translate-y-3 bg-[#D4AF37]/20 transition-transform duration-500 ease-out group-hover:translate-x-1.5 group-hover:translate-y-1.5 motion-reduce:transition-none" aria-hidden="true"></span>
                <img src="{{ asset('images/about/story-detail.jpg') }}" alt="Decale Palace Hotel interior details" loading="lazy" decoding="async"
                     class="relative w-full aspect-[3/4] object-cover bg-gray-100">
            </div>
        </div>
    </div>
</section>

{{-- 2. Amenities (magazine style: image and text alternate sides) --}}
@php
    // Add, remove or reorder amenities here. Images live in public/images/amenities/
    $amenities = [
        [
            'name'  => 'Gym',
            'title' => 'Keep up your routine',
            'text'  => 'A gym for guests to stay active while travelling, so your routine does not have to pause for your stay.',
            'image' => 'images/amenities/gym.jpg',
        ],
        [
            'name'  => 'Lift',
            'title' => 'Easy access to every floor',
            'text'  => 'Lifts serve all floors, so getting to your room, the restaurant or a meeting is quick and effortless.',
            'image' => 'images/amenities/lift.jpg',
        ],
        [
            'name'  => 'Barber & Spa',
            'title' => 'Groom and unwind',
            'text'  => 'A barber and spa on site for grooming and relaxation, before a meeting or after a long day.',
            'image' => 'images/amenities/barber-spa.jpg',
        ],
        [
            'name'  => 'Laundry',
            'title' => 'Clean clothes, no hassle',
            'text'  => 'Laundry service for guests, handy for longer stays and business trips.',
            'image' => 'images/amenities/laundry.jpg',
        ],
        [
            'name'  => 'Security',
            'title' => 'Safe from check-in to checkout',
            'text'  => 'Round-the-clock security, with Orbita smart locks on our rooms for your peace of mind.',
            'image' => 'images/amenities/security.jpg',
        ],
        [
            'name'  => 'Room service',
            'title' => 'Dining in your room',
            'text'  => 'Meals and drinks served to your suite, 24 hours a day.',
            'image' => 'images/amenities/room-service.jpg',
        ],
        [
            'name'  => 'Mosque',
            'title' => 'Prayer, close at hand',
            'text'  => 'A mosque for guests, so daily prayers fit easily into your stay.',
            'image' => 'images/amenities/mosque.jpg',
        ],
    ];
@endphp

<section class="py-20 md:py-28 bg-[#FDFCFB]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="max-w-xl">
            <h2 class="font-luxury text-4xl md:text-5xl text-[#0F0F0F] leading-[1.1]">Amenities</h2>
            <p class="mt-5 text-gray-600 leading-relaxed">Everything you need for a comfortable stay, under one roof.</p>
        </div>

        <div class="mt-16 space-y-16 md:space-y-28">
            @foreach($amenities as $amenity)
                <article class="grid gap-8 md:grid-cols-2 md:gap-16 lg:gap-24 items-center">

                    {{-- Image: left on odd rows, right on even rows --}}
                    <div class="overflow-hidden bg-gray-100 aspect-[4/3] group {{ $loop->even ? 'md:order-2' : '' }}">
                        <img src="{{ asset($amenity['image']) }}" alt="{{ $amenity['name'] }} at Decale Palace Hotel" loading="lazy" decoding="async"
                             class="w-full h-full object-cover transition-transform duration-[1.5s] ease-out group-hover:scale-105 motion-reduce:transition-none">
                    </div>

                    {{-- Text --}}
                    <div class="{{ $loop->even ? 'md:order-1' : '' }}">
                        <p class="text-sm text-[#C8102E]">{{ $amenity['name'] }}</p>
                        <h3 class="mt-3 font-luxury text-3xl md:text-4xl text-[#0F0F0F] leading-tight">{{ $amenity['title'] }}</h3>
                        <p class="mt-4 text-gray-600 leading-relaxed max-w-md">{{ $amenity['text'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. Philosophy --}}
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

<section class="py-20 md:py-28 bg-[#0F0F0F]">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="font-luxury text-4xl md:text-5xl text-white leading-[1.1]">Our core ethos</h2>

        <div class="mt-14 grid grid-cols-1 md:grid-cols-3 gap-12 lg:gap-16">
            @foreach($philosophies as $index => $item)
                <div class="group cursor-default">
                    <p class="font-luxury text-5xl text-[#D4AF37] opacity-50 group-hover:opacity-100 transition-opacity duration-500">0{{ $index + 1 }}</p>
                    <h3 class="mt-5 font-luxury text-2xl text-white">{{ $item['title'] }}</h3>
                    <p class="mt-3 text-sm text-white/60 leading-relaxed max-w-sm">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. Call to action --}}
<section class="py-20 md:py-28 bg-white">
    <div class="max-w-3xl mx-auto px-6 text-center">
        <h2 class="font-luxury text-4xl md:text-5xl text-[#0F0F0F] leading-[1.1]">Experience the masterpiece</h2>
        <p class="mt-6 text-gray-600 leading-relaxed">
            Your journey into unparalleled luxury begins here. Whether joining us for an evening of fine dining or a week-long corporate retreat, we await your arrival.
        </p>
        <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
            <a href="/rooms" class="bg-[#0F0F0F] text-[#D4AF37] px-8 py-3.5 text-sm font-semibold hover:bg-[#C8102E] hover:text-white transition-colors">Book your stay</a>
            <a href="/contact" class="border border-[#0F0F0F] px-8 py-3.5 text-sm font-semibold text-[#0F0F0F] hover:bg-[#0F0F0F] hover:text-[#D4AF37] transition-colors">Contact us</a>
        </div>
    </div>
</section>

@endsection