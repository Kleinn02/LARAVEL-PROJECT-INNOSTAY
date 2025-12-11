<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\RoomViewController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UserBookingController;

// Public Routes
Route::view('/', 'landingpage')->name('landingpage');
Route::view('/landingpage', 'landingpage');

// Room Listing (Public)
Route::get('/rooms', [RoomViewController::class, 'index'])->name('rooms.index');

// Ratings: Anyone can view, only authenticated users can submit
Route::get('/ratings', [RatingController::class, 'index'])->name('ratings.index');
Route::post('/ratings', [RatingController::class, 'store'])->middleware('auth')->name('ratings.store');

// Authenticated Routes (middleware)
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // Booking Routes
    Route::get('/rooms/book/{id}', [BookingController::class, 'showForm'])->name('booking.form');
    Route::post('/book-room/{id}', [BookingController::class, 'submit'])->name('booking.submit');

    // Payment Route (POST)
    Route::post('/payment', [PaymentController::class, 'handle'])->name('payment.handle');

    // Booking History
    Route::get('/my-bookings', [UserBookingController::class, 'index'])->name('user.bookings');

    // User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Auth routes (login, register, password reset, etc.)
require __DIR__.'/auth.php';



// ✅ Payment (if handled via BookingController now)
//Route::post('/payment', [BookingController::class, 'payment'])->name('payment');

// ❌ If you're not using PaymentController anymore, comment these
// Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
// Route::post('/payment', [PaymentController::class, 'handle'])->name('payment');

// ❌ Remove or comment out this booking route if not used anymore
// Route::get('/rooms/book/{id}', [RoomViewController::class, 'book'])->name('book.room');
// Route::post('/rooms/book/{id}', [RoomViewController::class, 'submitBooking'])->middleware(['auth'])->name('booking.submit');