<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\DonationBoxController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('layouts.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', function () {
        return view('layouts.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    Route::get('/my-donations', [BookController::class, 'myDonations'])->name('donations.index');

    Route::get('/claims', [ClaimController::class, 'index'])->name('claims.index');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/claims', [ClaimController::class, 'store'])->name('claims.store');
    Route::put('/claims/{claim}/approve', [ClaimController::class, 'approve'])->name('claims.approve');
    Route::put('/claims/{claim}/reject', [ClaimController::class, 'reject'])->name('claims.reject');
    Route::put('/claims/{claim}/return', [ClaimController::class, 'returnBook'])->name('claims.return');
    Route::get('/donation-boxes/nearest', [DonationBoxController::class, 'getNearest'])->name('donation-boxes.nearest');
    Route::delete('/claims/{claim}', [ClaimController::class, 'destroy'])->name('claims.destroy');
});
