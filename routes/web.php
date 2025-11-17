<?php

// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FrontPageController;
use App\Http\Controllers\AppealController;

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('frontpage', [FrontPageController::class, 'index'])->name('frontpage');

Route::get('dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Auth routes must be outside middleware group so guests can access login
require __DIR__ . '/auth.php';
require __DIR__ . '/settings.php';
require __DIR__ . '/management.php';

// Public appeal routes
Route::get('/submit-appeal', [AppealController::class, 'showAppealForm'])->name('appeal.form');
Route::post('/verify-employee', [AppealController::class, 'verifyEmployee'])->name('employee.verify');
Route::post('/submit-appeal', [AppealController::class, 'submitAppeal'])->name('appeals.submit');

// Public appeal tracking routes
Route::get('/track-appeal', [AppealController::class, 'showTrackingForm'])->name('appeal.track.form');
Route::post('/track-appeal', [AppealController::class, 'trackAppeal'])->name('appeal.track');

// Management routes (authenticated) - Fixed route structure
Route::middleware(['auth'])->prefix('management')->name('appeals.')->group(function () {
    Route::get('appeals', [AppealController::class, 'index'])->name('index');
    Route::get('appeals/{appeal}', [AppealController::class, 'show'])->name('show');
    Route::put('appeals/{appeal}/review', [AppealController::class, 'reviewAppeal'])->name('review');
});
