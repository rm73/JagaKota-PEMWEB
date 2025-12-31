<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController; // Pindahkan semua use ke atas agar rapi
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- AUTH SECTION ---

Route::get('/', function () {
    return view('login');
});

// HAPUS: Bagian ini duplikat dengan baris di bawahnya
// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
// Route::post('/login', [AuthController::class, 'login']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// --- PUBLIC ROUTES ---
// Fix: Allow guests to see reports
Route::get('/', function () {
    return redirect()->route('laporan.index');
});
Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
Route::get('/laporan/{id}', [ReportController::class, 'show'])->name('laporan.show');

// Public Dashboard
Route::get('/dashboard', function () {
    $reports = \App\Models\Report::latest()->take(4)->withCount(['likes', 'comments'])->get();

    return view('dashboard', compact('reports'));
})->name('dashboard');

// TAMBAH: Sebaiknya gunakan Controller untuk Register jika ada logikanya nanti
Route::get('/register', function () {
    return view('register');
})->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// TAMBAH: Rute Logout sangat penting
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// --- USER SECTION (DILINDUNGI AUTH) ---

Route::middleware('auth')->group(function () {

    // Rute Buat Laporan
    Route::get('/buat-laporan', [ReportController::class, 'create'])->name('laporan.create');

    // Jalur untuk memproses penyimpanan laporan
    Route::post('/laporan/store', [ReportController::class, 'store'])->name('laporan.store');

    // Comment & Like Routes
    Route::post('/laporan/{id}/comment', [ReportController::class, 'storeComment'])->name('laporan.comment');
    Route::post('/laporan/{id}/like', [ReportController::class, 'toggleLike'])->name('laporan.like');

    // Profile & Leaderboard
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
    Route::get('/profile/edit', function () {
        return view('edit_profile');
    })->name('profile.edit');
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/update-bio', [AuthController::class, 'updateBio'])->name('profile.updateBio');
    Route::get('/profile/riwayat', function () {
        $reports = \App\Models\Report::where('user_id', auth()->id())->latest()->get();
        return view('riwayat_laporan', compact('reports'));
    });
    Route::get('/leaderboard', function () {
        return view('leaderboard');
    });
});


// --- ADMIN SECTION ---
// TAMBAH: Sebaiknya kelompokkan admin agar bisa diberi middleware khusus admin nanti
use App\Http\Controllers\AdminController;

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::get('/progress', [AdminController::class, 'progress'])->name('admin.progress');

    // Action Routes
    Route::post('/laporan/{id}/update', [AdminController::class, 'updateStatus'])->name('admin.updateStatus');
});