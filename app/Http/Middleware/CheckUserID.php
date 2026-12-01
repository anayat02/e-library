<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserID
{
    public function handle(Request $request, Closure $next): Response
    {
        $allowedUserIds = [646, 359, 308, 435, 521];
        // Проверяем, аутентифицирован ли пользователь и имеет ли он ID 646
        if (Auth::check() && in_array(Auth::user()->TutorID, $allowedUserIds)) {
            return $next($request);
        } else {
            // Если пользователь не аутентифицирован или его ID не содержится в списке разрешенных, перенаправляем на главную страницу или страницу логина
            return redirect('/admin')->with('error','У вас нет доступа к этой странице.');
        }
    }
}
