<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\destinoController;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::resource('destinos', destinoController::class);
});

require __DIR__.'/settings.php';
