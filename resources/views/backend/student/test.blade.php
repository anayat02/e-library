<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Доступ к библиотеке</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 1.5rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); text-align: center; max-width: 400px; width: 90%; }
        .icon-circle { width: 80px; height: 80px; background: #ebf5ff; color: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; }
        h1 { font-size: 1.5rem; color: #1f2937; margin-bottom: 0.5rem; }
        p { color: #6b7280; line-height: 1.5; margin-bottom: 2rem; }
        .btn { background: #3b82f6; color: white; border: none; padding: 0.8rem 2rem; border-radius: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.2s; width: 100%; font-size: 1rem; }
        .btn:hover { background: #2563eb; transform: translateY(-1px); }
        .btn:disabled { background: #9ca3af; cursor: not-allowed; }
        .error-msg { background: #fee2e2; color: #dc2626; padding: 0.75rem; border-radius: 0.5rem; margin-top: 1rem; font-size: 0.9rem; display: none; }
        .loader { border: 3px solid #f3f3f3; border-top: 3px solid #3b82f6; border-radius: 50%; width: 20px; height: 20px; animation: spin 1s linear infinite; display: inline-block; vertical-align: middle; margin-right: 10px; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>

<div class="card">
    <div class="icon-circle">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
    </div>

    <h1>Где вы находитесь?</h1>
    <p>Для доступа к фондам библиотеки нам нужно убедиться, что вы находитесь в здании. Это займет всего секунду.</p>

    <button id="get-location" class="btn">Подтвердить присутствие</button>

    <div id="error-box" class="error-msg">
        @if(isset($error)) {{ $error }} @endif
    </div>
</div>

<script>
    const btn = document.getElementById('get-location');
    const errorBox = document.getElementById('error-box');

    @if(isset($error)) errorBox.style.display = 'block'; @endif

    btn.addEventListener('click', function() {
        btn.disabled = true;
        btn.innerHTML = '<span class="loader"></span> Проверяем...';
        errorBox.style.display = 'none';

        navigator.geolocation.getCurrentPosition(
            (position) => {
                fetch('/set-location', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    })
                }).then(res => {
                    if (res.ok) window.location.reload();
                    else throw new Error('Ошибка сервера');
                }).catch(err => {
                    showError("Ошибка связи с сервером.");
                });
            },
            (error) => {
                btn.disabled = false;
                btn.innerText = 'Подтвердить присутствие';
                if (error.code === 1) showError("Пожалуйста, разрешите доступ к геопозиции в настройках браузера.");
                else showError("Не удалось определить местоположение.");
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });

    function showError(text) {
        errorBox.textContent = text;
        errorBox.style.display = 'block';
    }
</script>

</body>
</html>