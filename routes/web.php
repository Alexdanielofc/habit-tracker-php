<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// SITE PÚBLICO E TRANSPARÊNCIA (LGPD)
Route::get('/', [SiteController::class, 'index'])->name('site.index');
Route::get('/privacidade', [SiteController::class, 'privacy'])->name('site.privacy');
Route::get('/termos', [SiteController::class, 'terms'])->name('site.terms');

// VISITANTES (GUEST)
Route::middleware(['guest'])->group(function (): void {
    Route::get('/login', [LoginController::class, 'index'])->name('site.login');
    Route::post('/login', [LoginController::class, 'authenticate'])
        ->middleware('throttle:5,1')
        ->name('auth.login');
    Route::post('/login/demo', [LoginController::class, 'demo'])
        ->middleware('throttle:10,1')
        ->name('auth.demo');

    Route::get('/register', [RegisterController::class, 'index'])->name('site.register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('auth.register');
});

// AUTENTICADOS (AUTH)
Route::middleware(['auth'])->group(function (): void {
    Route::post('/logout', [LoginController::class, 'logout'])->name('auth.logout');
    Route::delete('/dashboard/conta', [AccountController::class, 'destroy'])
        ->middleware('throttle:5,1')
        ->name('account.destroy');

    // HABITS
    Route::resource('/dashboard/habits', HabitController::class)->except('show');
    Route::get('/dashboard/habits/historico/{year?}', [HabitController::class, 'history'])->name('habits.history');
    Route::get('/dashboard/habits/calendario', [HabitController::class, 'calendar'])->name('habits.calendar');
    Route::post('/dashboard/habits/{habit}/calendario/toggle', [HabitController::class, 'toggleOnDate'])->name('habits.calendar.toggle');
    Route::get('/dashboard/habits/configurar', [HabitController::class, 'settings'])->name('habit.settings');
    Route::post('/dashboard/habits/{habit}/toggle', [HabitController::class, 'toggle'])->name('habit.toggle');
});
