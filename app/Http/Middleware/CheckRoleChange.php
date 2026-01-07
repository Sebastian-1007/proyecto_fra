<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRoleChange
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $currentRole = Auth::user()->role;
            $originalRole = session('original_role');

            if ($originalRole && $currentRole !== $originalRole) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect('/login')->withErrors([
                    'email' => 'Tu rol ha sido actualizado. Por favor, inicia sesión nuevamente.',
                ]);
            }
        }

        return $next($request);
    }
}
