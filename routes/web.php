<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Study\Dashboard;
use App\Livewire\Study\Flashcards;
use App\Livewire\Study\PomodoroTimer;
use App\Livewire\Study\SubjectsManager;
use App\Livewire\Welcome;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', Welcome::class)->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/entrar', Login::class)->name('login');
    Route::get('/registro', Register::class)->name('register');
});

Route::post('/salir', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/panel', Dashboard::class)->name('dashboard');
    Route::get('/pomodoro', PomodoroTimer::class)->name('pomodoro');
    Route::get('/tarjetas', Flashcards::class)->name('flashcards');
    Route::get('/asignaturas', SubjectsManager::class)->name('subjects');
});
