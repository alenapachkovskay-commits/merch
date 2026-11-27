<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ТВОЯ ГЛАВНАЯ СТРАНИЦА
Route::get('/', function () {
    return view('home');
})->name('home');

// Остальные страницы
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/portfolio', function () {
    return view('portfolio');
})->name('portfolio');

Route::get('/merch', function () {
    return view('merch');
})->name('merch');

// Dashboard (оставляем для админки/личного кабинета)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Профиль (Breeze создал контроллер, оставляем его)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
