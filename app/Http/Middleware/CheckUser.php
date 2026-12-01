<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckUser
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Тут можно добавить проверку роли
        if (session('role') !== 'tutor') {
            abort(403, 'Доступ запрещён');
        }

        return $next($request);
    }
}

