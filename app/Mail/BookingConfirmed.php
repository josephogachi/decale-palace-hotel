<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $type; // 'client' or 'hotel'

    public function __construct(Booking $booking, $type)
    {
        $this->booking = $booking;
        $this->type = $type;
    }

    public function build()
    {
        $subject = ($this->type === 'client') 
            ? 'Your Reservation at Decale Jewel Stone is Confirmed' 
            : 'New Booking Alert: Room #' . $this->booking->room_id;

        return $this->from('reservation@decalejewelstone.com', 'Decale Jewel Stone')
                    ->subject($subject)
                    ->view('emails.booking_confirmation');
    }
}