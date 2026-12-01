<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthMiddleware
{
    public function handle($request, Closure $next)
    {
        if (session('role') !== 'tutor') {
            abort(403, 'Доступ запрещён');
        }
        return $next($request);
    }
}