{{-- resources/views/contact.blade.php --}}
@extends('layouts.app')

@section('title', 'Contact Us | Decale Palace Hotel')

@section('content')

@php
    // Department emails: set in config/hotel.php (see ContactController.php), falling back to the main hotel email.
    $generalEmail     = $settings->email;
    $reservationEmail = config('hotel.reservations_email') ?: $settings->email;
    $restaurantEmail  = config('hotel.restaurant_email') ?: $settings->email;
    $directionsUrl    = 'https://www.google.com/maps/dir/?api=1&destination=-1.27820934870963,36.84875657501316';
    $selectedType     = old('type', request('type', 'general'));
    $inputClass = 'mt-2 w-full bg-[#FDFCFB] border border-gray-200 px-4 py-3 text-sm text-[#0F0F0F] placeholder-gray-400 focus:outline-none focus:border-[#D4AF37] transition-colors';
@endphp

{{-- 1. Header --}}
<section class="pt-32 pb-12 md:pt-44 md:pb-16 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="font-luxury text-5xl md:text-7xl text-[#0F0F0F] leading-[1.1]">
            Let's start a <span class="text-[#D4AF37] italic">conversation.</span>
        </h1>
        <p class="mt-6 max-w-xl text-gray-600 leading-relaxed">
            Reservations, dining, airport pickups or general enquiries: reach the Decale Palace Hotel team directly, or send us a message below.
        </p>
    </div>
</section>

{{-- 2. Details + form --}}
<section class="pb-20 md:pb-28 bg-white">
    <div class="max-w-7xl mx-auto px-6 grid gap-16 lg:grid-cols-12 lg:gap-20">

        {{-- LEFT: details --}}
        <div class="lg:col-span-5 space-y-9 order-2 lg:order-1">

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-[0.25em] text-gray-400">Visit</h2>
                <p class="mt-3 font-luxury text-2xl text-[#0F0F0F] leading-snug">General Wairunge Street</p>
                <p class="mt-1 text-gray-500">Eastleigh, Nairobi, Kenya</p>
                <a href="{{ $directionsUrl }}" target="_blank" rel="noopener"
                   class="inline-block mt-3 text-sm text-[#C8102E] underline underline-offset-4 hover:text-[#0F0F0F] transition-colors">Get directions</a>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-[0.25em] text-gray-400">Phone</h2>
                <a href="tel:{{ $settings->phone }}" class="mt-3 inline-block font-medium text-[#0F0F0F] hover:text-[#C8102E] transition-colors">{{ $settings->phone }}</a>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-[0.25em] text-gray-400">Email</h2>
                <dl class="mt-3 space-y-4">
                    <div>
                        <dt class="text-sm text-gray-500">General enquiries</dt>
                        <dd><a href="mailto:{{ $generalEmail }}" class="font-medium text-[#0F0F0F] hover:text-[#C8102E] transition-colors break-all">{{ $generalEmail }}</a></dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Reservations</dt>
                        <dd><a href="mailto:{{ $reservationEmail }}" class="font-medium text-[#0F0F0F] hover:text-[#C8102E] transition-colors break-all">{{ $reservationEmail }}</a></dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Restaurant</dt>
                        <dd><a href="mailto:{{ $restaurantEmail }}" class="font-medium text-[#0F0F0F] hover:text-[#C8102E] transition-colors break-all">{{ $restaurantEmail }}</a></dd>
                    </div>
                </dl>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-[0.25em] text-gray-400">Airport pickup</h2>
                <p class="mt-3 text-sm text-gray-600 leading-relaxed max-w-sm">Tell us your flight details and we will arrange your transfer to the hotel.</p>
                <a href="#enquiry" data-enquiry="airport"
                   class="inline-block mt-4 bg-[#0F0F0F] text-[#D4AF37] px-6 py-3 text-sm font-semibold hover:bg-[#C8102E] hover:text-white transition-colors">Request a pickup</a>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-[0.25em] text-gray-400">Follow and message</h2>
                <div class="mt-4 flex gap-3">
                    <a href="https://wa.me/254700000000" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp"
                       class="w-11 h-11 rounded-full border border-[#0F0F0F]/15 text-[#0F0F0F] flex items-center justify-center hover:bg-[#0F0F0F] hover:text-[#D4AF37] hover:border-[#0F0F0F] transition-colors">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.937 3.659 1.432 5.631 1.433h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    </a>
                    <a href="#" aria-label="Instagram" title="Instagram"
                       class="w-11 h-11 rounded-full border border-[#0F0F0F]/15 text-[#0F0F0F] flex items-center justify-center hover:bg-[#0F0F0F] hover:text-[#D4AF37] hover:border-[#0F0F0F] transition-colors">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.17.054 1.805.249 2.227.412.56.216.96.472 1.381.893.42.42.677.82.893 1.38.163.423.358 1.058.412 2.228.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.054 1.17-.249 1.805-.412 2.227-.216.56-.472.96-.893 1.381-.42.42-.82.677-1.38.893-.423.163-1.058.358-2.228.412-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.054-1.805-.249-2.227-.412-.56-.216-.96-.472-1.381-.893-.42-.42-.677-.82-.893-1.38-.163-.423-.358-1.058-.412-2.228-.058-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.054-1.17.249-1.805.412-2.227.216-.56.472-.96.893-1.381.42-.42.82-.677 1.38-.893.423-.163 1.058-.358 2.228-.412 1.266-.058 1.646-.07 4.85-.07ZM12 0C8.741 0 8.333.014 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.058-1.28.072-1.689.072-4.948 0-3.259-.014-3.668-.072-4.948-.06-1.277-.262-2.148-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.335.935 20.665.333 19.876.63c-.765.296-1.636.499-2.913.558C15.668.014 15.259 0 12 0Zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324ZM12 16a4.162 4.162 0 1 1 0-8.324A4.162 4.162 0 0 1 12 16Zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881Z"/></svg>
                    </a>
                    <a href="#" aria-label="Facebook" title="Facebook"
                       class="w-11 h-11 rounded-full border border-[#0F0F0F]/15 text-[#0F0F0F] flex items-center justify-center hover:bg-[#0F0F0F] hover:text-[#D4AF37] hover:border-[#0F0F0F] transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#" aria-label="TikTok" title="TikTok"
                       class="w-11 h-11 rounded-full border border-[#0F0F0F]/15 text-[#0F0F0F] flex items-center justify-center hover:bg-[#0F0F0F] hover:text-[#D4AF37] hover:border-[#0F0F0F] transition-colors">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.525.02c1.31-.036 2.612-.01 3.916-.01.08 1.537.63 3.034 1.626 4.228.444.545 1.02.99 1.683 1.32v3.946c-.402-.053-.788-.16-1.156-.314a6.723 6.723 0 0 1-1.87-1.123c-.443-.366-.83-.794-1.14-1.27-.398-.58-.674-1.23-.81-1.91h-.04v10.87c.034 2.392-1.103 4.634-3.035 5.932a8.16 8.16 0 0 1-7.661.43 8.16 8.16 0 0 1-4.693-6.813c-.236-2.43.944-4.87 3.037-6.134a8.16 8.16 0 0 1 7.66-.447c.663.285 1.257.707 1.752 1.235V.02z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- RIGHT: contact form --}}
        <div class="lg:col-span-7 order-1 lg:order-2" id="enquiry">
            <h2 class="font-luxury text-3xl md:text-4xl text-[#0F0F0F] leading-tight">Send us a message</h2>
            <p class="mt-3 text-sm text-gray-500">We reply within one working day. Fields marked * are required.</p>

            @if(session('success'))
                <div class="mt-8 bg-[#FDFCFB] border border-[#D4AF37] px-5 py-4 text-sm text-[#0F0F0F]" role="status">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="mt-8 bg-[#C8102E]/5 border border-[#C8102E]/30 px-5 py-4 text-sm text-[#C8102E]" role="alert">Please check the highlighted fields and try again.</div>
            @endif

            <form method="POST" action="{{ route('contact.send') }}" class="mt-8 grid gap-6 sm:grid-cols-2" novalidate>
                @csrf

                {{-- Honeypot: real visitors never see or fill this --}}
                <div class="hidden" aria-hidden="true">
                    <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="sm:col-span-2">
                    <label for="type" class="text-sm font-medium text-[#0F0F0F]">I am contacting you about *</label>
                    <select id="type" name="type" class="{{ $inputClass }}">
                        <option value="general" @selected($selectedType === 'general')>General enquiry</option>
                        <option value="reservation" @selected($selectedType === 'reservation')>Room reservation</option>
                        <option value="restaurant" @selected($selectedType === 'restaurant')>Restaurant</option>
                        <option value="airport" @selected($selectedType === 'airport')>Airport pickup request</option>
                    </select>
                    @error('type')<p class="mt-1 text-xs text-[#C8102E]">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="name" class="text-sm font-medium text-[#0F0F0F]">Full name *</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" class="{{ $inputClass }}" placeholder="Your name">
                    @error('name')<p class="mt-1 text-xs text-[#C8102E]">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="text-sm font-medium text-[#0F0F0F]">Email *</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" class="{{ $inputClass }}" placeholder="you@example.com">
                    @error('email')<p class="mt-1 text-xs text-[#C8102E]">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="phone" class="text-sm font-medium text-[#0F0F0F]">Phone / WhatsApp</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" class="{{ $inputClass }}" placeholder="+254 ...">
                    @error('phone')<p class="mt-1 text-xs text-[#C8102E]">{{ $message }}</p>@enderror
                </div>

                {{-- Airport pickup details: shown only for airport requests --}}
                <div id="airport-fields" class="sm:col-span-2 grid gap-6 sm:grid-cols-3 {{ $selectedType === 'airport' ? '' : 'hidden' }}">
                    <div>
                        <label for="flight_number" class="text-sm font-medium text-[#0F0F0F]">Flight number *</label>
                        <input id="flight_number" type="text" name="flight_number" value="{{ old('flight_number') }}" class="{{ $inputClass }}" placeholder="e.g. KQ 100">
                        @error('flight_number')<p class="mt-1 text-xs text-[#C8102E]">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="arrival_at" class="text-sm font-medium text-[#0F0F0F]">Arrival date and time *</label>
                        <input id="arrival_at" type="datetime-local" name="arrival_at" value="{{ old('arrival_at') }}" class="{{ $inputClass }}">
                        @error('arrival_at')<p class="mt-1 text-xs text-[#C8102E]">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="passengers" class="text-sm font-medium text-[#0F0F0F]">Passengers</label>
                        <input id="passengers" type="number" min="1" max="20" name="passengers" value="{{ old('passengers', 1) }}" class="{{ $inputClass }}">
                        @error('passengers')<p class="mt-1 text-xs text-[#C8102E]">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label for="message" class="text-sm font-medium text-[#0F0F0F]">Message *</label>
                    <textarea id="message" name="message" rows="5" class="{{ $inputClass }} resize-y" placeholder="How can we help?">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-xs text-[#C8102E]">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" class="bg-[#0F0F0F] text-[#D4AF37] px-8 py-3.5 text-sm font-semibold hover:bg-[#C8102E] hover:text-white transition-colors">Send message</button>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- 3. Amenities --}}
<section class="py-16 md:py-20 bg-[#FDFCFB]">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 lg:grid-cols-4 gap-y-10 gap-x-6">
        <div class="flex items-center gap-4">
            <svg class="w-7 h-7 shrink-0 text-[#D4AF37]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="12" cy="12" r="3"/><path d="M12 7v1M12 16v1M7 12H6M17 12h-1"/></svg>
            <span class="text-sm font-medium text-[#0F0F0F]">Secure parking</span>
        </div>
        <div class="flex items-center gap-4">
            <svg class="w-7 h-7 shrink-0 text-[#D4AF37]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>
            <span class="text-sm font-medium text-[#0F0F0F]">High-speed fiber</span>
        </div>
        <div class="flex items-center gap-4">
            <svg class="w-7 h-7 shrink-0 text-[#D4AF37]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <span class="text-sm font-medium text-[#0F0F0F]">24/7 security</span>
        </div>
        <div class="flex items-center gap-4">
            <svg class="w-7 h-7 shrink-0 text-[#D4AF37]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            <span class="text-sm font-medium text-[#0F0F0F]">Airport pickup</span>
        </div>
    </div>
</section>

{{-- 4. Newsletter --}}
<section class="py-16 md:py-20 bg-[#0F0F0F]">
    <div class="max-w-7xl mx-auto px-6 grid gap-8 md:grid-cols-2 md:items-center">
        <div>
            <h2 class="font-luxury text-3xl md:text-4xl text-white leading-tight">Stay updated on exclusive offers</h2>
            <p class="mt-3 text-sm text-white/50">Occasional news and special rates from Decale Palace Hotel.</p>
        </div>
        <form class="flex gap-2 md:justify-end">
            <input type="email" placeholder="Your email" aria-label="Your email"
                   class="flex-grow md:max-w-sm bg-white/5 border border-white/15 px-4 py-3 text-white text-sm placeholder-white/40 focus:outline-none focus:border-[#D4AF37]">
            <button type="button" class="bg-[#D4AF37] text-[#0F0F0F] px-6 py-3 text-sm font-semibold hover:bg-white transition-colors">Join</button>
        </form>
    </div>
</section>

{{-- 5. Map (sits directly above the footer) --}}
<section class="relative w-full h-[420px] md:h-[520px] bg-gray-100" aria-label="Map showing Decale Palace Hotel location">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.8255156376895!2d36.84875657501316!3d-1.27820934870963!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f114b52d25bbd%3A0xb27c30167fd434b3!2sDecale%20Palace%20Hotel!5e0!3m2!1sen!2ske!4v1791298372658!5m2!1sen!2ske"
        class="absolute inset-0 w-full h-full border-0 grayscale hover:grayscale-0 transition-all duration-700"
        title="Decale Palace Hotel location map"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="strict-origin-when-cross-origin">
    </iframe>

    {{-- Address card --}}
    <div class="absolute left-5 bottom-5 md:left-10 md:bottom-10 right-5 md:right-auto md:w-80 bg-white p-6 shadow-lg">
        <p class="font-luxury text-xl text-[#0F0F0F]">Decale Palace Hotel</p>
        <p class="mt-1 text-sm text-gray-500">General Wairunge Street, Eastleigh, Nairobi</p>
        <a href="{{ $directionsUrl }}" target="_blank" rel="noopener"
           class="mt-5 inline-flex items-center gap-2 bg-[#0F0F0F] text-[#D4AF37] px-5 py-3 text-sm font-semibold hover:bg-[#C8102E] hover:text-white transition-colors">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            Get live GPS directions
        </a>
    </div>
</section>

<script>
(function () {
    var select = document.getElementById('type');
    var airport = document.getElementById('airport-fields');
    var form = document.getElementById('enquiry');
    if (!select || !airport) return;

    function toggleAirport() {
        airport.classList.toggle('hidden', select.value !== 'airport');
    }
    select.addEventListener('change', toggleAirport);

    // "Request a pickup" buttons preselect the enquiry type and jump to the form
    document.querySelectorAll('[data-enquiry]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            select.value = link.getAttribute('data-enquiry');
            toggleAirport();
            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    @if($errors->any() || session('success'))
        form.scrollIntoView({ block: 'start' });
    @endif
})();
</script>

@endsection