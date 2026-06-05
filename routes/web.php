<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ContactInquiryController;
use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\StaffController;

// Guest Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');
Route::get('/rooms/search', [RoomController::class, 'search'])->name('rooms.search');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery.index');
Route::get('/amenities', [HomeController::class, 'amenities'])->name('amenities.index');
Route::get('/facilities', [HomeController::class, 'facilities'])->name('facilities.index');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact.index');
Route::post('/contact', [HomeController::class, 'storeContact'])->name('contact.store');

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    // Bookings
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

    // Payments
    Route::get('/payments/{booking}/create', [PaymentController::class, 'create'])->name('payment.create');
    Route::post('/payments/{booking}/stripe/process', [PaymentController::class, 'processStripe'])->name('payment.stripe.process');
    Route::post('/payments/{booking}/stripe/confirm', [PaymentController::class, 'confirmStripe'])->name('payment.stripe.confirm');
    Route::post('/payments/{booking}/razorpay/process', [PaymentController::class, 'processRazorpay'])->name('payment.razorpay.process');
    Route::post('/payments/{booking}/razorpay/confirm', [PaymentController::class, 'confirmRazorpay'])->name('payment.razorpay.confirm');
    Route::get('/bookings/{booking}/invoice', [PaymentController::class, 'downloadInvoice'])->name('invoice.download');

    // Profile
    Route::get('/profile', function () {
        return view('user.profile.show');
    })->name('profile.show');
    Route::put('/profile', function () {
        // Profile update logic
    })->name('profile.update');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rooms
    Route::resource('rooms', AdminRoomController::class);

    // Bookings
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::post('/bookings/{booking}/check-in', [AdminBookingController::class, 'checkIn'])->name('bookings.check-in');
    Route::post('/bookings/{booking}/check-out', [AdminBookingController::class, 'checkOut'])->name('bookings.check-out');
    Route::get('/bookings/search', [AdminBookingController::class, 'search'])->name('bookings.search');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}/active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.update-role');

    // Payments
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/reports/revenue', [AdminPaymentController::class, 'reports'])->name('reports.revenue');
    Route::get('/reports/bookings', [AdminPaymentController::class, 'bookingReports'])->name('reports.bookings');
    Route::get('/reports/occupancy', [AdminPaymentController::class, 'occupancyReports'])->name('reports.occupancy');

    // Reviews
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
    Route::delete('/reviews/{review}', [ReviewController::class, 'reject'])->name('reviews.reject');

    // Galleries
    Route::resource('galleries', GalleryController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::patch('/galleries/{gallery}/active', [GalleryController::class, 'toggleActive'])->name('galleries.toggle-active');

    // Contact Inquiries
    Route::get('/contacts', [ContactInquiryController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{inquiry}', [ContactInquiryController::class, 'show'])->name('contacts.show');
    Route::patch('/contacts/{inquiry}/read', [ContactInquiryController::class, 'markAsRead'])->name('contacts.mark-read');
    Route::post('/contacts/{inquiry}/respond', [ContactInquiryController::class, 'respond'])->name('contacts.respond');

    // Amenities
    Route::resource('amenities', AmenityController::class);
    Route::patch('/amenities/{amenity}/active', [AmenityController::class, 'toggleActive'])->name('amenities.toggle-active');

    // Staff
    Route::resource('staff', StaffController::class);
});

// Auth Routes
require __DIR__.'/auth.php';
