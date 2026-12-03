<?php

use App\Http\Controllers\BugReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TesterCallController;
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

    Route::resource('bug-reports', BugReportController::class)->only([
        'index', 'create', 'store', 'show', 'update',
    ]);

    Route::resource('tester-calls', TesterCallController::class)->only([
        'index', 'create', 'store', 'show', 'update',
    ]);
});

require __DIR__.'/auth.php';