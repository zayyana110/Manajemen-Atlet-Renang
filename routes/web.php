<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AthleteController;
use App\Http\Controllers\AuthController;
use App\Models\Athlete;

// Public routes
Route::get('/', function () {
    $count = 0;
    $athletes = collect();
    try {
        $count = Athlete::count();
        $athletes = Athlete::orderBy('created_at', 'desc')->take(5)->get();
    } catch (\Throwable $e) {
        // ignore DB errors on first-run; view will show zero
    }

    return view('home', compact('count', 'athletes'));
});

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'submitLogin'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'submitRegister'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Athletes routes - index & show untuk guest
Route::get('/athletes', [AthleteController::class, 'index'])->name('athletes.index');

// Admin protected routes
Route::middleware('auth')->group(function () {
    Route::get('/athletes/create', [AthleteController::class, 'create'])->name('athletes.create');
    Route::post('/athletes', [AthleteController::class, 'store'])->name('athletes.store');
    Route::get('/athletes/{athlete}/edit', [AthleteController::class, 'edit'])->name('athletes.edit');
    Route::put('/athletes/{athlete}', [AthleteController::class, 'update'])->name('athletes.update');
    Route::delete('/athletes/{athlete}', [AthleteController::class, 'destroy'])->name('athletes.destroy');
});

// Public show route (after auth routes to avoid conflict)
Route::get('/athletes/{athlete}', [AthleteController::class, 'show'])->name('athletes.show');
