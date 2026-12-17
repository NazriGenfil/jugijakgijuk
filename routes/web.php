<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\Staff;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'form'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('/lupa-password', [AuthController::class, 'forgot'])->middleware('throttle:3,1')->name('password.email');
    Route::view('/reset-password/{token}', 'auth.reset')->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
});
Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedules.index');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/tiket/{ticket}/download', [TicketController::class, 'download'])
    ->middleware('auth')->can('download', 'ticket')->name('tickets.download');

Route::middleware(['auth', 'role:pemesan'])->group(function () {
    Route::get('/pesan/{schedule}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/pesan', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transaksi/{booking}/bayar', [TransactionController::class, 'pay'])->can('update', 'booking')->name('transactions.pay');
    Route::patch('/transaksi/{booking}/batal', [TransactionController::class, 'cancel'])->can('update', 'booking')->name('transactions.cancel');
    Route::get('/tiket', [TicketController::class, 'index'])->name('tickets.index');
});

Route::prefix('petugas')->name('staff.')->middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('transaksi', [Staff\VerificationController::class, 'index'])->name('transactions');
    Route::post('transaksi/{booking}/verifikasi', [Staff\VerificationController::class, 'verify'])->name('verify');
    Route::get('validasi/{token?}', Staff\TicketValidationController::class)->name('validate');
    Route::resources([
        'stasiun' => Staff\StationController::class,
        'lokomotif' => Staff\LocomotiveController::class,
        'gerbong' => Staff\CoachController::class,
        'jadwal' => Staff\ScheduleController::class,
    ], ['only' => ['index', 'store', 'update', 'destroy'], 'parameters' => [
        'stasiun' => 'station', 'lokomotif' => 'locomotive', 'gerbong' => 'coach', 'jadwal' => 'schedule',
    ]]);
});
