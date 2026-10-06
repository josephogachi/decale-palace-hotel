{{-- resources/views/contact.blade.php --}}
@extends('layouts.app')

@section('title', 'Connect With Us | Decale Jewel Stone')

@section('content')

<style>
    .contact-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    .contact-card:hover { transform: translateY(-5px); border-color: #D4AF37; }
    .social-btn { @apply w-12 h-12 rounded-full flex items-center justify-center text-white transition-all duration-300 hover:scale-110 shadow-lg; }
    .whatsapp-bg { background: #25D366; }
    .facebook-bg { background: #1877F2; }
    .instagram-bg { background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); }
    .tiktok-bg { background: #000000; border: 1px solid rgba(255,255,255,0.1); }
    
    /* Fallback Icon Styling */
    .icon-box svg { width: 20px; height: 20px; stroke-width: 2; fill: none; stroke: currentColor; }
</style>

{{-- 1. Hero / Title Section --}}
<section class="pt-32 pb-12 md:pt-48 md:pb-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="max-w-3xl">
            <span class="inline-block px-4 py-1.5 bg-[#C8102E]/5 text-[#C8102E] text-[10px] font-bold uppercase tracking-[0.3em] rounded-full mb-6">
                Hospitality Redefined
            </span>
            <h1 class="font-luxury text-5xl md:text-7xl lg:text-8xl text-[#0F0F0F] leading-[1.1] mb-8">
                Let's Start a <br><span class="text-[#D4AF37] italic">Conversation.</span>
            </h1>
        </div>
    </div>
</section>

{{-- 2. Main Content Grid --}}
<section class="pb-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16">
            
            {{-- LEFT: The Information Panel (5 Columns) --}}
            <div class="lg:col-span-5 space-y-8 order-2 lg:order-1">
                
                {{-- Address & Quick Call --}}
                <div class="contact-card p-10 bg-[#FDFCFB] border border-gray-100 rounded-[2rem]">
                    <h3 class="text-[10px] uppercase tracking-[0.4em] font-black text-gray-400 mb-6">Our Sanctuary</h3>
                    <p class="font-luxury text-2xl text-[#0F0F0F] mb-2">4th Parklands Avenue</p>
                    <p class="text-gray-500 font-light mb-8">Nairobi, Kenya — Opposite Diamond Plaza</p>
                    
                    <div class="space-y-4">
                        <a href="tel:{{ $settings->phone }}" class="flex items-center gap-4 text-[#0F0F0F] hover:text-[#C8102E] transition-colors group">
                            <span class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center border border-gray-100 group-hover:bg-[#C8102E] group-hover:text-white transition-all icon-box">
                                <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            </span>
                            <span class="font-bold tracking-tight">{{ $settings->phone }}</span>
                        </a>
                        <a href="mailto:{{ $settings->email }}" class="flex items-center gap-4 text-[#0F0F0F] hover:text-[#C8102E] transition-colors group">
                            <span class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center border border-gray-100 group-hover:bg-[#C8102E] group-hover:text-white transition-all icon-box">
                                <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            </span>
                            <span class="font-bold tracking-tight">{{ $settings->email }}</span>
                        </a>
                    </div>
                </div>

                {{-- Social & Digital Concierge --}}
                <div class="contact-card p-10 bg-[#0F0F0F] rounded-[2rem] shadow-2xl relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-[#D4AF37] opacity-10 rounded-full blur-3xl"></div>
                    <h3 class="text-[10px] uppercase tracking-[0.4em] font-black text-[#D4AF37] mb-8 text-center">Digital Concierge</h3>
                    
                    <div class="flex flex-wrap justify-center gap-6">
                        <a href="https://wa.me/254700000000" class="social-btn whatsapp-bg" title="WhatsApp">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.937 3.659 1.432 5.631 1.433h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        </a>
                        <a href="#" class="social-btn instagram-bg" title="Instagram">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.17.054 1.805.249 2.227.412.56.216.96.472 1.381.893.42.42.677.82.893 1.38.163.423.358 1.058.412 2.228.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.054 1.17-.249 1.805-.412 2.227-.216.56-.472.96-.893 1.381-.42.42-.82.677-1.38.893-.423.163-1.058.358-2.228.412-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.054-1.805-.249-2.227-.412-.56-.216-.96-.472-1.381-.893-.42-.42-.677-.82-.893-1.38-.163-.423-.358-1.058-.412-2.228-.058-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.054-1.17.249-1.805.412-2.227.216-.56.472-.96.893-1.381.42-.42.82-.677 1.38-.893.423-.163 1.058-.358 2.228-.412 1.266-.058 1.646-.07 4.85-.07ZM12 0C8.741 0 8.333.014 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.058-1.28.072-1.689.072-4.948 0-3.259-.014-3.668-.072-4.948-.06-1.277-.262-2.148-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.335.935 20.665.333 19.876.63c-.765.296-1.636.499-2.913.558C15.668.014 15.259 0 12 0Zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324ZM12 16a4.162 4.162 0 1 1 0-8.324A4.162 4.162 0 0 1 12 16Zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881Z"/></svg>
                        </a>
                        <a href="#" class="social-btn facebook-bg" title="Facebook">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="social-btn tiktok-bg" title="TikTok">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.036 2.612-.01 3.916-.01.08 1.537.63 3.034 1.626 4.228.444.545 1.02.99 1.683 1.32v3.946c-.402-.053-.788-.16-1.156-.314a6.723 6.723 0 0 1-1.87-1.123c-.443-.366-.83-.794-1.14-1.27-.398-.58-.674-1.23-.81-1.91h-.04v10.87c.034 2.392-1.103 4.634-3.035 5.932a8.16 8.16 0 0 1-7.661.43 8.16 8.16 0 0 1-4.693-6.813c-.236-2.43.944-4.87 3.037-6.134a8.16 8.16 0 0 1 7.66-.447c.663.285 1.257.707 1.752 1.235V.02z"/></svg>
                        </a>
                    </div>

                    <div class="mt-10 pt-8 border-t border-white/10 text-center">
                        <p class="text-white/50 text-[10px] uppercase tracking-widest mb-6 italic">Stay Updated on exclusive offers</p>
                        <form class="flex gap-2">
                            <input type="email" placeholder="Your Email" class="flex-grow bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]">
                            <button type="button" class="bg-[#D4AF37] text-white px-6 py-3 rounded-xl text-[10px] font-bold uppercase hover:bg-white hover:text-[#0F0F0F] transition-all">Join</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- RIGHT: The Live Experience (7 Columns) --}}
            <div class="lg:col-span-7 space-y-6 order-1 lg:order-2">
                {{-- Map Container --}}
                <div class="w-full h-[400px] lg:h-[650px] rounded-[2.5rem] overflow-hidden shadow-2xl border-8 border-[#FDFCFB] relative">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.84715569421!2d36.81905397500366!3d-1.2642142987236523!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f172152c938c5%3A0x6a0c0e70a300df6d!2s4th%20Parklands%20Ave%2C%20Nairobi!5e0!3m2!1sen!2ske!4v1710000000000!5m2!1sen!2ske" 
                        class="w-full h-full border-0 grayscale hover:grayscale-0 transition-all duration-[2s]" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                    
                    {{-- Floating Direction Button --}}
                    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 w-[90%] md:w-auto">
                        <a href="https://www.google.com/maps/dir//4th+Parklands+Ave,+Nairobi" target="_blank" class="flex items-center justify-center gap-3 bg-white text-[#0F0F0F] px-8 py-5 rounded-2xl shadow-2xl font-bold uppercase tracking-widest text-[11px] hover:bg-[#C8102E] hover:text-white transition-all duration-500">
                            <span class="icon-box">
                                <svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                            </span>
                            Get Live GPS Directions
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- 3. Experience Icons (100% Mobile Responsive) --}}
<section class="py-20 bg-[#FDFCFB]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-y-12 gap-x-6">
            <div class="text-center group">
                <div class="w-16 h-16 mx-auto mb-6 bg-white rounded-2xl shadow-sm flex items-center justify-center border border-gray-100 group-hover:border-[#D4AF37] transition-all icon-box text-[#D4AF37]">
                    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="12" cy="12" r="3"></circle><path d="M12 7v1M12 16v1M7 12H6M17 12h-1"></path></svg>
                </div>
                <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-[#0F0F0F]">Secure Parking</h4>
            </div>
            <div class="text-center group">
                <div class="w-16 h-16 mx-auto mb-6 bg-white rounded-2xl shadow-sm flex items-center justify-center border border-gray-100 group-hover:border-[#D4AF37] transition-all icon-box text-[#D4AF37]">
                    <svg viewBox="0 0 24 24"><path d="M5 12.55a11 11 0 0 1 14.08 0"></path><path d="M1.42 9a16 16 0 0 1 21.16 0"></path><path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path><line x1="12" y1="20" x2="12.01" y2="20"></line></svg>
                </div>
                <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-[#0F0F0F]">High-Speed Fiber</h4>
            </div>
            <div class="text-center group">
                <div class="w-16 h-16 mx-auto mb-6 bg-white rounded-2xl shadow-sm flex items-center justify-center border border-gray-100 group-hover:border-[#D4AF37] transition-all icon-box text-[#D4AF37]">
                    <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                </div>
                <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-[#0F0F0F]">24/7 Security</h4>
            </div>
            <div class="text-center group">
                <div class="w-16 h-16 mx-auto mb-6 bg-white rounded-2xl shadow-sm flex items-center justify-center border border-gray-100 group-hover:border-[#D4AF37] transition-all icon-box text-[#D4AF37]">
                    <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                </div>
                <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-[#0F0F0F]">Airport Pickup</h4>
            </div>
        </div>
    </div>
</section>

@endsection