<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.home');
})->name('home');
Route::get('/layanan', function () {
    return view('public.layanan');
})->name('layanan');
Route::get('/booking', function () {
    return view('public.booking.create');
})->name('booking.create');
Route::get('/kontak', function () {
    return view('public.kontak');
})->name('kontak');
Route::get('/riwayat', function () {
    return view('public.riwayat');
})->name('riwayat');
   





Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
