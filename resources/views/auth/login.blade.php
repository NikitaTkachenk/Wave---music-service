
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

        @if (session('success'))
            <div class="auth-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="auth-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="auth-form-group">
                <label for="email">Електронна пошта</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="example@gmail.com"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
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
                    autocomplete="current-password"
                >
            </div>

            <div class="auth-options">
                <label class="auth-checkbox">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <span>Запам'ятати мене</span>
                </label>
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
