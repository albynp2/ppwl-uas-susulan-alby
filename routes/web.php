<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\JadwalMuaController;
use App\Http\Controllers\Admin\PaketMuaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Models\MuaPackage;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

Route::get('/readme', function () {
    $readmeHtmlPath = base_path('README.html');

    if (!File::exists($readmeHtmlPath)) {
        abort(404, 'README.html tidak ditemukan.');
    }

    return response(File::get($readmeHtmlPath), 200)
        ->header('Content-Type', 'text/html; charset=UTF-8');
})->name('readme');

Route::get('/docs', function () {
    return view('documentation');
})->name('documentation');

Route::get('/', function (Request $request) {
    $lookupEmail = $request->query('lookup_email');
    $lookupPhone = $request->query('lookup_phone');
    $bookingStatusResults = collect();

    if ($lookupEmail || $lookupPhone) {
        $bookingStatusResults = Booking::query()
            ->with('package')
            ->when($lookupEmail || $lookupPhone, function ($query) use ($lookupEmail, $lookupPhone) {
                $query->where(function ($subQuery) use ($lookupEmail, $lookupPhone) {
                    if ($lookupEmail) {
                        $subQuery->orWhere('email', $lookupEmail);
                    }

                    if ($lookupPhone) {
                        $subQuery->orWhere('phone', $lookupPhone);
                    }
                });
            })
            ->orderByDesc('event_date')
            ->get();
    }

    return view('landing', [
        'packages' => MuaPackage::orderBy('name')->get(),
        'bookedDates' => Booking::query()
            ->where('status', '!=', 'cancelled')
            ->pluck('event_date')
            ->map(fn ($date) => \Carbon\Carbon::parse($date)->format('Y-m-d'))
            ->unique()
            ->values(),
        'bookingStatusResults' => $bookingStatusResults,
        'lookupEmail' => $lookupEmail,
        'lookupPhone' => $lookupPhone,
    ]);
})->name('landing');

Route::post('/booking', [BookingController::class, 'storeFromLanding'])->name('landing.booking.submit');
Route::post('/booking/check-status', [BookingController::class, 'checkStatusFromLanding'])->name('landing.booking.check-status');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->group(function () {
        Route::get('/paket-mua', [PaketMuaController::class, 'index'])->name('admin.paket-mua');
        Route::post('/paket-mua', [PaketMuaController::class, 'store'])->name('admin.paket-mua.store');
        Route::put('/paket-mua/{paketMua}', [PaketMuaController::class, 'update'])->name('admin.paket-mua.update');
        Route::delete('/paket-mua/{paketMua}', [PaketMuaController::class, 'destroy'])->name('admin.paket-mua.destroy');

        Route::get('/jadwal-mua', [JadwalMuaController::class, 'index'])->name('admin.jadwal-mua');
        Route::post('/jadwal-mua', [JadwalMuaController::class, 'store'])->name('admin.jadwal-mua.store');
        Route::put('/jadwal-mua/{jadwalMua}', [JadwalMuaController::class, 'update'])->name('admin.jadwal-mua.update');
        Route::delete('/jadwal-mua/{jadwalMua}', [JadwalMuaController::class, 'destroy'])->name('admin.jadwal-mua.destroy');

        Route::get('/booking', [BookingController::class, 'index'])->name('admin.booking');
        Route::post('/booking', [BookingController::class, 'store'])->name('admin.booking.store');
        Route::put('/booking/{booking}', [BookingController::class, 'update'])->name('admin.booking.update');
        Route::delete('/booking/{booking}', [BookingController::class, 'destroy'])->name('admin.booking.destroy');
    });
});
