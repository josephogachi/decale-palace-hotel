<?php

/*
|--------------------------------------------------------------------------
| 1) routes/web.php  (add; keep your existing GET contact route)
|--------------------------------------------------------------------------
|
| use App\Http\Controllers\ContactController;
|
| Route::post('/contact', [ContactController::class, 'send'])
|     ->middleware('throttle:5,1')
|     ->name('contact.send');
|
|--------------------------------------------------------------------------
| 2) config/hotel.php  (new file)
|--------------------------------------------------------------------------
|
| <?php
| return [
|     'general_email'      => env('HOTEL_GENERAL_EMAIL'),
|     'reservations_email' => env('HOTEL_RESERVATIONS_EMAIL'),
|     'restaurant_email'   => env('HOTEL_RESTAURANT_EMAIL'),
| ];
|
|--------------------------------------------------------------------------
| 3) .env  (use your real addresses, then run: php artisan config:clear)
|--------------------------------------------------------------------------
|
| HOTEL_GENERAL_EMAIL=
| HOTEL_RESERVATIONS_EMAIL=
| HOTEL_RESTAURANT_EMAIL=
|
| Mail must also be configured (MAIL_MAILER, MAIL_HOST, etc.).
|--------------------------------------------------------------------------
| 4) app/Http/Controllers/ContactController.php  (this file)
|--------------------------------------------------------------------------
*/

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // Honeypot: bots fill this hidden field. Pretend success and drop it.
        if ($request->filled('website')) {
            return back()->with('success', 'Thank you. Your message has been sent.');
        }

        $data = $request->validate([
            'type'          => ['required', 'in:general,reservation,restaurant,airport'],
            'name'          => ['required', 'string', 'max:120'],
            'email'         => ['required', 'email', 'max:160'],
            'phone'         => ['nullable', 'string', 'max:40'],
            'message'       => ['required', 'string', 'max:3000'],
            'flight_number' => ['required_if:type,airport', 'nullable', 'string', 'max:20'],
            'arrival_at'    => ['required_if:type,airport', 'nullable', 'date'],
            'passengers'    => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        // Route each enquiry type to the right inbox
        $fallback = config('hotel.general_email') ?: config('mail.from.address');

        $to = match ($data['type']) {
            'reservation', 'airport' => config('hotel.reservations_email') ?: $fallback,
            'restaurant'             => config('hotel.restaurant_email') ?: $fallback,
            default                  => $fallback,
        };

        $labels = [
            'general'     => 'General enquiry',
            'reservation' => 'Room reservation',
            'restaurant'  => 'Restaurant',
            'airport'     => 'Airport pickup request',
        ];

        $lines = [
            'Type: ' . $labels[$data['type']],
            'Name: ' . $data['name'],
            'Email: ' . $data['email'],
            'Phone: ' . ($data['phone'] ?? '-'),
        ];

        if ($data['type'] === 'airport') {
            $lines[] = 'Flight number: ' . $data['flight_number'];
            $lines[] = 'Arrival: ' . $data['arrival_at'];
            $lines[] = 'Passengers: ' . ($data['passengers'] ?? 1);
        }

        $lines[] = '';
        $lines[] = 'Message:';
        $lines[] = $data['message'];

        try {
            Mail::raw(implode("\n", $lines), function ($mail) use ($to, $data, $labels) {
                $mail->to($to)
                    ->replyTo($data['email'], $data['name'])
                    ->subject('[Website] ' . $labels[$data['type']] . ' from ' . $data['name']);
            });
        } catch (\Throwable $e) {
            Log::error('Contact form mail failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->withErrors(['message' => 'Sorry, we could not send your message right now. Please call or email us directly.']);
        }

        return back()->with('success', 'Thank you. Your message has been sent and we will reply within one working day.');
    }
}