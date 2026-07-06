<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;


Route::get('/', function () {
    return view('layouts.layout');
});

Route::get('/login', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.store')->middleware('guest');
Route::get('/register', [AuthController::class, 'register'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'store'])->name('register.store')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');

Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::get('/send-mail', function () {
    Mail::to('vinothcse7399@gmail.com')->send(new WelcomeMail());

    return 'Mail Sent Successfully';
});
//Brands
// Route::prefix('brands')->middleware(['auth', 'isAdmin'])->group(function () {
Route::prefix('brands')->group(function () {
    Route::get('/', [BrandController::class, 'index']);
    Route::view('create', 'brands.add');
    Route::post('add', [BrandController::class, 'create']);
    Route::delete('delete/{id}', [BrandController::class, 'destroy']);
    Route::get('edit/{id}', [BrandController::class, 'edit']);
    Route::post('update/{id}', [BrandController::class, 'update']);
});
