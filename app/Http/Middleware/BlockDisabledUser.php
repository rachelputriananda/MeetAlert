<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Akun yang dinonaktifkan admin langsung keluar, termasuk sesi yang masih terbuka.
class BlockDisabledUser
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->disabled_at) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Akun Anda dinonaktifkan. Hubungi admin MeetAlert.');
        }

        return $next($request);
    }
}
