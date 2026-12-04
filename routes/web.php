<?php

use App\Http\Controllers\BugReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TesterCallController;
use App\Models\BugReport;
use App\Models\TesterCall;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $bugReportCount = BugReport::count();
    $openBugReportCount = BugReport::where('status', 'open')->count();
    $testerCallCount = TesterCall::count();
    $openTesterCallCount = TesterCall::where('status', 'open')->count();

    return view('dashboard', compact(
        'bugReportCount',
        'openBugReportCount',
        'testerCallCount',
        'openTesterCallCount'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::resource('bug-reports', BugReportController::class)->only([
        'index', 'create', 'store', 'show', 'edit', 'update', 'destroy',
    ]);

    Route::resource('tester-calls', TesterCallController::class)->only([
        'index', 'create', 'store', 'show', 'edit', 'update', 'destroy',
    ]);
});

require __DIR__.'/auth.php';