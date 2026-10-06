<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>{{ config('app.name', 'Decale Jewel Stone | Luxury Hotel in Nairobi') }}</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cinzel:400,600,700,800|playfair-display:400,600,700|inter:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* The new ultra-luxury font class */
        .font-luxury { font-family: 'Cinzel', serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 flex flex-col min-h-screen">

    <header x-data="{ mobileMenuOpen: false }" class="bg-white sticky top-0 z-50 shadow-md transition-all duration-300">
        <div class="hidden md:block bg-[#C8102E] text-white py-1.5">
            <div class="max-w-7xl mx-auto px-6 flex justify-between items-center text-[10px] font-bold uppercase tracking-widest">
                <div class="flex gap-6">
                    <span class="flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg> {{ $settings?->hotel_phone ?? '+254 700 000 000' }}</span>
                    <span class="flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg> {{ $settings?->hotel_email ?? 'reservations@decalejewelstone.com' }}</span>
                </div>
                <div class="flex gap-4">
                    <a href="#" class="hover:text-[#FFD700] transition-colors">Facebook</a>
                    <a href="#" class="hover:text-[#FFD700] transition-colors">Instagram</a>
                </div>
            </div>
        </div>

        <nav class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">
            
            <a href="/" class="flex-shrink-0 z-50 relative">
                @if($settings?->logo)
                    <img src="{{ asset('storage/' . $settings->logo) }}" alt="Decale Jewel Stone Logo" class="h-14 md:h-16 w-auto object-contain">
                @else
                    <h1 class="font-luxury font-bold text-2xl md:text-3xl text-[#0F0F0F] tracking-widest uppercase">
                        Decale <span class="text-[#D4AF37]">Jewel</span>
                    </h1>
                @endif
            </a>

            <div class="hidden md:flex items-center space-x-10">
                <a href="/" class="text-[#0F0F0F] text-[11px] font-bold uppercase tracking-[0.15em] hover:text-[#C8102E] transition-colors relative group">
                    Home
                    <span class="absolute -bottom-2 left-0 w-0 h-[2px] bg-[#D4AF37] transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="/about" class="text-[#0F0F0F] text-[11px] font-bold uppercase tracking-[0.15em] hover:text-[#C8102E] transition-colors relative group">
                    Our Story
                    <span class="absolute -bottom-2 left-0 w-0 h-[2px] bg-[#D4AF37] transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="/suites" class="text-[#0F0F0F] text-[11px] font-bold uppercase tracking-[0.15em] hover:text-[#C8102E] transition-colors relative group">
                    Suites
                    <span class="absolute -bottom-2 left-0 w-0 h-[2px] bg-[#D4AF37] transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="/dining" class="text-[#0F0F0F] text-[11px] font-bold uppercase tracking-[0.15em] hover:text-[#C8102E] transition-colors relative group">
                    Dining
                    <span class="absolute -bottom-2 left-0 w-0 h-[2px] bg-[#D4AF37] transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="/contact" class="text-[#0F0F0F] text-[11px] font-bold uppercase tracking-[0.15em] hover:text-[#C8102E] transition-colors relative group">
                    Contact
                    <span class="absolute -bottom-2 left-0 w-0 h-[2px] bg-[#D4AF37] transition-all duration-300 group-hover:w-full"></span>
                </a>
            </div>

            <div class="hidden md:block">
                <a href="/#booking" class="bg-[#0F0F0F] text-[#D4AF37] px-8 py-3 text-xs font-bold uppercase tracking-[0.2em] hover:bg-[#C8102E] hover:text-white transition-all duration-300 shadow-md rounded inline-block border border-transparent hover:border-[#8B0000]">
                    Book Now
                </a>
            </div>

            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-[#0F0F0F] hover:text-[#C8102E] focus:outline-none z-50 relative p-2">
                <svg x-show="!mobileMenuOpen" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                <svg x-show="mobileMenuOpen" class="w-8 h-8 text-[#C8102E]" x-cloak fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </nav>

        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             x-cloak
             class="md:hidden absolute top-full left-0 w-full bg-white border-b-4 border-[#D4AF37] shadow-2xl">
            <div class="px-6 py-6 flex flex-col space-y-5 text-center">
                <a href="/" class="text-[#0F0F0F] text-sm font-bold uppercase tracking-widest hover:text-[#C8102E]">Home</a>
                <div class="w-12 h-[1px] bg-gray-200 mx-auto"></div>
                <a href="/about" class="text-[#0F0F0F] text-sm font-bold uppercase tracking-widest hover:text-[#C8102E]">Our Story</a>
                <div class="w-12 h-[1px] bg-gray-200 mx-auto"></div>
                <a href="/rooms" class="text-[#0F0F0F] text-sm font-bold uppercase tracking-widest hover:text-[#C8102E]">Suites</a>
                <div class="w-12 h-[1px] bg-gray-200 mx-auto"></div>
                <a href="/dining" class="text-[#0F0F0F] text-sm font-bold uppercase tracking-widest hover:text-[#C8102E]">Dining</a>
                <div class="w-12 h-[1px] bg-gray-200 mx-auto"></div>
                <a href="/contact" class="text-[#0F0F0F] text-sm font-bold uppercase tracking-widest hover:text-[#C8102E]">Contact</a>
                <a href="/#booking" class="bg-[#D4AF37] text-black py-4 mt-4 text-sm font-bold uppercase tracking-[0.2em] rounded shadow-lg mx-4">Book Now</a>
            </div>
        </div>
    </header>

    <div class="flex-grow">
        @yield('content')
    </div>

    <footer class="bg-[#0F0F0F] pt-20 pb-10 border-t-4 border-[#C8102E] relative overflow-hidden">
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-[#D4AF37] rounded-full opacity-[0.03] blur-3xl -translate-x-1/2 translate-y-1/2"></div>
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="md:col-span-1">
                    @if($settings?->logo)
                        <img src="{{ asset('storage/' . $settings->logo) }}" alt="Decale Jewel Stone" class="h-16 w-auto mb-6 object-contain">
                    @else
                        <h2 class="font-luxury font-bold uppercase text-2xl text-white tracking-widest mb-6">
                            Decale <span class="text-[#D4AF37]">Jewel</span>
                        </h2>
                    @endif
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">
                        A classic jewel in the heart of Nairobi, offering unparalleled luxury, exquisite dining, and bespoke hospitality for the modern traveler.
                    </p>
                </div>

                <div class="md:col-span-1">
                    <h4 class="text-white font-serif text-xl mb-6 flex items-center gap-3">
                        <div class="h-[2px] w-6 bg-[#C8102E]"></div> Quick Links
                    </h4>
                    <ul class="space-y-3">
                        <li><a href="/about" class="text-gray-400 text-sm hover:text-[#D4AF37] hover:translate-x-2 transition-all inline-block">Our Story</a></li>
                        <li><a href="/suites" class="text-gray-400 text-sm hover:text-[#D4AF37] hover:translate-x-2 transition-all inline-block">Accommodations</a></li>
                        <li><a href="/dining" class="text-gray-400 text-sm hover:text-[#D4AF37] hover:translate-x-2 transition-all inline-block">Dining & Menus</a></li>
                        <li><a href="/contact" class="text-gray-400 text-sm hover:text-[#D4AF37] hover:translate-x-2 transition-all inline-block">Contact Us</a></li>
                    </ul>
                </div>

                <div class="md:col-span-1">
                    <h4 class="text-white font-serif text-xl mb-6 flex items-center gap-3">
                        <div class="h-[2px] w-6 bg-[#C8102E]"></div> Contact Us
                    </h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#D4AF37] mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span class="text-gray-400 text-sm">{{ $settings?->address ?? '4th Parklands Avenue, Nairobi, Kenya' }}</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-[#D4AF37] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span class="text-gray-400 text-sm">{{ $settings?->hotel_phone ?? '+254 793 332 222' }}</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-[#D4AF37] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span class="text-gray-400 text-sm">{{ $settings?->hotel_email ?? 'info@decalejewelstone.com' }}</span>
                        </li>
                    </ul>
                </div>

                <div class="md:col-span-1">
                    <h4 class="text-white font-serif text-xl mb-6 flex items-center gap-3">
                        <div class="h-[2px] w-6 bg-[#C8102E]"></div> Newsletter
                    </h4>
                    <form class="flex flex-col gap-3">
                        <input type="email" placeholder="Email Address" class="w-full bg-white/5 border border-white/10 p-3 text-sm rounded focus:ring-2 focus:ring-[#D4AF37] outline-none text-white transition-all">
                        <button type="button" class="w-full bg-[#D4AF37] text-[#0F0F0F] font-bold py-3 uppercase text-xs tracking-widest hover:bg-[#C8102E] hover:text-white transition-colors duration-300 rounded">Subscribe</button>
                    </form>
                </div>
            </div>

            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-gray-500 tracking-wider">
                <p>&copy; {{ date('Y') }} Decale Jewel Stone. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-[#D4AF37]">Privacy Policy</a>
                    <a href="#" class="hover:text-[#D4AF37]">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>