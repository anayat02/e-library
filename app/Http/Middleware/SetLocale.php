<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Получаем язык из параметра запроса (GET или POST), сессии или используем значение по умолчанию
        $locale = $request->input('lang')
            ?: $request->get('lang')
                ?: Session::get('locale')
                    ?: config('app.locale', 'ru');

        // Устанавливаем язык приложения
        App::setLocale($locale);

        // Сохраняем язык в сессии для последующих запросов
        Session::put('locale', $locale);

        // Передаем язык в представления
        view()->share('currentLocale', $locale);

        return $next($request);
    }
}