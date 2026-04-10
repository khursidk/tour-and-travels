<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FrontendController;

Route::get('/', [FrontendController::class, 'index']);
Route::get('/about', [FrontendController::class, 'about']);
Route::get('/services', [FrontendController::class, 'services']);
Route::get('/services/{slug}', [FrontendController::class, 'serviceDetails'])->name('frontend.service.details');
Route::get('/gallery', [FrontendController::class, 'gallery']);
Route::get('/blog', [FrontendController::class, 'blog'])->name('frontend.blog');
Route::get('/car-rental', [FrontendController::class, 'carRental'])->name('frontend.car-rental');
Route::get('/car-rental/{slug}', [FrontendController::class, 'carRentalDetails'])->name('frontend.car-rental.details');
Route::post('/car-rental/book', [FrontendController::class, 'submitCarBooking'])->name('car-rental.book.submit');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/contact', [FrontendController::class, 'submitContact'])->name('contact.submit');
Route::post('/chatbot/submit', [FrontendController::class, 'submitChatbotLead']);
Route::get('/booking/{slug?}', [FrontendController::class, 'booking'])->name('frontend.booking');
Route::post('/booking/submit', [FrontendController::class, 'submitBooking'])->name('booking.submit');
Route::get('/blog/{slug}', [FrontendController::class, 'blogDetails'])->name('frontend.blog.details');
Route::post('/inquiry/submit', [FrontendController::class, 'submitInquiry'])->name('inquiry.submit');

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdministratorController;

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');
        Route::put('/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');

        // Administrator Management
        Route::get('/administrators', [AdministratorController::class, 'index'])->name('admin.administrators.index');
        Route::get('/administrators/create', [AdministratorController::class, 'create'])->name('admin.administrators.create');
        Route::post('/administrators', [AdministratorController::class, 'store'])->name('admin.administrators.store');
        Route::get('/administrators/{id}/edit', [AdministratorController::class, 'edit'])->name('admin.administrators.edit');
        Route::put('/administrators/{id}', [AdministratorController::class, 'update'])->name('admin.administrators.update');
        Route::put('/administrators/{id}/toggle-status', [AdministratorController::class, 'toggleStatus'])->name('admin.administrators.toggle_status');
        Route::get('/administrators/{id}/reset-password', [AdministratorController::class, 'resetPassword'])->name('admin.administrators.reset_password');
        Route::put('/administrators/{id}/update-password', [AdministratorController::class, 'updatePassword'])->name('admin.administrators.update_password');

        // Blog Management
        Route::resource('blogs', App\Http\Controllers\BlogController::class, ['as' => 'admin']);

        // Gallery Management
        Route::resource('galleries', App\Http\Controllers\GalleryController::class, ['as' => 'admin'])->only(['index', 'store', 'destroy']);

        // Contact Messages
        Route::resource('contact-messages', App\Http\Controllers\ContactMessageController::class, ['as' => 'admin'])->only(['index', 'destroy']);
        Route::put('contact-messages/{id}/status', [App\Http\Controllers\ContactMessageController::class, 'updateStatus'])->name('admin.contact-messages.update_status');

        // Chatbot Leads
        Route::resource('chatbot-leads', App\Http\Controllers\ChatbotLeadController::class, ['as' => 'admin'])->only(['index', 'destroy']);
        Route::put('chatbot-leads/{id}/status', [App\Http\Controllers\ChatbotLeadController::class, 'updateStatus'])->name('admin.chatbot-leads.update_status');

        // Dynamic Services
        Route::resource('services', App\Http\Controllers\ServiceController::class, ['as' => 'admin']);

        // Service Bookings
        Route::resource('bookings', App\Http\Controllers\BookingController::class, ['as' => 'admin'])->only(['index', 'show', 'destroy']);
        Route::put('bookings/{id}/status', [App\Http\Controllers\BookingController::class, 'updateStatus'])->name('admin.bookings.update_status');

        // Car Rental Management
        Route::resource('cars', App\Http\Controllers\CarController::class, ['as' => 'admin']);

        // Car Rental Bookings
        Route::resource('car-bookings', App\Http\Controllers\CarBookingController::class, ['as' => 'admin'])->only(['index', 'show', 'destroy']);
        Route::put('car-bookings/{car_booking}/status', [App\Http\Controllers\CarBookingController::class, 'updateStatus'])->name('admin.car-bookings.update_status');

        // Service Inquiries
        Route::resource('inquiries', App\Http\Controllers\InquiryController::class, ['as' => 'admin'])->only(['index', 'destroy']);
        Route::put('inquiries/{id}/status', [App\Http\Controllers\InquiryController::class, 'updateStatus'])->name('admin.inquiries.update_status');
    });
});
