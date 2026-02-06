<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPelanggan
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('pelanggan')->check()) {
            return $next($request);
        }

        return redirect()->route('login')->withErrors([
            'email' => 'Silakan login sebagai pelanggan.',
        ]);
    }
}
