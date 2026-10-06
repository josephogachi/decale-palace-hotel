@extends('layouts.app')

@section('content')
{{-- ABSTRACT BACKGROUND WRAPPER --}}
<div class="min-h-screen relative flex items-center justify-center py-12 px-4 overflow-hidden bg-white">
    {{-- Decorative Abstract Elements --}}
    <div class="absolute top-0 left-0 w-full h-full opacity-[0.03] pointer-events-none">
        <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="grid" width="100" height="100" patternUnits="userSpaceOnUse">
                    <path d="M 100 0 L 0 0 0 100" fill="none" stroke="black" stroke-width="1"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid)" />
        </svg>
    </div>
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#D4AF37] opacity-10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-black opacity-5 rounded-full blur-3xl"></div>

    <div class="max-w-6xl w-full bg-white/80 backdrop-blur-lg rounded-[2.5rem] shadow-[0_35px_60px_-15px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col md:flex-row border border-white/50 relative z-10">
        
        {{-- LEFT SIDE: Cinematic Image Section --}}
        <div class="w-full md:w-1/2 relative min-h-[500px] bg-black group">
            <img src="{{ asset('images/about/room-image.jpg') }}" 
                 alt="Luxury Room" 
                 class="absolute inset-0 w-full h-full object-cover opacity-70 group-hover:scale-110 transition-transform duration-[2000ms]">
            
            {{-- Floating Badge --}}
            <div class="absolute top-8 left-8 z-20">
                <div class="bg-black/40 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full">
                    <p class="text-[10px] text-white font-bold uppercase tracking-[0.2em]">Premium Stay</p>
                </div>
            </div>

            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent p-12 flex flex-col justify-end">
                <div class="overflow-hidden">
                    <h3 class="text-[#D4AF37] font-bold uppercase tracking-[0.4em] text-xs mb-2 animate-slide-up">Decale Jewel Stone</h3>
                </div>
                <h2 class="text-white text-5xl font-black uppercase leading-[0.9] tracking-tighter">
                    Luxury<br><span class="text-transparent" style="-webkit-text-stroke: 1px white;">Redefined</span>
                </h2>
            </div>
        </div>

        {{-- RIGHT SIDE: Professional Reservation Form --}}
        <div class="w-full md:w-1/2 p-10 md:p-16 flex flex-col justify-center relative bg-gradient-to-br from-white to-gray-50">
            
            <div class="mb-10 text-center md:text-left">
                <span class="text-[#D4AF37] text-xs font-bold uppercase tracking-[0.3em] block mb-2">Reservation Portal</span>
                <h4 class="text-3xl font-black text-gray-900 uppercase tracking-tighter leading-none">Book Your Suite</h4>
                <div class="w-16 h-1 bg-black mt-4 mx-auto md:ml-0"></div>
            </div>

            <form action="{{ route('bookings.check') }}" method="POST" class="space-y-6">
                @csrf
                
                {{-- Input Group --}}
                <div class="relative group">
                    <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest absolute -top-2 left-4 bg-white px-2 z-10 group-focus-within:text-[#D4AF37] transition-colors">Email Address</label>
                    <input type="email" name="email" required value="{{ old('email') }}" 
                        class="w-full border-2 border-gray-100 p-4 rounded-2xl focus:border-[#D4AF37] outline-none text-black font-semibold transition-all bg-transparent">
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="relative">
                        <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest absolute -top-2 left-4 bg-white px-2 z-10">Check In</label>
                        <input type="date" name="check_in" required min="{{ date('Y-m-d') }}" 
                            class="w-full border-2 border-gray-100 p-4 rounded-2xl text-sm font-semibold outline-none focus:border-[#D4AF37] bg-transparent">
                    </div>
                    <div class="relative">
                        <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest absolute -top-2 left-4 bg-white px-2 z-10">Check Out</label>
                        <input type="date" name="check_out" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                            class="w-full border-2 border-gray-100 p-4 rounded-2xl text-sm font-semibold outline-none focus:border-[#D4AF37] bg-transparent">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="relative">
                        <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest absolute -top-2 left-4 bg-white px-2 z-10">Suite Type</label>
                        <select name="room_type" required class="w-full border-2 border-gray-100 p-4 rounded-2xl text-sm font-semibold appearance-none outline-none focus:border-[#D4AF37] bg-transparent">
                            @foreach($roomsList as $room)
                                <option value="{{ $room->id }}" {{ isset($selectedRoomId) && $selectedRoomId == $room->id ? 'selected' : '' }}>{{ $room->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="relative">
                        <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest absolute -top-2 left-4 bg-white px-2 z-10">Guests</label>
                        <input type="number" name="guests" value="1" min="1" 
                            class="w-full border-2 border-gray-100 p-4 rounded-2xl font-semibold outline-none focus:border-[#D4AF37] bg-transparent">
                    </div>
                </div>

                <button type="submit" class="w-full relative overflow-hidden group bg-black text-[#D4AF37] font-black py-5 rounded-2xl uppercase tracking-[0.4em] text-[11px] shadow-2xl transition-all">
                    <span class="relative z-10">Check Availability</span>
                    <div class="absolute inset-0 w-0 bg-[#D4AF37] transition-all duration-300 ease-out group-hover:w-full"></div>
                    <span class="absolute inset-0 flex items-center justify-center text-black font-black opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">Check Availability</span>
                </button>
            </form>
        </div>
    </div>
</div>

{{-- MODAL SYSTEM --}}
@if(session('success') || session('available'))
    <div id="modal-container" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/80 backdrop-blur-xl px-4 p-6">
        <div class="w-full max-w-lg bg-white rounded-[3rem] overflow-hidden shadow-[0_0_100px_rgba(212,175,55,0.2)] relative animate-modal-in">
            
            {{-- Close --}}
            <button onclick="document.getElementById('modal-container').remove()" class="absolute top-6 right-8 text-gray-400 hover:text-black text-3xl font-light transition-colors">&times;</button>

            @if(session('success'))
                <div class="p-12 text-center">
                    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h2 class="text-3xl font-black text-gray-900 uppercase tracking-tighter mb-4">Request Sent</h2>
                    <p class="text-gray-500 font-medium mb-8">{{ session('success') }}</p>
                    
                    <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 text-left mb-8">
                        <div class="flex gap-4">
                            <div class="text-[#D4AF37] mt-1">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"></path></svg>
                            </div>
                            <p class="text-xs text-gray-600 leading-relaxed italic">
                                <strong>Professional Notice:</strong> Assigned room numbers may be adjusted based on operational availability within your chosen category.
                            </p>
                        </div>
                    </div>

                    <button onclick="window.location.href='/'" class="w-full bg-black text-[#D4AF37] font-black py-5 rounded-2xl uppercase tracking-[0.2em] text-[10px]">
                        Finish Process
                    </button>
                </div>

            @elseif(session('available'))
                <div class="bg-[#D4AF37] p-10 text-center">
                    <h2 class="text-2xl font-black text-black uppercase tracking-widest">Suite Unlocked</h2>
                    <p class="text-black/50 text-[10px] font-bold uppercase tracking-[0.2em] mt-1">Secure your reservation</p>
                </div>
                <div class="p-10">
                    <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="check_in" value="{{ session('inputs.check_in') }}">
                        <input type="hidden" name="check_out" value="{{ session('inputs.check_out') }}">
                        <input type="hidden" name="room_type" value="{{ session('inputs.room_type') }}">
                        <input type="hidden" name="guests" value="{{ session('inputs.guests') }}">
                        <input type="hidden" name="guest_email" value="{{ session('inputs.email') }}">

                        <div class="space-y-4">
                            <input type="text" name="guest_name" placeholder="Full Name" required class="w-full border-2 border-gray-100 p-4 rounded-2xl focus:border-[#D4AF37] outline-none">
                            <input type="text" name="guest_phone" placeholder="Phone (+254...)" required class="w-full border-2 border-gray-100 p-4 rounded-2xl focus:border-[#D4AF37] outline-none">
                        </div>

                        <button type="submit" class="w-full bg-black text-[#D4AF37] font-black py-5 rounded-2xl mt-6 uppercase tracking-[0.3em] text-[10px] hover:shadow-xl transition-all">
                            Finalize Booking
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endif

<style>
    @keyframes modal-in {
        from { transform: translateY(20px) scale(0.95); opacity: 0; }
        to { transform: translateY(0) scale(1); opacity: 1; }
    }
    .animate-modal-in { animation: modal-in 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
    
    @keyframes slide-up {
        from { transform: translateY(100%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .animate-slide-up { animation: slide-up 1s ease-out; }
</style>
@endsection