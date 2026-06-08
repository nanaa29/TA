<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatbotController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\ServiceController;
use App\Http\Controllers\Owner\CustomerController;
use App\Http\Controllers\Owner\ReportController;
use App\Http\Controllers\Owner\UserController;
use App\Http\Controllers\Owner\GalleryController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\BookingController as StaffBookingController;
use App\Http\Controllers\Staff\CalendarController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicGalleryController;
use App\Models\Service;
use App\Models\Booking;
use App\Models\Testimonial;
use App\Models\Gallery;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/layanan', function () {

    $services = Service::all();

    return view('public.layanan', compact('services'));

})->name('layanan');

Route::get('/booking', [BookingController::class, 'create'])
    ->name('booking.create');

Route::get('/booking/jam-terpakai', [BookingController::class, 'getBookedTimes']);

Route::post('/booking', [BookingController::class, 'store'])
    ->name('booking.store');

Route::post('/testimonial', [TestimonialController::class,'store'])
    ->name('testimonial.store');

Route::get('/kontak', function () {
    return view('public.kontak');
})->name('kontak');

Route::get('/riwayat', function () {

    $email = request('email');

    $bookings = null;

    if ($email) {
        $bookings = Booking::with('service')
            ->where('email', $email)
            ->latest()
            ->get();
    }

    return view('public.riwayat', compact('bookings', 'email'));

})->name('riwayat');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/galeri', function () {
    $galleries = Gallery::latest()->get();
    return view('public.galeri', compact('galleries'));
})->name('galeri');

Route::get('/galeri-pelanggan', [PublicGalleryController::class, 'index'])
    ->name('galeri.pelanggan');

Route::post('/chatbot', [ChatbotController::class, 'send']);


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//owner//
Route::middleware(['auth', 'role:owner'])->group(function () {

    Route::get('/owner/dashboard', [DashboardController::class, 'index'])
        ->name('owner.dashboard');

    Route::get('/owner/export-pdf', [DashboardController::class, 'exportPdf'])
        ->name('owner.export.pdf');

    Route::get('/owner/users', [UserController::class, 'index'])
        ->name('owner.users');

    Route::post('/owner/users', [UserController::class, 'store'])
        ->name('owner.users.store');

    Route::put('/owner/users/{user}', [UserController::class, 'update'])
        ->name('owner.users.update');

    Route::delete('/owner/users/{user}', [UserController::class, 'destroy'])
        ->name('owner.users.destroy');

    Route::get('/owner/bookings',
        [\App\Http\Controllers\Owner\BookingManagementController::class, 'index']
    )->name('owner.bookings');

    Route::get('/owner/gallery',
        [GalleryController::class, 'index']
    )->name('owner.gallery');

    Route::post('/owner/gallery',
        [GalleryController::class, 'store']
    )->name('owner.gallery.store');

    Route::delete('/owner/gallery/{gallery}',
        [GalleryController::class, 'destroy']
    )->name('owner.gallery.destroy');

    Route::put('/owner/gallery/{gallery}',
        [GalleryController::class, 'update']
    )->name('owner.gallery.update');

    Route::patch('/owner/bookings/{booking}/status',
        [\App\Http\Controllers\Owner\BookingManagementController::class, 'updateStatus']
    )->name('owner.bookings.updateStatus');

    Route::delete('/owner/bookings/{booking}',
        [\App\Http\Controllers\Owner\BookingManagementController::class, 'destroy']
    )->name('owner.bookings.destroy');

    Route::get('/owner/customers/{email}',
        [\App\Http\Controllers\Owner\CustomerController::class,'detail']
    )->name('owner.customers.detail');

    Route::get('/owner/services',
        [ServiceController::class, 'index']
    )->name('owner.services');

    Route::post('/owner/services',
        [ServiceController::class, 'store']
    )->name('owner.services.store');

    Route::put('/owner/services/{service}',
        [ServiceController::class, 'update']
    )->name('owner.services.update');

    Route::delete('/owner/services/{service}',
        [ServiceController::class, 'destroy']
    )->name('owner.services.destroy');

    Route::get('/owner/customers',
        [CustomerController::class,'index']
    )->name('owner.customers');

    Route::get('/owner/laporan',
        [ReportController::class, 'index']
    )->name('owner.laporan');

    Route::get('/owner/laporan/pdf',
        [ReportController::class, 'exportPdf']
    )->name('owner.laporan.pdf');

    Route::get('/owner/activity-log',
        [\App\Http\Controllers\Owner\ActivityLogController::class, 'index']
    )->name('owner.activitylog');

    Route::get('/owner/calendar',
        [\App\Http\Controllers\Owner\DashboardController::class, 'calendar']
    )->name('owner.calendar');

    Route::get('/owner/calendar-events',
        [\App\Http\Controllers\Owner\DashboardController::class, 'calendarEvents']
    )->name('owner.calendar.events');

    // OWNER PROFILE
    Route::get('/owner/profile', [App\Http\Controllers\Owner\ProfileController::class, 'index'])
        ->name('owner.profile');

    Route::post('/owner/profile', [App\Http\Controllers\Owner\ProfileController::class, 'update'])
        ->name('owner.profile.update');

});

//staff//
Route::middleware(['auth','role:staff'])->group(function () {

    Route::get('/staff/dashboard', [StaffDashboardController::class, 'index'])
        ->name('staff.dashboard');

    Route::get('/staff/bookings', [StaffBookingController::class,'index'])
        ->name('staff.bookings');

    Route::patch('/staff/bookings/{booking}/status', [StaffBookingController::class,'updateStatus'])
        ->name('staff.bookings.updateStatus');

    Route::get('/staff/calendar',
        [\App\Http\Controllers\Staff\BookingController::class, 'calendar']
    )->name('staff.calendar');

    Route::get('/staff/calendar-events',
        [\App\Http\Controllers\Staff\BookingController::class, 'calendarEvents']
    )->name('staff.calendar.events');

    // STAFF PROFILE
    Route::get('/staff/profile', [App\Http\Controllers\Staff\ProfileController::class, 'index'])
        ->name('staff.profile');

    Route::post('/staff/profile', [App\Http\Controllers\Staff\ProfileController::class, 'update'])
        ->name('staff.profile.update');
});

require __DIR__.'/auth.php';
