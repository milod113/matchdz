<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class WelcomeController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Bienvenue sur l\'API DzMatch',
            'version' => '1.0.0',
            'endpoints' => [
                'teams' => '/api/teams',
                'matches' => '/api/matches',
                'referees' => '/api/referees',
            ],
            'documentation' => 'Lien vers votre documentation (ex: /api/docs)'
        ]);
    }
}