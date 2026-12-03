<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $user = Auth::user();
        if ($user->status !== 'active' || (int) $user->permission !== 1) {
            return redirect()->route('sso.apps');
        }

        return $next($request);
    }
}
