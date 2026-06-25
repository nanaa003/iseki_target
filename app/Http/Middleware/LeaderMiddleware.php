<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LeaderMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('login_id')) {
            return redirect()->route('login')->withErrors(['accessDenied' => 'Silakan login terlebih dahulu']);
        }

        if (session('login_type') != 2) {
            session()->forget('login_id');
            session()->forget('login_name');
            session()->forget('login_type');
            session()->forget('login_team_id');
            return redirect()->route('login')->withErrors(['accessDenied' => 'Akses ditolak. Login dengan akun Leader']);
        }

        return $next($request);
    }
}
