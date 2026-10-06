<?php

namespace App\Observers;

use App\Models\Booking;
use App\Mail\GuestConfirmationMail;
use Illuminate\Support\Facades\Mail;

class BookingObserver
{
    public function created(Booking $booking): void
    {
        // Only send if the status starts as 'pending'
        if ($booking->status === 'pending') {
            Mail::to($booking->guest_email)->send(new GuestConfirmationMail($booking));
        }
    }
}