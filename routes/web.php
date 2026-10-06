<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PageController;
use App\Models\Booking;
use App\Http\Controllers\ContactController;

Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');
/*
|--------------------------------------------------------------------------
| Web Routes - Decale Jewel Stone
|--------------------------------------------------------------------------
*/

// THE ONLY HOME ROUTE
Route::get('/', [PageController::class, 'index'])->name('home');

// ABOUT PAGE ROUTE (Routed through the controller to fetch $settings)
Route::get('/about', [PageController::class, 'about'])->name('about');
// SUITES PAGE ROUTE
Route::get('/suites', [PageController::class, 'suites'])->name('suites');
// DINING & GASTRONOMY
Route::get('/dining', [PageController::class, 'dining'])->name('dining');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

/**
 * --- Booking Process ---
 */
Route::post('/bookings/check', [BookingController::class, 'checkAvailability'])->name('bookings.check');
Route::post('/bookings/store', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/booking', [PageController::class, 'booking'])->name('booking');

/**
 * --- Email Confirmation (Signed) ---
 */
Route::get('/confirm-stay/{booking}', function ($bookingId) {
    $booking = Booking::find($bookingId);
    if ($booking) {
        if ($booking->status !== 'confirmed') {
            $booking->update(['status' => 'confirmed']);
        }
        return redirect()->route('home')->with('message', 'Confirmed! Your stay at Decale Jewel Stone is secured.');
    }
    return redirect()->route('home')->with('error', 'Booking link invalid or expired.');
})->name('booking.confirm')->middleware('signed');

/**
 * --- Safety Redirects ---
 */
Route::prefix('bookings')->group(function () {
    Route::get('/', fn() => redirect()->route('home'));
    Route::get('/check', fn() => redirect()->route('home')->with('error', 'Please select dates first.'));
    Route::get('/store', fn() => redirect()->route('home'));
    Route::post('/booking', [PageController::class, 'processBooking'])->name('booking.submit');
});