
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'WAVE')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

    <aside class="sidebar">

        <a href="/" class="logo">♫ WAVE</a>

        <div class="menu-title">МЕНЮ</div>

        <nav class="menu">

            <a href="/"
               class="{{ request()->is('/') ? 'active' : '' }}">
                <span>●</span> Головна
            </a>

            <a href="/music"
               class="{{ request()->is('music*') ? 'active' : '' }}">
                <span>○</span> Музичний каталог
            </a>

            <a href="{{ route('playlists.index') }}"
               class="{{ request()->is('playlists*') ? 'active' : '' }}">
                <span>○</span> Мої плейлисти
            </a>

            <a href="/favorites"
               class="{{ request()->is('favorites*') ? 'active' : '' }}">
                <span>○</span> Улюблене
            </a>

            <a href="/recommendations"
               class="{{ request()->is('recommendations*') ? 'active' : '' }}">
                <span>○</span> Рекомендації
            </a>

        </nav>

        <div class="sidebar-section">

            <div class="menu-title">МОЯ МУЗИКА</div>

            <nav class="menu">

                <a href="{{ route('playlists.index') }}">
                    ＋ Створити плейлист
                </a>

                <a href="/favorites">
                    ♡ Улюблені треки
                </a>

                <a href="/albums"
                   class="{{ request()->is('albums*') ? 'active' : '' }}">
                    ○ Альбоми
                </a>

                <a href="/artists"
                   class="{{ request()->is('artists*') ? 'active' : '' }}">
                    ○ Виконавці
                </a>

            </nav>

        </div>

        {{-- Блок користувача --}}
        @auth
            <details class="profile-dropdown">
                <summary class="profile">
                    <div class="profile-avatar">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="profile-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>Мій акаунт</small>
                    </div>

                    <span class="profile-arrow">⌃</span>
                </summary>

                <div class="profile-dropdown-content">
                    <a href="{{ route('profile') }}" class="profile-menu-link">
                        Мій профіль
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="profile-logout-button">
                            Вийти з акаунта
                        </button>
                    </form>
                </div>
            </details>
        @else
            <details class="profile-dropdown">
                <summary class="profile">
                    <div class="profile-avatar">?</div>

                    <div class="profile-info">
                        <strong>Мій профіль</strong>
                        <small>Гість</small>
                    </div>

                    <span class="profile-arrow">⌃</span>
                </summary>

                <div class="profile-dropdown-content">
                    <h3>Вітаємо у WAVE!</h3>
                    <p>Увійдіть, щоб користуватися всіма можливостями музичного сервісу.</p>

                    <a href="{{ route('login') }}" class="profile-login-button">
                        Увійти
                    </a>

                    <div class="profile-register">
                        Ще не маєте акаунта?
                        <a href="{{ route('register') }}">Зареєструватися</a>
                    </div>
                </div>
            </details>
        @endauth

    </aside>

    <main class="main-content">
        @yield('content')
    </main>

</div>

</body>
</html>
