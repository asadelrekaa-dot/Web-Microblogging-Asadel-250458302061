<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUser
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!isset($user->role)) {
            abort(500, 'User role not found. Please check migration and model.');
        }

        if ($user->role !== 'user') {
            abort(403, 'Akses hanya untuk user.');
        }

        return $next($request);
    }
}
