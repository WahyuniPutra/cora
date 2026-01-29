<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsStakeholder
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'stakeholder') {
            abort(403, 'Akses ditolak: hanya stakeholder yang boleh masuk.');
        }

        return $next($request);
    }
}
