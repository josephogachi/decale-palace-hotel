{{-- resources/views/dining.blade.php --}}
@extends('layouts.app')

@section('title', 'Culinary Excellence | Decale Palace Hotel Dining')

@section('content')

{{-- 1. Hero --}}
<section class="relative h-[55vh] min-h-[360px] flex items-center justify-center overflow-hidden bg-[#0F0F0F]">
    <img src="{{ asset('images/dining/dining-hero.jpg') }}" alt="Decale Palace Hotel dining" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-[#0F0F0F]/55"></div>
    <div class="relative text-center px-6">
        <p class="text-sm text-[#D4AF37] mb-4">A taste of Nairobi</p>
        <h1 class="font-luxury text-5xl md:text-7xl text-white leading-[1.1]">Fine <span class="italic text-[#D4AF37]">Dining</span></h1>
    </div>
</section>

{{-- 2. Introduction --}}
<section class="py-16 md:py-24 bg-white">
    <div class="max-w-3xl mx-auto px-6 text-center">
        <h2 class="font-luxury text-3xl md:text-4xl text-[#0F0F0F] leading-tight">World-class gastronomy</h2>
        <p class="mt-6 text-gray-600 leading-relaxed">
            From our artisan coffee roasted in the Kenyan highlands to our chef's signature fusion dishes,
            every ingredient is sourced locally and prepared with international flair.
            Whether you are here for a business lunch or a romantic dinner, we set the stage for a memorable experience.
        </p>
    </div>
</section>

{{-- 3. Menu (categories come from the admin dashboard via $menuCategories) --}}
<section class="pb-20 md:pb-28 bg-white" id="menu">
    <div class="max-w-6xl mx-auto px-6">

        @if(count($menuCategories))

            {{-- Category tabs: built from whatever categories exist --}}
            @if(count($menuCategories) > 1)
                <div class="flex gap-2 overflow-x-auto pb-2 md:justify-center [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" role="tablist" aria-label="Menu categories" id="menu-tabs">
                    @foreach($menuCategories as $categoryName => $items)
                        <button type="button" role="tab"
                                id="tab-{{ Str::slug($categoryName) }}"
                                data-target="{{ Str::slug($categoryName) }}"
                                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                class="menu-tab shrink-0 px-5 py-2.5 text-sm font-semibold transition-colors {{ $loop->first ? 'bg-[#0F0F0F] text-[#D4AF37]' : 'text-gray-500 hover:text-[#0F0F0F]' }}">
                            {{ $categoryName }}
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- Category panels --}}
            <div class="mt-12 md:mt-16">
                @foreach($menuCategories as $categoryName => $items)
                    <div class="menu-panel" id="{{ Str::slug($categoryName) }}" role="tabpanel" aria-labelledby="tab-{{ Str::slug($categoryName) }}">
                        <h3 class="font-luxury text-3xl md:text-4xl text-[#0F0F0F] text-center">{{ $categoryName }}</h3>

                        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-x-16 lg:gap-x-24 gap-y-10">
                            @foreach($items as $item)
                                @php
                                    $tags = is_string($item->tags) ? (json_decode($item->tags, true) ?: []) : ($item->tags ?: []);
                                @endphp
                                <div class="group flex items-start gap-5">

                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" loading="lazy" decoding="async"
                                             class="w-20 h-20 shrink-0 object-cover bg-gray-100">
                                    @endif

                                    <div class="flex-grow min-w-0">
                                        <div class="flex justify-between items-baseline gap-4">
                                            <h4 class="font-luxury text-xl text-[#0F0F0F] group-hover:text-[#C8102E] transition-colors">{{ $item->name }}</h4>
                                            <span class="shrink-0 text-sm font-semibold text-[#D4AF37]">KES {{ number_format($item->price) }}</span>
                                        </div>

                                        @if($item->description)
                                            <p class="mt-1.5 text-sm text-gray-500 leading-relaxed">{{ $item->description }}</p>
                                        @endif

                                        @if(count($tags))
                                            <div class="mt-3 flex flex-wrap gap-2">
                                                @foreach($tags as $tag)
                                                    <span class="bg-[#C8102E]/5 text-[#C8102E] text-[11px] font-medium px-2.5 py-1">{{ $tag }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

        @else
            <div class="text-center py-16">
                <p class="font-luxury text-xl text-gray-400">Our seasonal menu is currently being updated. Please check back shortly.</p>
            </div>
        @endif

    </div>
</section>

{{-- 4. Lounge --}}
<section class="py-20 md:py-28 bg-[#0F0F0F]">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 items-center gap-12 lg:gap-20">
        <img src="{{ asset('images/dining/cocktail.jpg') }}" alt="Signature cocktails" loading="lazy" decoding="async"
             class="w-full aspect-[4/3] object-cover bg-white/5">
        <div>
            <p class="text-sm text-[#D4AF37]">Evening elegance</p>
            <h2 class="mt-3 font-luxury text-4xl md:text-5xl text-white leading-[1.1]">The Decale Lounge</h2>
            <p class="mt-6 text-white/60 leading-relaxed max-w-md">
                Unwind with our curated selection of international wines, aged spirits, and signature cocktails.
                Our mixologists are ready to craft your favorites in an atmosphere of sophisticated jazz and low-lit luxury.
            </p>
            <a href="/contact?type=restaurant#enquiry" class="inline-block mt-8 border border-[#D4AF37] text-[#D4AF37] px-8 py-3.5 text-sm font-semibold hover:bg-[#D4AF37] hover:text-[#0F0F0F] transition-colors">Book a table</a>
        </div>
    </div>
</section>

{{-- 5. Hours --}}
<section class="py-16 md:py-24 bg-[#FDFCFB]">
    <div class="max-w-5xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-3 gap-10 text-center">
        <div>
            <h5 class="font-luxury text-2xl text-[#0F0F0F]">Breakfast</h5>
            <p class="mt-2 text-sm text-gray-500">Daily, 06:30 AM to 10:30 AM</p>
        </div>
        <div>
            <h5 class="font-luxury text-2xl text-[#0F0F0F]">Lunch &amp; dinner</h5>
            <p class="mt-2 text-sm text-gray-500">Daily, 12:00 PM to 11:00 PM</p>
        </div>
        <div>
            <h5 class="font-luxury text-2xl text-[#0F0F0F]">Room service</h5>
            <p class="mt-2 text-sm text-gray-500">Available 24 hours</p>
        </div>
    </div>
</section>

<script>
(function () {
    var tabs = document.querySelectorAll('.menu-tab');
    var panels = document.querySelectorAll('.menu-panel');
    if (!tabs.length) return; // single category: show everything as is

    function show(id) {
        panels.forEach(function (p) { p.hidden = (p.id !== id); });
        tabs.forEach(function (t) {
            var active = t.getAttribute('data-target') === id;
            t.setAttribute('aria-selected', active ? 'true' : 'false');
            t.classList.toggle('bg-[#0F0F0F]', active);
            t.classList.toggle('text-[#D4AF37]', active);
            t.classList.toggle('text-gray-500', !active);
            if (active && t.scrollIntoView) {
                t.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        });
    }

    tabs.forEach(function (t) {
        t.addEventListener('click', function () {
            var id = t.getAttribute('data-target');
            show(id);
            if (history.replaceState) history.replaceState(null, '', '#' + id);
        });
    });

    // Open the tab named in the URL (e.g. /dining#dinner), otherwise the first one
    var fromHash = location.hash.replace('#', '');
    var valid = Array.prototype.some.call(panels, function (p) { return p.id === fromHash; });
    show(valid ? fromHash : panels[0].id);
})();
</script>

@endsection