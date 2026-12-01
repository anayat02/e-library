<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{config('app.name')}}</title>
    <link rel="icon" type="image/png" href="{{asset('backend/dist/img/metu.png')}}">
    <!-- Google Font: Poppins (более современный шрифт) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{asset('backend/plugins/fontawesome-free/css/all.min.css')}}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{asset('backend/dist/css/adminlte.min.css')}}">
    <link href="{{asset('backend/dist/css/style.css')}}" rel="stylesheet" />
</head>
<body>
<!-- Анимированный фон -->
<div class="bg-pattern" id="bgPattern"></div>

{{-- Переключатель языка --}}
<div style="position: absolute; top: 20px; right: 20px; z-index: 1000;">
    <div class="dropdown">
        <button class="btn btn-light dropdown-toggle" type="button" id="langDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 20px; padding: 6px 15px; font-size: 0.9rem;">
            <i class="fas fa-globe mr-1"></i>
            {{ app()->getLocale() == 'ru' ? 'РУС' : (app()->getLocale() == 'kz' ? 'ҚАЗ' : 'ENG') }}
        </button>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="langDropdown">
            <a class="dropdown-item {{ app()->getLocale() == 'kz' ? 'active' : '' }}" href="{{ route('change.language', ['lang' => 'kz']) }}">{{ __('student.kaz') }}</a>
            <a class="dropdown-item {{ app()->getLocale() == 'ru' ? 'active' : '' }}" href="{{ route('change.language', ['lang' => 'ru']) }}">{{ __('student.rus') }}</a>
            <a class="dropdown-item {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('change.language', ['lang' => 'en']) }}">{{ __('student.eng') }}</a>
        </div>
    </div>
</div>

<div class="login-page d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="login-box">
        <div class="login-card card card-outline">
            <div class="card-header text-center">
                <a href="" class="h1"><b>{{config('app.name')}}</b></a>
            </div>
            <div class="card-body p-4">
                <p class="login-box-msg">{{ __('student.login_prompt') }}</p>
                @if ($errors->any())
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="input-group mb-4">
                        <input class="form-control"
                               type="text"
                               name="Login"
                               value="{{ old('Login') }}"
                               autocomplete="off"
                               placeholder="{{ __('student.login_placeholder') }}"
                               required>
                    </div>
                    <div class="input-group mb-4">
                        <input class="form-control"
                               type="password"
                               name="Password"
                               autocomplete="off"
                               placeholder="{{ __('student.password_placeholder') }}"
                               required>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-block btn-lg">
                                {{ __('student.login_action') }} <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="{{asset('backend/plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('backend/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('backend/dist/js/adminlte.min.js')}}"></script>

<script>
    // Создание анимированного фона с "паутиной"
    document.addEventListener('DOMContentLoaded', function() {
        const bgPattern = document.getElementById('bgPattern');
        const colors = ['rgba(67, 97, 238, 0.1)', 'rgba(72, 149, 239, 0.1)', 'rgba(63, 55, 201, 0.1)'];

        for (let i = 0; i < 20; i++) {
            const line = document.createElement('div');
            line.className = 'line';

            // Случайные параметры
            const width = Math.random() * 300 + 100;
            const height = 1;
            const left = Math.random() * 100;
            const top = Math.random() * 100;
            const rotation = Math.random() * 360;
            const color = colors[Math.floor(Math.random() * colors.length)];
            const delay = Math.random() * 15;

            line.style.width = `${width}px`;
            line.style.height = `${height}px`;
            line.style.left = `${left}%`;
            line.style.top = `${top}%`;
            line.style.transform = `rotate(${rotation}deg)`;
            line.style.background = color;
            line.style.animationDelay = `${delay}s`;

            bgPattern.appendChild(line);
        }
    });
</script>
</body>
</html>
