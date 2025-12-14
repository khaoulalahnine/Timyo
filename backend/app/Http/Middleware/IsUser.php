<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isUser()) {
            return response()->json([
                'message' => 'Accès non autorisé. Cette action est réservée aux utilisateurs.'
            ], 403);
        }

        return $next($request);
    }
}