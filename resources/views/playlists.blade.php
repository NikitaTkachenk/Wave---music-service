
@extends('layouts.app')

@section('title', 'Мої плейлисти | WAVE')

@section('content')

<div class="page-header">
    <div>
        <p class="page-subtitle">ТВОЯ МУЗИЧНА КОЛЕКЦІЯ</p>
        <h1>Мої плейлисти</h1>
        <p class="page-description">
            Створюй власні добірки та збирай улюблену музику.
        </p>
    </div>
</div>

{{-- Повідомлення --}}
@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- Створення плейлиста --}}
<div class="playlist-create-card">
    <div class="playlist-create-info">
        <p class="page-subtitle">ТВОЯ БІБЛІОТЕКА</p>
        <h2>Створи новий плейлист</h2>
        <p>Об'єднуй композиції за настроєм, жанром або власним смаком.</p>
    </div>

    <form action="{{ route('playlists.store') }}" method="POST"
          class="playlist-create-form">
        @csrf

        <input
            type="text"
            name="name"
            placeholder="Назва плейлиста"
            value="{{ old('name') }}"
            maxlength="100"
            required
        >

        <textarea
            name="description"
            placeholder="Опис плейлиста (необов'язково)"
            maxlength="500"
            rows="3"
        >{{ old('description') }}</textarea>

        <button type="submit" class="btn-primary">
            + Створити плейлист
        </button>
    </form>
</div>

{{-- Список плейлистів --}}
<div class="music-section">

    <div class="section-heading">
        <div>
            <h2>Створені плейлисти</h2>
            <p>Твої музичні добірки</p>
        </div>

        <span class="playlist-count">
            {{ $playlists->count() }} плейлистів
        </span>
    </div>

    <div class="playlist-grid">

        @forelse($playlists as $playlist)

            <div class="playlist-card">

                <div class="playlist-card-cover">
                    <img
                        src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=500"
                        alt="{{ $playlist->name }}"
                    >
                    <span class="playlist-cover-icon">♫</span>
                </div>

                <div class="playlist-card-content">

                    <h3>{{ $playlist->name }}</h3>

                    <p class="playlist-description">
                        {{ $playlist->description ?: 'Твоя персональна музична добірка.' }}
                    </p>

                    <span class="playlist-track-count">
                        {{ $playlist->tracks->count() }} композицій
                    </span>

                    {{-- Композиції --}}
                    <div class="playlist-card-tracks">

                        @forelse($playlist->tracks->take(3) as $track)
                            <p>
                                {{ $track->title }}
                                <span>
                                    · {{ $track->artist->name ?? 'Невідомий виконавець' }}
                                </span>
                            </p>
                        @empty
                            <p class="empty-tracks">
                                У плейлисті поки немає композицій.
                            </p>
                        @endforelse

                        @if($playlist->tracks->count() > 3)
                            <p class="more-tracks">
                                Ще {{ $playlist->tracks->count() - 3 }} композицій...
                            </p>
                        @endif

                    </div>

                    {{-- Дії --}}
                    <div class="playlist-card-actions">

                        <a
                            href="{{ route('playlists.show', $playlist) }}"
                            class="btn-primary"
                        >
                            Відкрити
                        </a>

                        <form
                            action="{{ route('playlists.destroy', $playlist) }}"
                            method="POST"
                            onsubmit="return confirm('Видалити цей плейлист?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete">
                                Видалити
                            </button>
                        </form>

                    </div>

                </div>
            </div>

        @empty

            <div class="playlist-empty">
                <div class="playlist-empty-icon">♫</div>
                <h3>Поки що немає плейлистів</h3>
                <p>
                    Створи свій перший плейлист і збери у ньому улюблені композиції.
                </p>
            </div>

        @endforelse

    </div>
</div>

@endsection
