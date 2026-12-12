
@extends('layouts.app')

@section('title', 'Мій профіль | WAVE')

@section('content')

<div class="profile-page">

    <div class="profile-page-header">
        <div>
            <p class="page-subtitle">ОСОБИСТИЙ КАБІНЕТ</p>
            <h1>Мій профіль</h1>
            <p class="profile-page-description">
                Керуйте своїм обліковим записом у WAVE.
            </p>
        </div>
    </div>

    @if (session('success'))
        <div class="profile-alert profile-alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="profile-main-card">

        <div class="profile-cover"></div>

        <div class="profile-user-info">

            <div class="profile-large-avatar">
                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="profile-user-details">
                <h2>{{ auth()->user()->name }}</h2>
                <p>{{ auth()->user()->email }}</p>
            </div>

            <div class="profile-status">
                <span></span>
                Активний акаунт
            </div>

        </div>

        <div class="profile-divider"></div>

        <div class="profile-details-section">

            <h3>Інформація про акаунт</h3>

            <div class="profile-details-grid">

                <div class="profile-detail-item">
                    <span class="profile-detail-icon">♙</span>
                    <div>
                        <small>Ім'я користувача</small>
                        <strong>{{ auth()->user()->name }}</strong>
                    </div>
                </div>

                <div class="profile-detail-item">
                    <span class="profile-detail-icon">✉</span>
                    <div>
                        <small>Електронна пошта</small>
                        <strong>{{ auth()->user()->email }}</strong>
                    </div>
                </div>

                <div class="profile-detail-item">
                    <span class="profile-detail-icon">▦</span>
                    <div>
                        <small>Дата реєстрації</small>
                        <strong>
                            {{ auth()->user()->created_at
                                ? auth()->user()->created_at->format('d.m.Y')
                                : 'Не вказано' }}
                        </strong>
                    </div>
                </div>

                <div class="profile-detail-item">
                    <span class="profile-detail-icon">♫</span>
                    <div>
                        <small>Музичний сервіс</small>
                        <strong>WAVE</strong>
                    </div>
                </div>

            </div>

        </div>

        <div class="profile-divider"></div>

        <div class="profile-actions">
            <a href="/" class="profile-back-button">
                Повернутися до музики
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="profile-exit-button">
                    Вийти з акаунта
                </button>
            </form>
        </div>

    </div>

    <div class="profile-info-card">
        <div class="profile-info-icon">♫</div>
        <div>
            <h3>Твоя музика. Твій простір.</h3>
            <p>
                Створюй плейлисти, зберігай улюблені композиції
                та відкривай для себе нову музику разом із WAVE.
            </p>
        </div>
    </div>

</div>

@endsection
