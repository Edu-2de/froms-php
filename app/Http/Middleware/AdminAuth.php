<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->get('admin_logged')) {
            // preserve intended URL
            $request->session()->put('url.intended', $request->getRequestUri());
            return redirect()->route('admin.login')->with('error', 'Por favor faça login para acessar a área administrativa.');
        }

        return $next($request);
    }
}
