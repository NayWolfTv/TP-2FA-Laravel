<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Check2FA
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Une vérification 2FA est en cours : on ne laisse pas l'utilisateur se promener
        if ($request->session()->has('2fa_code')) {
            return redirect('/verification');
        }

        return $next($request);
    }
}
