<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIController;
use App\Http\Controllers\FarmController;


Route::get('/', function () {
    return view('welcome');
});



// استبدل الكود القديم بهذا
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [FarmController::class, 'index'])->name('dashboard');
    Route::post('/events', [FarmController::class, 'storeEvent'])->name('events.store');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/sales', [FarmController::class, 'storeSale'])->name('sales.store');


Route::get('/ai-advisor', [AIController::class, 'index'])->name('ai.index');
Route::post('/ai-advisor/ask', [AIController::class, 'ask'])->name('ai.ask');

require __DIR__.'/auth.php';
