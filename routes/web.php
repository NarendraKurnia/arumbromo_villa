<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\OTPController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VillaController;
use App\Http\Controllers\RoomController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;


use App\Http\Controllers\Adminarum\DashboardController;
use App\Http\Controllers\Adminarum\AccountController;
use App\Http\Controllers\Adminarum\AdminAuthController;
use App\Http\Controllers\Adminarum\CustomerController;
use App\Http\Controllers\Adminarum\BookingaController;
use App\Http\Controllers\Adminarum\RoomaController;
use App\Http\Controllers\Adminarum\SeasonalPriceController;
use App\Http\Controllers\Adminarum\RoomImageaController;

// ==========================================
// FRONTEND
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/kamar', [RoomController::class, 'index'])
    ->name('room.index');

Route::get('/kamar/{slug}', [RoomController::class, 'detail'])
    ->name('room.detail');

Route::get('/room/{id}', [RoomController::class, 'show'])
    ->name('rooms.show');

Route::get('/ketersediaan-kamar', [AvailabilityController::class, 'index'])
    ->name('availability.index');


// ==========================================
// BOOKING
// ==========================================

Route::get('/booking', [BookingController::class, 'index'])
    ->name('booking.index');

Route::post('/booking', [BookingController::class, 'store'])
    ->name('booking.store');

Route::get('/booking/{bookingCode}', [BookingController::class, 'detail'])
    ->name('booking.detail');


// ==========================================
// AUTHENTICATION
// ==========================================

