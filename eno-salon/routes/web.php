<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Owner\DashboardController;
use App\Models\Service;
use App\Models\Booking;
Route::get('/', function () {
    return view('public.home');
})->name('home');

Route::get('/layanan', function () {

    $services = Service::all();

    return view('public.layanan', compact('services'));

})->name('layanan');

Route::get('/booking', [BookingController::class, 'create'])
    ->name('booking.create');

Route::post('/booking', [BookingController::class, 'store'])
    ->name('booking.store');

Route::get('/kontak', function () {
    return view('public.kontak');
})->name('kontak');

Route::get('/riwayat', function () {

    $email = request('email');

    $bookings = null;

    if ($email) {
        $bookings = Booking::where('email', $email)->latest()->get();
    }

    return view('public.riwayat', compact('bookings', 'email'));

})->name('riwayat');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth', 'role:owner'])->group(function () {

    Route::get('/owner/dashboard', [DashboardController::class, 'index'])
        ->name('owner.dashboard');
});


require __DIR__.'/auth.php';