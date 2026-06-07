<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\DisputeController;
use App\Http\Controllers\Admin\MatchController;
use App\Http\Controllers\Admin\RefereeController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Arbitre\DashboardController as ArbitreDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    
    if ($user->isArbitre()) {
        return redirect()->route('arbitre.dashboard');
    }
    
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::prefix('teams')->name('teams.')->group(function () {
            Route::get('/', [TeamController::class, 'index'])->name('index');
            Route::get('/{team}', [TeamController::class, 'show'])->name('show');
            Route::get('/{team}/edit', [TeamController::class, 'edit'])->name('edit');
            Route::put('/{team}', [TeamController::class, 'update'])->name('update');
            Route::delete('/{team}', [TeamController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('matches')->name('matches.')->group(function () {
            Route::get('/', [MatchController::class, 'index'])->name('index');
            Route::get('/{match}', [MatchController::class, 'show'])->name('show');
            Route::get('/{match}/edit', [MatchController::class, 'edit'])->name('edit');
            Route::put('/{match}', [MatchController::class, 'update'])->name('update');
            Route::delete('/{match}', [MatchController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('referees')->name('referees.')->group(function () {
            Route::get('/', [RefereeController::class, 'index'])->name('index');
            Route::get('/{referee}', [RefereeController::class, 'show'])->name('show');
            Route::get('/{referee}/edit', [RefereeController::class, 'edit'])->name('edit');
            Route::put('/{referee}', [RefereeController::class, 'update'])->name('update');
            Route::delete('/{referee}', [RefereeController::class, 'destroy'])->name('destroy');
            Route::post('/{referee}/toggle-availability', [RefereeController::class, 'toggleAvailability'])->name('toggle-availability');
        });

        Route::prefix('disputes')->name('disputes.')->group(function () {
            Route::get('/', [DisputeController::class, 'index'])->name('index');
            Route::get('/{match}', [DisputeController::class, 'show'])->name('show');
            Route::post('/{match}/force-validate', [DisputeController::class, 'forceValidate'])->name('force-validate');
            Route::post('/{match}/cancel', [DisputeController::class, 'cancel'])->name('cancel');
            Route::post('/{match}/mark-disputed', [DisputeController::class, 'markAsDisputed'])->name('mark-as-disputed');
        });

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/{report}', [ReportController::class, 'show'])->name('show');
        });
    });

Route::prefix('arbitre')
    ->middleware(['auth', 'arbitre'])
    ->name('arbitre.')
    ->group(function () {
        Route::get('/', [ArbitreDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [ArbitreDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [ArbitreDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::delete('/profile/photo', [ArbitreDashboardController::class, 'deletePhoto'])->name('profile.delete-photo');
        Route::get('/history', [ArbitreDashboardController::class, 'history'])->name('history');

        Route::prefix('matches')->name('matches.')->group(function () {
            Route::get('/', [ArbitreDashboardController::class, 'matches'])->name('index');
            Route::get('/{match}', [ArbitreDashboardController::class, 'showMatch'])->name('show');
            Route::get('/{match}/submit-score', [ArbitreDashboardController::class, 'submitScoreForm'])->name('submit-score-form');
            Route::post('/{match}/submit-score', [ArbitreDashboardController::class, 'submitScore'])->name('submit-score');
            Route::post('/{match}/validate', [ArbitreDashboardController::class, 'validateMatch'])->name('validate');
            Route::get('/{match}/report/{team}', [ArbitreDashboardController::class, 'submitReportForm'])->name('report-form');
            Route::post('/{match}/report', [ArbitreDashboardController::class, 'submitReport'])->name('submit-report');
        });
    });

require __DIR__.'/auth.php';
