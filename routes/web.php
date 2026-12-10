<?php

use App\Http\Controllers\CenterRegistrationController;
use Illuminate\Support\Facades\Route;

// الصفحات العامة
Route::view('/', 'public-pages.pages.home')->name('home');
Route::view('/features', 'public-pages.pages.features')->name('features');
Route::view('/pricing', 'public-pages.pages.pricing')->name('pricing');
Route::view('/about', 'public-pages.pages.about')->name('about');
Route::view('/contact', 'public-pages.pages.contact')->name('contact');

// الدخول والتسجيل (للزوار بس)
Route::middleware('guest')->prefix('auth')->group(function () {
    Route::view('/login', 'public-pages.pages.login')->name('login');
    Route::view('/signup', 'public-pages.pages.register')->name('signup');
    Route::view('/signup/student', 'public-pages.pages.register-student')->name('signup.student');
    Route::view('/signup/parent', 'public-pages.pages.register-parent')->name('signup.parent');
    Route::view('/signup/center', 'public-pages.pages.register-center')->name('signup.center');
    Route::post('/signup/center', [CenterRegistrationController::class, 'store'])
        ->name('signup.center.store');
});