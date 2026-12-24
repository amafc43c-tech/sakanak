<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->homeRoute());
    }

    return view('landing');
})->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/', [StudentController::class, 'index'])->name('index');
    Route::post('/apartments/{apartment}/visit', [StudentController::class, 'requestVisit'])->name('visit');
    Route::post('/apartments/{apartment}/offers', [StudentController::class, 'storeOffer'])->name('offers.store');
    Route::post('/offers/{offer}/accept', [StudentController::class, 'acceptOffer'])->name('offers.accept');
    Route::post('/offers/{offer}/counter', [StudentController::class, 'counterOffer'])->name('offers.counter');
});

Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', [OwnerController::class, 'index'])->name('index');
    Route::post('/apartments', [OwnerController::class, 'store'])->name('apartments.store');
    Route::post('/apartments/{apartment}/status', [OwnerController::class, 'cycleStatus'])->name('apartments.status');
    Route::post('/apartments/{apartment}/pause', [OwnerController::class, 'togglePause'])->name('apartments.pause');
    Route::post('/apartments/{apartment}/contract', [OwnerController::class, 'uploadContract'])->name('apartments.contract');
    Route::get('/contracts/{contract}', [OwnerController::class, 'viewContract'])->name('contracts.view');
    Route::post('/requests/{visitRequest}', [OwnerController::class, 'decideVisit'])->name('requests.decide');
    Route::post('/offers/{offer}/accept', [OwnerController::class, 'acceptOffer'])->name('offers.accept');
    Route::post('/offers/{offer}/reject', [OwnerController::class, 'rejectOffer'])->name('offers.reject');
    Route::post('/offers/{offer}/counter', [OwnerController::class, 'counterOffer'])->name('offers.counter');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/owners/{user}', [AdminController::class, 'decideOwner'])->name('owners.decide');
    Route::post('/apartments/{apartment}/review', [AdminController::class, 'reviewApartment'])->name('apartments.review');
    Route::post('/apartments/{apartment}/hide', [AdminController::class, 'hideApartment'])->name('apartments.hide');
    Route::delete('/apartments/{apartment}', [AdminController::class, 'destroyApartment'])->name('apartments.destroy');
    Route::get('/contracts/{contract}', [AdminController::class, 'viewContract'])->name('contracts.view');
});