Route::middleware('guest')->group(function () {

    // LOGIN
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.submit');

    // REGISTER
    Route::get('/register', [RegisterController::class, 'index'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.submit');

});


// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('user.session')
    ->name('logout');


// ==========================================
// PROFILE
// ==========================================

Route::middleware('user.session')->group(function () {

    Route::get('/profil', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::get('/riwayat-booking', [ProfileController::class, 'history'])
        ->name('profile.history');
        
    Route::post('/booking/{bookingCode}/payment', [PaymentController::class, 'create'])
        ->name('payment.create');

});
// ==========================================
// MIDTRANS WEBHOOK
// ==========================================

Route::post('/midtrans/notification', [PaymentController::class, 'notification'])
    ->name('midtrans.notification');

// ==========================================
// OTP VERIFICATION
// ==========================================

Route::get('/verify-otp', [OTPController::class, 'index'])
    ->name('otp.verify');

Route::post('/verify-otp', [OTPController::class, 'verify'])
    ->name('otp.verify.submit');

Route::post('/resend-otp-email', [OTPController::class, 'resendEmail'])
    ->name('otp.resend.email');

Route::post('/send-otp-whatsapp', [OTPController::class, 'sendWhatsapp'])
    ->name('otp.send.whatsapp');

// ========================================
// ROUTE LOGIN ADMINISTRATOR
// ========================================

Route::prefix('adminarum')->name('adminarum.')->group(function () {

    // LOGIN
    Route::get('/login', [AdminAuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AdminAuthController::class, 'prosesLogin'])
        ->name('login.proses');


    // =====================================
    // HALAMAN YANG MEMBUTUHKAN LOGIN
    // OWNER DAN STAFF
    // =====================================

    Route::middleware('admin.session')->group(function () {

        // Logout
        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');

        // Dashboard
        Route::get('/', function () {
            return redirect()->route('adminarum.dashboard');
        })->name('index');

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // =====================================
        // KHUSUS OWNER
        // MANAJEMEN AKUN ADMINISTRATOR
        // =====================================

        Route::middleware('admin.owner')->group(function () {

            Route::get('/account', [AccountController::class, 'index'])
                ->name('accounts.index');

            Route::get('/account/tambah', [AccountController::class, 'create'])
                ->name('accounts.create');

            Route::post('/account/simpan', [AccountController::class, 'store'])
                ->name('accounts.store');

            Route::get('/account/edit/{id}', [AccountController::class, 'edit'])
                ->name('accounts.edit');

            Route::put('/account/update/{id}', [AccountController::class, 'update'])
                ->name('accounts.update');

            Route::delete('/account/hapus/{id}', [AccountController::class, 'destroy'])
                ->name('accounts.destroy');

        });
    // PENGELOLAAN CUSTOMER
Route::get('/customers', [CustomerController::class, 'index'])
    ->name('customers.index');

Route::get('/customers/edit/{id}', [CustomerController::class, 'edit'])
    ->name('customers.edit');

Route::put('/customers/update/{id}', [CustomerController::class, 'update'])
    ->name('customers.update');

Route::delete('/customers/hapus/{id}', [CustomerController::class, 'destroy'])
    ->name('customers.destroy');
    });

    Route::get('/bookings', [BookingaController::class, 'index'])
    ->name('bookings.index');

Route::get('/bookings/detail/{id}', [BookingaController::class, 'show'])
    ->name('bookings.show');

    Route::delete('/bookings/hapus/{id}', [BookingaController::class, 'destroy'])
    ->name('bookings.destroy');

    // Data Kamar
Route::get('/rooms', [RoomaController::class, 'index'])
    ->name('rooms.index');

Route::get('/rooms/create', [RoomaController::class, 'create'])
    ->name('rooms.create');

Route::post('/rooms/store', [RoomaController::class, 'store'])
    ->name('rooms.store');

Route::get('/rooms/detail/{id}', [RoomaController::class, 'show'])
    ->name('rooms.show');

Route::get('/rooms/edit/{id}', [RoomaController::class, 'edit'])
    ->name('rooms.edit');

Route::put('/rooms/update/{id}', [RoomaController::class, 'update'])
    ->name('rooms.update');

Route::delete('/rooms/hapus/{id}', [RoomaController::class, 'destroy'])
    ->name('rooms.destroy');

// =========================
// DATA HARGA MUSIMAN
// =========================

Route::get('/seasonal-prices', [SeasonalPriceController::class, 'index'])
    ->name('seasonal.index');

Route::get('/seasonal-prices/create', [SeasonalPriceController::class, 'create'])
    ->name('seasonal.create');

Route::post('/seasonal-prices/store', [SeasonalPriceController::class, 'store'])
    ->name('seasonal.store');

Route::get('/seasonal-prices/detail/{id}', [SeasonalPriceController::class, 'show'])
    ->name('seasonal.show');

Route::get('/seasonal-prices/edit/{id}', [SeasonalPriceController::class, 'edit'])
    ->name('seasonal.edit');

Route::put('/seasonal-prices/update/{id}', [SeasonalPriceController::class, 'update'])
    ->name('seasonal.update');

Route::delete('/seasonal-prices/hapus/{id}', [SeasonalPriceController::class, 'destroy'])
    ->name('seasonal.destroy');

    // Manajemen Gambar Kamar
Route::get('/gambar-kamar', [RoomImageaController::class, 'index'])
    ->name('gambar_kamar.index');

Route::get('/gambar-kamar/create', [RoomImageaController::class, 'create'])
    ->name('gambar_kamar.create');

Route::post('/gambar-kamar/store', [RoomImageaController::class, 'store'])
    ->name('gambar_kamar.store');

Route::get('/gambar-kamar/detail/{id}', [RoomImageaController::class, 'show'])
    ->name('gambar_kamar.show');

Route::get('/gambar-kamar/edit/{id}', [RoomImageaController::class, 'edit'])
    ->name('gambar_kamar.edit');

Route::put('/gambar-kamar/update/{id}', [RoomImageaController::class, 'update'])
    ->name('gambar_kamar.update');

Route::delete('/gambar-kamar/hapus/{id}', [RoomImageaController::class, 'destroy'])
    ->name('gambar_kamar.destroy');

});




Route::get('/gambar-kamar', function () {
    return 'Halaman Gambar Kamar Sedang Dalam Pengembangan';
})->name('gambar_kamar.index');
// ==========================================
// VILLA
// ==========================================

Route::get('/villa', [VillaController::class, 'index'])
    ->name('villa.index');

Route::get('/villa/{id}', [VillaController::class, 'detail'])
    ->name('villa.detail');

    Route::get('/tes-aplikasi', function () {
    return 'Laravel Arum Bromo Villas Berhasil Diakses!';
});