<div style="font-family: 'Georgia', serif; color: #0f0f0f; max-width: 600px; margin: auto; border: 1px solid #d4af37; padding: 40px;">
    <h2 style="color: #c8102e; text-transform: uppercase; text-align: center;">Decale Jewel Stone</h2>
    <p style="font-size: 18px; text-align: center;">Reservation Confirmation</p>
    <hr style="border: 0; border-top: 1px solid #d4af37;">
    
    <p>Dear Guest,</p>
    <p>We are delighted to confirm your stay with us. Your room has been secured, and no upfront payment was required.</p>
    
    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px;">
        <p><strong>Room:</strong> {{ $booking->room->name }}</p>
        <p><strong>Check-In:</strong> {{ $booking->check_in }} (After 2:00 PM)</p>
        <p><strong>Check-Out:</strong> {{ $booking->check_out }} (Before 11:00 AM)</p>
        <p><strong>Total Estimate:</strong> KES {{ number_format($booking->total_price) }}</p>
    </div>

    <p style="margin-top: 20px;"><strong>Payment Policy:</strong> Payment will be settled upon arrival at the hotel front desk.</p>
    
    <p>If you need to make changes, please contact us at <strong>+254...</strong> or reply to this email.</p>
    
    <p>Warm regards,<br>The Decale Management</p>
</div>