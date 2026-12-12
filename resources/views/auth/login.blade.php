
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вхід | WAVE</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-body">

<div class="auth-container">
    <a href="/" class="auth-logo">WAVE<span>.</span></a>

    <div class="auth-card">
        <div class="auth-heading">
            <h1>З поверненням!</h1>
            <p>Увійдіть до свого облікового запису</p>
        </div>

        <form action="#" method="POST" onsubmit="return false;">
            @csrf

            <div class="auth-form-group">
                <label for="email">Електронна пошта</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="example@gmail.com"
                    required
                >
            </div>

            <div class="auth-form-group">
                <label for="password">Пароль</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Введіть пароль"
                    required
                >
            </div>

            <div class="auth-options">
                <label class="auth-checkbox">
                    <input type="checkbox" name="remember">
                    <span>Запам'ятати мене</span>
                </label>

                <a href="#" class="auth-link">Забули пароль?</a>
            </div>

            <button type="submit" class="auth-submit">
                Увійти
            </button>
        </form>

        <div class="auth-divider">
            <span>або</span>
        </div>

        <p class="auth-footer">
            Ще не маєте облікового запису?
            <a href="{{ route('register') }}">Зареєструватися</a>
        </p>
    </div>

    <a href="/" class="auth-back">← Повернутися на головну</a>
</div>

</body>
</html>
