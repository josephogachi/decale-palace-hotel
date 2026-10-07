<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <title>@yield('title', config('app.name', 'Decale Palace Hotel | Luxury Hotel in Eastleigh, Nairobi'))</title>
    <meta name="description" content="@yield('meta_description', 'Decale Palace Hotel in Eastleigh, Nairobi. Elegant rooms, a restaurant and coffee house, and attentive service.')">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cinzel:400,600,700,800|playfair-display:400,600,700|inter:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .font-luxury { font-family: 'Cinzel', serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>

@php
    // Hotel details used in the header, footer and WhatsApp button. Edit here.
    $hotelName      = 'Decale Palace Hotel';
    $hotelEmail     = 'info@decalepalacehotel.com';
    $hotelPhone     = '0707 699 999';
    $hotelPhoneTel  = '+254707699999';
    $hotelAddress1  = 'General Wairunge Street';
    $hotelAddress2  = 'Eastleigh, Nairobi, Kenya';
    $directionsUrl  = 'https://www.google.com/maps/dir/?api=1&destination=-1.27820934870963,36.84875657501316';
    $whatsappUrl    = 'https://wa.me/254707699999?text=' . rawurlencode('Hello Decale Palace Hotel, I would like to make an enquiry.');

    $navLinks = [
        ['label' => 'Home',      'href' => '/',        'active' => request()->is('/')],
        ['label' => 'Our Story', 'href' => '/about',   'active' => request()->is('about')],
        ['label' => 'Suites',    'href' => '/suites',  'active' => request()->is('suites*') || request()->is('rooms*')],
        ['label' => 'Dining',    'href' => '/dining',  'active' => request()->is('dining*')],
        ['label' => 'Contact',   'href' => '/contact', 'active' => request()->is('contact*')],
    ];
@endphp

<body class="font-sans antialiased bg-white text-[#0F0F0F] flex flex-col min-h-screen">

    {{-- HEADER --}}
    <header x-data="{ mobileMenuOpen: false, scrolled: false }"
            @scroll.window="scrolled = window.scrollY > 8"
            :class="scrolled ? 'shadow-[0_1px_12px_rgba(0,0,0,0.08)]' : ''"
            class="sticky top-0 z-50 bg-white/95 backdrop-blur transition-shadow duration-300">

        <nav class="max-w-7xl mx-auto px-5 md:px-8 h-20 flex items-center justify-between">

            {{-- Logo --}}
            <a href="/" class="relative z-50 flex-shrink-0" aria-label="{{ $hotelName }} home">
                @if($settings?->logo)
                    <img src="{{ asset('storage/' . $settings->logo) }}" alt="{{ $hotelName }}" class="h-12 md:h-14 w-auto object-contain">
                @else
                    <span class="block leading-none">
                        <span class="block font-luxury font-bold text-xl md:text-2xl tracking-[0.18em] uppercase text-[#0F0F0F]">Decale <span class="text-[#D4AF37]">Palace</span></span>
                        <span class="mt-1.5 block text-[10px] uppercase tracking-[0.5em] text-gray-400">Hotel</span>
                    </span>
                @endif
            </a>

            {{-- Desktop links --}}
            <div class="hidden md:flex items-center gap-9">
                @foreach($navLinks as $link)
                    <a href="{{ $link['href'] }}"
                       class="text-sm font-medium transition-colors {{ $link['active'] ? 'text-[#C8102E]' : 'text-[#0F0F0F] hover:text-[#C8102E]' }}"
                       @if($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                @endforeach
            </div>

            {{-- Desktop CTA --}}
            <div class="hidden md:block">
                <a href="/#booking" class="inline-block bg-[#0F0F0F] text-[#D4AF37] px-7 py-3 text-sm font-semibold hover:bg-[#C8102E] hover:text-white transition-colors">Book now</a>
            </div>

            {{-- Mobile toggle --}}
            <button @click="mobileMenuOpen = !mobileMenuOpen" type="button"
                    class="md:hidden relative z-50 p-2 -mr-2 text-[#0F0F0F] hover:text-[#C8102E] focus:outline-none"
                    :aria-expanded="mobileMenuOpen.toString()" aria-label="Toggle menu">
                <svg x-show="!mobileMenuOpen" class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="mobileMenuOpen" x-cloak class="w-7 h-7 text-[#C8102E]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </nav>

        {{-- Mobile menu --}}
        <div x-show="mobileMenuOpen" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-3"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-3"
             @click.outside="mobileMenuOpen = false"
             class="md:hidden absolute top-full inset-x-0 bg-white shadow-[0_12px_24px_rgba(0,0,0,0.1)]">
            <div class="px-5 pt-4 pb-8">
                <div class="flex flex-col">
                    @foreach($navLinks as $link)
                        <a href="{{ $link['href'] }}" @click="mobileMenuOpen = false"
                           class="py-3 font-luxury text-xl {{ $link['active'] ? 'text-[#C8102E]' : 'text-[#0F0F0F] hover:text-[#C8102E]' }} transition-colors">{{ $link['label'] }}</a>
                    @endforeach
                </div>

                <a href="/#booking" @click="mobileMenuOpen = false"
                   class="mt-6 block bg-[#0F0F0F] text-[#D4AF37] text-center py-3.5 text-sm font-semibold hover:bg-[#C8102E] hover:text-white transition-colors">Book now</a>

                <div class="mt-6 flex flex-col gap-2 text-sm text-gray-500">
                    <a href="tel:{{ $hotelPhoneTel }}" class="hover:text-[#C8102E] transition-colors">{{ $hotelPhone }}</a>
                    <a href="mailto:{{ $hotelEmail }}" class="hover:text-[#C8102E] transition-colors">{{ $hotelEmail }}</a>
                </div>
            </div>
        </div>
    </header>

    {{-- PAGE CONTENT --}}
    <div class="flex-grow">
        @yield('content')
    </div>

    {{-- FOOTER --}}
    <footer class="bg-[#0F0F0F] text-white pt-16 md:pt-24 pb-8">
        <div class="max-w-7xl mx-auto px-5 md:px-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-12 lg:gap-10">

                {{-- Brand --}}
                <div class="lg:col-span-4">
                    @if($settings?->logo)
                        <img src="{{ asset('storage/' . $settings->logo) }}" alt="{{ $hotelName }}" class="h-14 w-auto object-contain">
                    @else
                        <p class="font-luxury font-bold text-2xl uppercase tracking-[0.18em]">Decale <span class="text-[#D4AF37]">Palace</span></p>
                        <p class="mt-1.5 text-[10px] uppercase tracking-[0.5em] text-white/40">Hotel</p>
                    @endif
                    <p class="mt-6 text-sm text-white/60 leading-relaxed max-w-xs">
                        A comfortable, well-appointed hotel in the heart of Eastleigh, Nairobi, with elegant rooms, dining and attentive service.
                    </p>
                </div>

                {{-- Explore --}}
                <div class="lg:col-span-2">
                    <h4 class="font-luxury text-lg">Explore</h4>
                    <ul class="mt-5 space-y-3 text-sm">
                        <li><a href="/about" class="text-white/60 hover:text-[#D4AF37] transition-colors">Our Story</a></li>
                        <li><a href="/suites" class="text-white/60 hover:text-[#D4AF37] transition-colors">Accommodations</a></li>
                        <li><a href="/dining" class="text-white/60 hover:text-[#D4AF37] transition-colors">Dining &amp; Menus</a></li>
                        <li><a href="/contact" class="text-white/60 hover:text-[#D4AF37] transition-colors">Contact Us</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div class="lg:col-span-3">
                    <h4 class="font-luxury text-lg">Contact</h4>
                    <ul class="mt-5 space-y-4 text-sm text-white/60">
                        <li>
                            <span class="block text-white/40 text-xs">Visit</span>
                            <a href="{{ $directionsUrl }}" target="_blank" rel="noopener" class="hover:text-[#D4AF37] transition-colors">{{ $hotelAddress1 }}<br>{{ $hotelAddress2 }}</a>
                        </li>
                        <li>
                            <span class="block text-white/40 text-xs">Call</span>
                            <a href="tel:{{ $hotelPhoneTel }}" class="hover:text-[#D4AF37] transition-colors">{{ $hotelPhone }}</a>
                        </li>
                        <li>
                            <span class="block text-white/40 text-xs">Email</span>
                            <a href="mailto:{{ $hotelEmail }}" class="hover:text-[#D4AF37] transition-colors break-all">{{ $hotelEmail }}</a>
                        </li>
                    </ul>
                </div>

                {{-- Newsletter --}}
                <div class="lg:col-span-3">
                    <h4 class="font-luxury text-lg">Newsletter</h4>
                    <p class="mt-5 text-sm text-white/60">News and special rates, now and then.</p>
                    <form class="mt-4 flex flex-col gap-3">
                        <input type="email" placeholder="Email address" aria-label="Email address"
                               class="w-full bg-white/5 border border-white/15 px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-[#D4AF37] transition-colors">
                        <button type="button" class="w-full bg-[#D4AF37] text-[#0F0F0F] py-3 text-sm font-semibold hover:bg-white transition-colors">Subscribe</button>
                    </form>
                </div>
            </div>

            {{-- Bottom bar --}}
            <div class="mt-16 flex flex-col md:flex-row md:items-center md:justify-between gap-4 text-xs text-white/40">
                <p>&copy; {{ date('Y') }} {{ $hotelName }}. All rights reserved.</p>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                    <a href="#" class="hover:text-[#D4AF37] transition-colors">Facebook</a>
                    <a href="#" class="hover:text-[#D4AF37] transition-colors">Instagram</a>
                    <a href="#" class="hover:text-[#D4AF37] transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-[#D4AF37] transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- FLOATING WHATSAPP BUTTON --}}
    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener"
       class="group fixed z-40 right-4 bottom-4 md:right-6 md:bottom-6 flex items-center gap-3"
       style="margin-bottom: env(safe-area-inset-bottom, 0px);"
       aria-label="Chat with {{ $hotelName }} on WhatsApp">
        <span class="hidden md:block bg-white text-[#0F0F0F] text-sm font-medium px-4 py-2 shadow-[0_2px_10px_rgba(0,0,0,0.15)] opacity-0 translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 pointer-events-none">Chat with us</span>
        <span class="relative flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-[0_4px_16px_rgba(0,0,0,0.25)] transition-transform duration-300 group-hover:scale-110">
            <span class="absolute inset-0 rounded-full bg-[#25D366] opacity-40 animate-ping motion-reduce:hidden" aria-hidden="true"></span>
            <svg class="relative w-7 h-7 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.937 3.659 1.432 5.631 1.433h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
        </span>
    </a>

</body>
</html>