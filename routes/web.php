<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MenfessController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik (Bisa diakses tanpa login)
|--------------------------------------------------------------------------
*/

Route::get('/', [GalleryController::class, 'about'])->name('home');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/menfess', [MenfessController::class, 'index'])->name('menfess.index');

/*
|--------------------------------------------------------------------------
| Rute User Login (Wajib Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Dashboard & Profil (bawaan Breeze)
    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->isAdmin() ? 'admin.media.index' : 'home');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Kirim & Laporkan Menfess
    Route::post('/menfess', [MenfessController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('menfess.store');

    Route::post('/menfess/{message}/report', [ReportController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('menfess.report');

    Route::post('/menfess/{message}/like', [LikeController::class, 'toggle'])
        ->middleware('throttle:30,1')
        ->name('menfess.like');

    // Kotak Masukan / Saran (Privat)
    Route::get('/saran', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/saran', [FeedbackController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('feedback.store');
});

/*
|--------------------------------------------------------------------------
| Rute Area Admin (Wajib Auth + Role Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.media.index'))->name('dashboard');

    Route::get('/about', [AboutController::class, 'edit'])->name('about.edit');
    Route::put('/about', [AboutController::class, 'update'])->name('about.update');

    // Kelola Media (Foto & Video)
    Route::resource('media', MediaController::class)->except(['show']);

    // Inbox Masukan / Saran (Privat)
    Route::get('/saran', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::delete('/saran/{message}', [FeedbackController::class, 'destroy'])->name('feedback.destroy');

    Route::get('/saran/{message}/foto', [FeedbackController::class, 'photo'])->name('feedback.photo');

    // Hapus Menfess (Khusus Admin)
    Route::delete('/menfess/{message}', [MenfessController::class, 'destroy'])->name('menfess.destroy');

    // Moderasi Menfess
    Route::get('/moderasi', [ModerationController::class, 'index'])->name('moderation.index');
    Route::patch('/moderasi/{message}/restore', [ModerationController::class, 'restore'])->name('moderation.restore');
    Route::delete('/moderasi/{message}', [ModerationController::class, 'destroy'])->name('moderation.destroy');
});

require __DIR__ . '/auth.php';
