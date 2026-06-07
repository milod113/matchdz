<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MatchController;
use App\Http\Controllers\Api\MatchRequestController;
use App\Http\Controllers\Api\MatchingController;
use App\Http\Controllers\Api\RefereeReportController;
use App\Http\Controllers\Api\ScoreValidationController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\TeamMemberController;
use App\Http\Controllers\Api\TeamSearchController;
use App\Http\Controllers\Api\VerificationRequestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::get('/', [WelcomeController::class, 'index']);
Route::get('/teams', [TeamController::class, 'index']);
Route::get('/teams/{team}', [TeamController::class, 'show']);
Route::get('/matches', [MatchController::class, 'index']);
Route::get('/matches/{match}', [MatchController::class, 'show']);

Route::prefix('search')->group(function () {
    Route::get('/teams', [TeamSearchController::class, 'search']);
    Route::get('/teams/available', [TeamSearchController::class, 'availableTeams']);
    Route::get('/villes', [TeamSearchController::class, 'villes']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'me']);
    Route::get('/players/search', [AuthController::class, 'searchablePlayers']);
    Route::put('/user', [AuthController::class, 'updateProfile']);
    Route::delete('/user/photo', [AuthController::class, 'deletePhoto']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/teams', [TeamController::class, 'store']);
    Route::put('/teams/{team}', [TeamController::class, 'update']);
    Route::patch('/teams/{team}', [TeamController::class, 'update']);
    Route::delete('/teams/{team}', [TeamController::class, 'destroy']);
    Route::get('/teams/{team}/members', [TeamMemberController::class, 'index']);
    Route::post('/teams/{team}/members', [TeamMemberController::class, 'store']);
    Route::patch('/teams/{team}/members/{member}', [TeamMemberController::class, 'update']);
    Route::delete('/teams/{team}/members/{member}', [TeamMemberController::class, 'destroy']);

    Route::prefix('matching')->group(function () {
        Route::get('/suggestions', [MatchingController::class, 'suggestions']);
        Route::get('/similar', [MatchingController::class, 'similarTeams']);
    });

    Route::post('/verification-requests', [VerificationRequestController::class, 'store']);
    Route::get('/verification-requests/me', [VerificationRequestController::class, 'mine']);
    Route::get('/admin/verification-requests', [VerificationRequestController::class, 'index']);
    Route::patch('/admin/verification-requests/{verificationRequest}', [VerificationRequestController::class, 'review']);

    Route::prefix('match-requests')->group(function () {
        Route::get('/', [MatchRequestController::class, 'index']);
        Route::post('/', [MatchRequestController::class, 'store']);
        Route::get('/{matchRequest}', [MatchRequestController::class, 'show'])->middleware('can:view,matchRequest');
        Route::post('/{matchRequest}/accept', [MatchRequestController::class, 'accept'])->middleware('can:respond,matchRequest');
        Route::post('/{matchRequest}/reject', [MatchRequestController::class, 'reject'])->middleware('can:respond,matchRequest');
        Route::post('/{matchRequest}/cancel', [MatchRequestController::class, 'cancel'])->middleware('can:cancel,matchRequest');
    });

    Route::post('/matches', [MatchController::class, 'store']);
    Route::put('/matches/{match}', [MatchController::class, 'update'])->middleware('can:update,match');
    Route::delete('/matches/{match}', [MatchController::class, 'destroy'])->middleware('can:delete,match');

    Route::prefix('matches/{match}')->group(function () {
        Route::post('/score', [ScoreValidationController::class, 'submitScore'])
            ->middleware('can:submitScore,match');

        Route::post('/validate/arbitre', [ScoreValidationController::class, 'validateArbitre'])
            ->middleware('can:validateArbitre,match');

        Route::post('/validate/capitaine', [ScoreValidationController::class, 'validateCapitaine'])
            ->middleware('can:validateCapitaine,match');

        Route::prefix('reports')->group(function () {
            Route::get('/', [RefereeReportController::class, 'index']);
            Route::get('/status', [RefereeReportController::class, 'status']);
            Route::post('/', [RefereeReportController::class, 'store']);
            Route::get('/teams/{team}', [RefereeReportController::class, 'show']);
        });
    });

    Route::get('/teams/{team}/reputation', function (\App\Models\Team $team) {
        $reports = $team->matchReports()
            ->with(['referee', 'match'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'data' => [
                'team' => [
                    'id' => $team->id,
                    'nom_equipe' => $team->nom_equipe,
                    'reputation_score' => $team->reputation_score,
                    'reputation_count' => $team->reputation_count,
                    'reputation_level' => $team->reputation_level,
                ],
                'reports' => \App\Http\Resources\MatchReportResource::collection($reports),
            ],
            'meta' => [
                'total_reports' => $reports->total(),
                'average_ratings' => $team->matchReports()->selectRaw('
                    AVG(fair_play) as avg_fair_play,
                    AVG(respect_horaires) as avg_respect_horaires,
                    AVG(langage) as avg_langage,
                    AVG(absence_agressivite) as avg_absence_agressivite
                ')->first(),
            ],
        ]);
    });
});
