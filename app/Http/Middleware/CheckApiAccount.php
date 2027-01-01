<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckApiAccount
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user->is_active || $user->must_change_password || $user->role !== 'user') {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        return $next($request);
    }
}
