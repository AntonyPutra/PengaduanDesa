<?php

use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Public Routes (Warga)
Route::get('/', function () { return view('landing'); })->name('landing');
Route::get('/pengaduan/baru', [ComplaintController::class, 'create'])->name('complaint.create');
Route::post('/pengaduan/kirim', [ComplaintController::class, 'store'])->name('complaint.store');

// Route Pelacakan Laporan (Warga)
Route::get('/lacak', [ComplaintController::class, 'track'])->name('complaint.track');

// Protected Routes (Admin Desa via Laravel Breeze Middleware)
Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // ROUTE BARU: Kebutuhan Data Realtime Admin
    Route::get('/api/realtime-stats', [DashboardController::class, 'getRealtimeStats']);
    
    Route::resource('complaints', ComplaintController::class)->except(['create', 'store']);
    Route::post('complaints/{complaint}/status', [ComplaintController::class, 'updateStatus'])->name('complaints.updateStatus');
});

require __DIR__.'/auth.php';