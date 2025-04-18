<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifiez si l'utilisateur est authentifié et s'il est un administrateur
        if (Auth::check() && Auth::user()->is_admin) {
            return $next($request);
        }

        // Redirection si l'utilisateur n'est pas un administrateur
        return redirect()->route('admin.login.form')->with('error', 'Vous devez être un administrateur pour accéder à cette page');
    }
}
