<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckGeoLocation
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Белый список IP (Дом, Офис)
        $trustedIps = ['127.0.0.1', '192.168.1.1']; // Добавьте сюда свой IP
        if (in_array($request->ip(), $trustedIps)) {
            return $next($request);
        }

        // 2. Если координат нет в сессии — показываем страницу с кнопкой запроса GPS
        if (!session()->has('user_lat') || !session()->has('user_lng')) {
            return response()->view('backend.student.test');
        }

        // 3. Данные библиотеки (Almaty, Satbayev University area судя по координатам)
        $libLat = 43.21359361770778;
        $libLng = 76.91037100278463;
        $radius = 0.2; // Радиус в километрах (200 метров)

        $userLat = session('user_lat');
        $userLng = session('user_lng');

        // 4. Расчет расстояния (Формула гаверсинусов)
        $earthRadius = 6371;
        $dLat = deg2rad($userLat - $libLat);
        $dLon = deg2rad($userLng - $libLng);

        $a = sin($dLat/2) * sin($dLat/2) +
            cos(deg2rad($libLat)) * cos(deg2rad($userLat)) *
            sin($dLon/2) * sin($dLon/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $earthRadius * $c;

        // 5. Проверка: если дистанция больше радиуса — блокируем
        if ($distance > $radius) {
            return response()->view('backend.student.test', [
                'error' => "Вы слишком далеко (Ваше расстояние: " . round($distance, 3) . " км)"
            ]);
        }

        return $next($request);
    }
}