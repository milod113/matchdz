<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsArbitre
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->isArbitre()) {
            abort(403, 'Accès non autorisé. Vous devez être arbitre.');
        }

        return $next($request);
    }
}
