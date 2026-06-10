<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ExpertActiveMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (
            !$user ||
            $user->type !== 'expert' ||
            $user->status !== 'active'
        ) {
            abort(403, 'Your account is not active.');
        }

        return $next($request);
    }
}