
@extends('layouts.app')
@section('title', 'Музичний каталог | WAVE')
@section('content')

<div class="page-header">
    <div>
        <p class="page-subtitle">ТВОЯ МУЗИЧНА БІБЛІОТЕКА</p>
        <h1>Музичний каталог</h1>
        <p class="page-description">
            Знаходь нову музику, альбоми та улюблених виконавців.
        </p>
    </div>
</div>

<div class="music-search">
    <span>⌕</span>
    <input type="text" placeholder="Знайти композицію, альбом або виконавця...">
    <button onclick="alert('Пошук буде реалізовано пізніше')">Знайти</button>
</div>

<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Музичні жанри</h2>
            <p>Обери те, що хочеш послухати</p>
        </div>
    </div>

    <div class="music-genre-list">
        <button class="music-genre active" onclick="selectMusicGenre(this)">
            Усі жанри
        </button>

        @foreach($genres as $genre)
            <button class="music-genre" onclick="selectMusicGenre(this)">
                {{ $genre }}
            </button>
        @endforeach
    </div>
</div>

<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Популярні композиції</h2>
            <p>Музика, яку зараз слухають</p>
        </div>

        <a href="/music" class="music-view-all">Увесь каталог →</a>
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

<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Популярні альбоми</h2>
            <p>Добірка альбомів, які варто почути</p>
        </div>

        <a href="/albums" class="music-view-all">Усі альбоми →</a>
    </div>

    <div class="music-album-grid">

        @foreach($albums as $album)
            <div class="music-album-card">

                <img
                    src="{{ $album['cover'] }}"
                    alt="{{ $album['title'] }}"
                >

                <h3>{{ $album['title'] }}</h3>
                <p>{{ $album['artist'] }}</p>
                <span>{{ $album['year'] }}</span>

            </div>
        @endforeach

    </div>
</div>

<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Популярні виконавці</h2>
            <p>Відкривай творчість різних артистів</p>
        </div>

        <a href="/artists" class="music-view-all">Усі виконавці →</a>
    </div>

    <div class="music-artist-grid">

        @foreach($artists as $artist)
            <div class="music-artist-card">

                <img
                    src="{{ $artist['image'] }}"
                    alt="{{ $artist['name'] }}"
                >

                <h3>{{ $artist['name'] }}</h3>
                <p>{{ $artist['genre'] }}</p>

            </div>
        @endforeach

    </div>
</div>

<script>
    function selectMusicGenre(button) {
        document.querySelectorAll('.music-genre').forEach(function (genre) {
            genre.classList.remove('active');
        });

        button.classList.add('active');
    }
</script>

@endsection
