<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Tutor;
use App\Models\Student;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use App\Models\Token;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function login()
    {
        return view("auth.login");
    }

    public function authenticate()
    {
        $validated = request()->validate([
            'Login'    => 'required',
            'Password' => 'required',
        ]);

        request()->session()->regenerate();

        try {
            $tutor = Tutor::where('Login', $validated['Login'])
                ->where('Password', md5($validated['Password']))
                ->first();

            if ($tutor) {
                Auth::guard('tutor')->login($tutor);
                session(['role' => 'tutor']);
                return redirect()->route('index');
            }

            $student = Student::where('Login', $validated['Login'])
                ->where('Password', md5($validated['Password']))
                ->first();

            if ($student) {
                Auth::guard('student')->login($student);
                session(['role' => 'student']);
                return redirect()->route('library');
            }
        } catch (QueryException $e) {
            Log::error('Platonus недоступен: ' . $e->getMessage());

            return redirect()->route('login')
                ->withInput(request()->only('Login'))
                ->withErrors(['Password' => 'Нет подключения к Платонусу. Попробуйте позже.']);
        }

        return redirect()->route('login')
            ->withInput(request()->only('Login'))
            ->withErrors(['Password' => 'Логин или пароль неверный']);
    }


    public function logout(Request $request)
    {
        //Проверка активная ли у пользователя сессия
        if (Auth::check()) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login');
        }

        return redirect()->route('login');


    }

    /*use AuthenticatesUsers;


    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }*/

    /*public function saveToken(Request $request)
    {
        $token = $request->input('token');
        $TutorID = $request->input('TutorID');

        // Сохранение токена и идентификатора пользователя в базе данных
        Token::create([
            'token' => $token,
            'TutorID' => $TutorID,
        ]);

        // Дополнительные действия по аутентификации пользователя с использованием токена, если необходимо

        return redirect()->route('home'); // Перенаправление на нужную страницу после обработки токена
    }*/

    public function authenticateViaToken(Request $request)
    {
        $token = $request->input('token');

        $tokenRecord = Token::where('token', $token)->first();

        if ($tokenRecord) {
            if ($tokenRecord->status == 1) {

                try {
                    Auth::loginUsingId($tokenRecord->TutorID);
                } catch (QueryException $e) {
                    Log::error('Platonus недоступен (token): ' . $e->getMessage());

                    return redirect()->route('login')
                        ->withErrors(['Password' => 'Нет подключения к Платонусу. Попробуйте позже.']);
                }

                $tokenRecord->status = 0;
                $tokenRecord->save();

                // Удаление записей из таблицы 'tokens', где 'status' равен 0
                DB::table('token')->where('status', 0)->delete();
                // Возвращаем успешный ответ, перенаправление на главную страницу
                return redirect()->route('home');
            } else {
                // Перенаправление на внешний сайт, если статус не равен 1
                return redirect()->away('https://ais.kazetu.kz');
            }
        }else {

            // Возвращаем ошибку, если токен не найден
            return redirect()->away('https://ais.kazetu.kz');
        }
    }

}
