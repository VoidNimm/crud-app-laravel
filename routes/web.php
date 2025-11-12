<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Models\items;

// route utama
Route::get('/', [ItemController::class, 'index'])->name('home');

// route /items redirect ke home
Route::prefix('items')->name('items.')->group(function () {
    Route::get('/', [ItemController::class, 'index'])->name('index');
});