<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsHR
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role === 'hr') {
            return $next($request);
        }
        return redirect('/dashboard')->with('error', 'Acesso negado. Apenas Gestores de RH podem acessar.');
    }
}
