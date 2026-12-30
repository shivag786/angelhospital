<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Public website
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about-us', 'aboutHospital')->name('about-hospital');
    Route::get('/about-dr-vinod-mudgal', 'about')->name('about');
    Route::get('/specialities', 'specialities')->name('specialities');
    Route::get('/specialities/{speciality}', 'speciality')->name('speciality');
    Route::get('/book-appointment', 'appointment')->name('appointment');
    Route::get('/testimonials', 'testimonials')->name('testimonials');
    Route::get('/patient-guide', 'patientGuide')->name('patient-guide');
    Route::get('/contact', 'contact')->name('contact');
});

Route::get('/health-blog', [ArticleController::class, 'index'])->name('blog');
Route::get('/health-blog/{article}', [ArticleController::class, 'show'])->name('blog.show');

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/book-appointment', [AppointmentController::class, 'store'])->name('appointment.store');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
    Route::post('/testimonials', [ContactController::class, 'storeTestimonial'])->name('testimonials.store');
});

// Admin panel
Route::prefix('admin')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');

    Route::middleware('auth')->name('admin.')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::get('/appointments', [Admin\AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('/appointments/export', [Admin\AppointmentController::class, 'export'])->name('appointments.export');
        Route::patch('/appointments/{appointment}', [Admin\AppointmentController::class, 'update'])->name('appointments.update');
        Route::delete('/appointments/{appointment}', [Admin\AppointmentController::class, 'destroy'])->name('appointments.destroy');

        Route::get('/messages', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::patch('/messages/{message}', [Admin\MessageController::class, 'toggle'])->name('messages.toggle');
        Route::delete('/messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

        Route::resource('banners', Admin\BannerController::class)->except('show');
        Route::resource('articles', Admin\ArticleController::class)->except('show');
        Route::resource('specialities', Admin\SpecialityController::class)->except('show');

        Route::get('/faqs', [Admin\FaqController::class, 'index'])->name('faqs.index');
        Route::post('/faqs', [Admin\FaqController::class, 'store'])->name('faqs.store');
        Route::put('/faqs/{faq}', [Admin\FaqController::class, 'update'])->name('faqs.update');
        Route::delete('/faqs/{faq}', [Admin\FaqController::class, 'destroy'])->name('faqs.destroy');

        Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');

        Route::get('/testimonials', [Admin\TestimonialController::class, 'index'])->name('testimonials.index');
        Route::post('/testimonials', [Admin\TestimonialController::class, 'store'])->name('testimonials.store');
        Route::patch('/testimonials/{testimonial}', [Admin\TestimonialController::class, 'toggle'])->name('testimonials.toggle');
        Route::delete('/testimonials/{testimonial}', [Admin\TestimonialController::class, 'destroy'])->name('testimonials.destroy');
    });
});
