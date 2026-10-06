<div style="font-family: sans-serif; max-width: 600px; margin: auto; border: 1px solid #eee; padding: 20px;">
    <h2 style="color: #2d3748;">Booking at Orbita Kenya</h2>
    <p>Hello {{ $booking->guest_name }},</p>
    <p>We've received your booking request for <strong>{{ $booking->check_in->format('M d, Y') }}</strong>.</p>
    
    <div style="margin: 30px 0; text-align: center;">
        <a href="{{ $url }}" 
           style="background-color: #fbbf24; color: #000; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">
           CONFIRM MY STAY
        </a>
    </div>

    <p style="font-size: 0.9em; color: #718096;">If you didn't make this request, please ignore this email.</p>
</div>