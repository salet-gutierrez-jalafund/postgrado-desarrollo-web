<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->exists('data_session')) {
            return redirect('/usuario/login');
        }
        return $next($request);
    }
}
