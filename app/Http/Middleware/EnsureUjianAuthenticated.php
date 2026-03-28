<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUjianAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if(!$request->session()->has('auth_ujian_session')){
        return redirect()->route('users.ujian.login')->with('error', 'Minimal Login dulu dek kalo mau ujian .');
        }
        return $next($request);
    }
}
