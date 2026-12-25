<?php

use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MenfessController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Area Admin (wajib login + role admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return 'Halo Admin! Panel kelola foto & video siap dibangun.';
    })->name('dashboard');
});
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.media.index'))->name('dashboard');
    Route::resource('media', MediaController::class)->except(['show']);
});

// Kotak Masukan/Saran (user wajib login untuk mengirim)
Route::middleware(['auth'])->group(function () {
    Route::get('/saran', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/saran', [FeedbackController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('feedback.store');
});

// Masukkan ke dalam grup route admin yang sudah ada
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.media.index'))->name('dashboard');
    Route::resource('media', MediaController::class)->except(['show']);

    // Inbox Masukan/Saran khusus admin
    Route::get('/saran', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::delete('/saran/{message}', [FeedbackController::class, 'destroy'])->name('feedback.destroy');
});

Route::get('/', [GalleryController::class, 'index'])->name('home');

// Halaman Menfess publik (siapa saja bisa lihat)
Route::get('/menfess', [MenfessController::class, 'index'])->name('menfess.index');

// Kirim Menfess (wajib login, dibatasi throttle 5 pesan/menit cegah spam)
Route::post('/menfess', [MenfessController::class, 'store'])
    ->middleware(['auth', 'throttle:5,1'])
    ->name('menfess.store');

// Hapus Menfess (khusus admin)
Route::delete('/menfess/{message}', [MenfessController::class, 'destroy'])
    ->middleware(['auth', 'admin'])
    ->name('menfess.destroy');

require __DIR__ . '/auth.php';
