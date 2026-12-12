
@extends('layouts.app')

@section('title', 'Рекомендації | WAVE')

@section('content')

<div class="recommendation-hero">
    <p class="page-subtitle">WAVE ДЛЯ ТЕБЕ</p>
    <h1>Твої рекомендації</h1>
    <p>Добірка музики, яку варто додати до своєї бібліотеки.</p>
</div>

<!-- Рекомендовані композиції -->

<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Можливо, тобі сподобається</h2>
            <p>Рекомендовані композиції</p>
        </div>
    </div>

    <div class="catalog-track-list">

        @foreach($tracks as $index => $track)
            <div class="catalog-track">

                <span class="catalog-track-number">
                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                </span>

                <img
                    src="https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=120"
                    alt="{{ $track['title'] }}"
                >

                <div class="catalog-track-info">
                    <h3>{{ $track['title'] }}</h3>
                    <p>{{ $track['artist'] }}</p>
                </div>

                <span class="catalog-track-album">
                    {{ $track['album'] }}
                </span>

                <span class="catalog-track-genre">
                    {{ $track['genre'] }}
                </span>

                <span class="catalog-track-duration">
                    {{ $track['duration'] }}
                </span>

                <button onclick="alert('Плеєр буде додано пізніше')">
                    ▶
                </button>

            </div>
        @endforeach

    </div>
</div>

<!-- Рекомендовані альбоми -->

<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Альбоми для тебе</h2>
            <p>Відкрий для себе нові релізи</p>
        </div>
    </div>

    <div class="music-album-grid">

        @foreach($albums as $album)
            <div class="recommendation-album-card">
                <img src="{{ $album['cover'] }}" alt="{{ $album['title'] }}">
                <h3>{{ $album['title'] }}</h3>
                <p>{{ $album['artist'] }}</p>
                <span>{{ $album['year'] }}</span>
            </div>
        @endforeach

    </div>
</div>

<!-- Рекомендовані виконавці -->

<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Виконавці, які можуть сподобатися</h2>
            <p>Знайомся з новими артистами</p>
        </div>
    </div>

    <div class="music-artist-grid">

        @foreach($artists as $artist)
            <div class="recommendation-artist-card">
                <img src="{{ $artist['image'] }}" alt="{{ $artist['name'] }}">
                <h3>{{ $artist['name'] }}</h3>
                <p>{{ $artist['genre'] }}</p>
            </div>
        @endforeach

    </div>
</div>

<!-- Жанри -->

<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Популярні жанри</h2>
            <p>Музичні напрямки для пошуку</p>
        </div>
    </div>

    <div class="recommendation-genre-grid">
        @foreach($genres as $genre)
            <div class="genre-card">
                <h3>{{ $genre }}</h3>
            </div>
        @endforeach
    </div>
</div>

@endsection
