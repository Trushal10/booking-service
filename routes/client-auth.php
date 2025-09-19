<?php

use App\Http\Controllers\client\ForgotPasswordController;
use App\Http\Controllers\client\LoginUserController;
use App\Http\Controllers\client\OtpController;
use App\Http\Controllers\client\RegisterUserController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [RegisterUserController::class, 'save'])->name('client.register.user');
Route::get('verification', [RegisterUserController::class, 'verify'])->name('client.verification');
Route::post('verify-otp', [RegisterUserController::class, 'verifyOtp'])->name('client.verify-otp');
Route::get('/login', [LoginUserController::class, 'index'])->name('client.login');
Route::post('login', [LoginUserController::class, 'loginUser'])->name('client.login.user');
Route::get('forgot-password', [ForgotPasswordController::class, 'index'])->name('client.forgot-password');
Route::post('forgot-password', [ForgotPasswordController::class, 'forgotPassword'])->name('client.forgot-password');
Route::get('reset-password', [ForgotPasswordController::class, 'resetPasswordForm'])->name('client.reset-password-form');
Route::put('reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('client.reset-pasword');
Route::post('send-otp', [OtpController::class, 'index'])->name('client.send-otp');

Route::middleware('client_auth')->group(function () {
    Route::delete('logout', [LoginUserController::class, 'logout'])->name('client.logout.user');
});
