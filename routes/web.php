<?php

use App\Http\Controllers\Admin\BookingHistoryController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TechnicianController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\client\AboutController;
use App\Http\Controllers\client\BookingController;
use App\Http\Controllers\client\CartController;
use App\Http\Controllers\client\CheckoutController;
use App\Http\Controllers\client\ContactController as ClientContactCotroller;
use App\Http\Controllers\client\HomeController as ClientHomeController;
use App\Http\Controllers\client\ProfileController as ClientProfileController;
use App\Http\Controllers\client\ServiceController as ClientServiceController;
use App\Http\Controllers\client\UserAddressController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [ClientHomeController::class, 'index'])->name('client.home');
Route::get('about', [AboutController::class, 'index'])->name('client.about');
Route::get('contact', [ClientContactCotroller::class, 'index'])->name('client.contact');
Route::post('contact', [ClientContactCotroller::class, 'save'])->name('client.contact.save');
Route::get('services', [ClientServiceController::class, 'index'])->name('client.services');
Route::get('service/{slug}', [ClientServiceController::class, 'detail'])->name('client.service.detail');
Route::get('checkout', [CheckoutController::class, 'index'])->name('client.checkout');
Route::post('add-to-cart', [CartController::class, 'addToCart'])->name('client.addToCart');
Route::post('remove-cart-item', [CartController::class, 'removeCartItem'])->name('client.removeCartItem');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::get('user-address-save/{modal?}', [UserAddressController::class, 'create'])->name('client.userAddress.create');
Route::post('user-address-save', [UserAddressController::class, 'save'])->name('client.userAddress.save');
Route::get('{address}/user-address-edit/{modal?}', [UserAddressController::class, 'edit'])->name('client.userAddress.edit');
Route::put('{id}/user-address-update', [UserAddressController::class, 'update'])->name('client.userAddress.update');
Route::delete('{id}/user-address-delete', [UserAddressController::class, 'delete'])->name('client.userAddress.delete');
Route::post('/booking', [BookingController::class, 'save'])->name('client.order.save');

Route::middleware('client_auth')->group(function () {
    Route::get('profile', [ClientProfileController::class, 'index'])->name('client.profile');
    Route::put('profile', [ClientProfileController::class, 'updateProfile'])->name('client.profile.update');
    Route::put('profile-image', [ClientProfileController::class, 'updateProfileImage'])->name('client.profileImage.update');
    Route::put('update-password', [ClientProfileController::class, 'updatePassword'])->name('client.profile.password');
});

Route::prefix('cm-admin')->group(function () {
    Route::name('admin.')->middleware('auth')->group(function () {
        Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
        Route::get('profile', [ProfileController::class, 'index'])->name('profile');
        Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
        Route::get('category/create', [CategoryController::class, 'create'])->name('category.create');
        Route::post('categories/save', [CategoryController::class, 'save'])->name('category.save');
        Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('category.edit');
        Route::put('categories/{category}/update', [CategoryController::class, 'update'])->name('category.update');
        Route::delete('categories/delete/{category}', [CategoryController::class, 'delete'])->name('category.delete');

        Route::get('/service', [ServiceController::class, 'index'])->name('services');
        Route::get('service/create', [ServiceController::class, 'create'])->name('service.create');
        Route::post('service/save', [ServiceController::class, 'save'])->name('service.save');
        Route::get('service/{service}/edit', [ServiceController::class, 'edit'])->name('service.edit');
        Route::put('service/{service}/update', [ServiceController::class, 'update'])->name('service.update');
        Route::delete('service/delete/{service}', [ServiceController::class, 'delete'])->name('service.delete');

        Route::get('/city', [CityController::class, 'index'])->name('cities');
        Route::get('city/create', [CityController::class, 'create'])->name('city.create');
        Route::post('city/save', [CityController::class, 'save'])->name('city.save');
        Route::get('city/{city}/edit', [CityController::class, 'edit'])->name('city.edit');
        Route::put('city/{city}/update', [CityController::class, 'update'])->name('city.update');
        Route::delete('city/delete/{city}', [CityController::class, 'delete'])->name('city.delete');

        Route::get('technician', [TechnicianController::class, 'index'])->name('technicians');
        Route::get('technician/create', [TechnicianController::class, 'create'])->name('technician.create');
        Route::post('technician/save', [TechnicianController::class, 'save'])->name('technician.save');
        Route::get('technician/{technician}/edit', [TechnicianController::class, 'edit'])->name('technician.edit');
        Route::put('technician/{technician}/update', [TechnicianController::class, 'update'])->name('technician.update');
        Route::delete('technician/delete/{technician}', [TechnicianController::class, 'delete'])->name('technician.delete');

        Route::get('/users', [UserController::class, 'index'])->name('users');
        Route::put('/user/{id}/update', [UserController::class, 'update'])->name('user.update');

        Route::get('/bookings', [BookingHistoryController::class, 'index'])->name('bookings');
        Route::get('/booking/{id}', [BookingHistoryController::class, 'detail'])->name('booking.detail');
        Route::put('/booking/{id}/update', [BookingHistoryController::class, 'update'])->name('booking.update');
        Route::delete('booking/delete/{booking}', [BookingHistoryController::class, 'delete'])->name('booking.delete');

        Route::get('/setting', [SettingController::class, 'index'])->name('setting');
        Route::put('/setting/{setting}/update', [SettingController::class, 'update'])->name('setting.update');

        Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');
        Route::delete('/contact/delete/{contact}', [ContactController::class, 'delete'])->name('contact.delete');
    });
    require __DIR__.'/auth.php';
});
require __DIR__.'/client-auth.php';

Route::fallback(function () {
    if (request()->is('cm-admin/*')) {
        return Inertia::render('Admin/Error');
    }

    return response()->view('client.404');
});
