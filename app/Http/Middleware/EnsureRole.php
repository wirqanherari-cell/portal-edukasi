<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Pastikan request berasal dari guard peran yang sesuai.
     * Tamu disimpan URL-nya lalu diarahkan ke form login peran tersebut.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! Auth::guard($role)->check()) {
            $request->session()->put('url.intended', $request->fullUrl());

            return redirect()->route('login.form', $role);
        }

        return $next($request);
    }
}
