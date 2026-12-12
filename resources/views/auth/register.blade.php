
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Реєстрація | WAVE</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-body">

<div class="auth-container">
    <a href="/" class="auth-logo">WAVE<span>.</span></a>

    <div class="auth-card">
        <div class="auth-heading">
            <h1>Створити акаунт</h1>
            <p>Приєднуйтеся до музичного світу WAVE</p>
        </div>

        @if ($errors->any())
            <div class="auth-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="auth-form-group">
                <label for="name">Ім'я користувача</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Ваше ім'я"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name"
                >
            </div>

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
                    placeholder="Створіть пароль"
                    required
                    minlength="8"
                    autocomplete="new-password"
                >
            </div>

            <div class="auth-form-group">
                <label for="password_confirmation">Підтвердження пароля</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Повторіть пароль"
                    required
                    minlength="8"
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="auth-submit">
                Зареєструватися
            </button>
        </form>

        <div class="auth-divider">
            <span>або</span>
        </div>

        <p class="auth-footer">
            Уже маєте обліковий запис?
            <a href="{{ route('login') }}">Увійти</a>
        </p>
    </div>

    <a href="/" class="auth-back">← Повернутися на головну</a>
</div>

</body>
</html>
