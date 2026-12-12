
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

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-error">
        {{ session('error') }}
    </div>
@endif

{{-- Пошук --}}
<div class="music-search">
    <span>⌕</span>

    <input
        type="text"
        id="music-search-input"
        placeholder="Знайти композицію, альбом або виконавця..."
        autocomplete="off"
    >

    <button type="button" id="music-search-button">
        Знайти
    </button>
</div>

<div
    id="music-search-feedback"
    class="music-search-feedback"
    hidden
    aria-live="polite"
></div>

{{-- Музичні жанри --}}
<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Музичні жанри</h2>
            <p>Обери те, що хочеш послухати</p>
        </div>
    </div>

    <div class="music-genre-list">

        <button
            type="button"
            class="music-genre active"
            data-genre=""
        >
            Усі жанри
        </button>

        @foreach($genres as $genre)
            <button
                type="button"
                class="music-genre"
                data-genre="{{ $genre }}"
            >
                {{ $genre }}
            </button>
        @endforeach

    </div>
</div>

{{-- Популярні композиції --}}
<div class="music-section" id="catalog-tracks-section">

    <div class="section-heading">
        <div>
            <h2>Популярні композиції</h2>
            <p>Музика, яку зараз слухають</p>
        </div>

        <a href="/music" class="music-view-all">
            Увесь каталог →
        </a>
    </div>

    <div class="catalog-track-list">

        @foreach($tracks as $index => $track)

            <div
                class="catalog-track"
                data-genre="{{ $track['genre'] }}"
            >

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

                <div class="catalog-track-actions">

                    @auth
                        <form
                            action="{{ route('favorites.add', $track['id']) }}"
                            method="POST"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="catalog-favorite-button"
                                title="Додати в улюблене"
                            >
                                ♡
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="catalog-favorite-button"
                            title="Увійти, щоб додати в улюблене"
                        >
                            ♡
                        </a>
                    @endauth

                    <button
                        type="button"
                        class="catalog-play-button"
                        onclick="alert('Плеєр буде додано пізніше')"
                        title="Відтворити"
                    >
                        ▶
                    </button>

                </div>

            </div>

        @endforeach

    </div>
</div>

{{-- Популярні альбоми --}}
<div class="music-section" id="catalog-albums-section">

    <div class="section-heading">
        <div>
            <h2>Популярні альбоми</h2>
            <p>Добірка альбомів, які варто почути</p>
        </div>

        <a href="/albums" class="music-view-all">
            Усі альбоми →
        </a>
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

{{-- Популярні виконавці --}}
<div class="music-section" id="catalog-artists-section">

    <div class="section-heading">
        <div>
            <h2>Популярні виконавці</h2>
            <p>Відкривай творчість різних артистів</p>
        </div>

        <a href="/artists" class="music-view-all">
            Усі виконавці →
        </a>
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
    document.addEventListener('DOMContentLoaded', function () {

        const searchInput = document.getElementById('music-search-input');
        const searchButton = document.getElementById('music-search-button');
        const feedback = document.getElementById('music-search-feedback');

        const genreButtons = document.querySelectorAll('.music-genre');

        let selectedGenre = '';
        let selectedGenreName = '';

        // Нормалізація тексту для пошуку
        function normalize(value) {
            return String(value ?? '')
                .trim()
                .toLocaleLowerCase('uk-UA')
                .replace(/\s+/g, ' ');
        }

        // Фільтрація композицій, альбомів та виконавців
        function updateCatalog() {

            const query = normalize(searchInput.value);

            let trackCount = 0;
            let albumCount = 0;
            let artistCount = 0;

            // Композиції: пошук за назвою та жанром
            const tracks = document.querySelectorAll('.catalog-track');

            tracks.forEach(function (track) {

                const trackText = normalize(track.textContent);
                const trackGenre = normalize(track.dataset.genre);

                const matchesSearch =
                    query === '' || trackText.includes(query);

                const matchesGenre =
                    selectedGenre === '' || trackGenre === selectedGenre;

                const isVisible = matchesSearch && matchesGenre;

                track.style.display = isVisible ? '' : 'none';

                if (isVisible) {
                    trackCount++;
                }

            });

            // Альбоми: фільтруються за пошуковим запитом
            const albums = document.querySelectorAll('.music-album-card');

            albums.forEach(function (album) {

                const albumText = normalize(album.textContent);

                const isVisible =
                    query === '' || albumText.includes(query);

                album.style.display = isVisible ? '' : 'none';

                if (isVisible) {
                    albumCount++;
                }

            });

            // Виконавці: фільтруються за пошуковим запитом
            const artists = document.querySelectorAll('.music-artist-card');

            artists.forEach(function (artist) {

                const artistText = normalize(artist.textContent);

                const isVisible =
                    query === '' || artistText.includes(query);

                artist.style.display = isVisible ? '' : 'none';

                if (isVisible) {
                    artistCount++;
                }

            });

            // Приховування секцій, у яких немає результатів
            const tracksSection = document.getElementById('catalog-tracks-section');
            const albumsSection = document.getElementById('catalog-albums-section');
            const artistsSection = document.getElementById('catalog-artists-section');

            tracksSection.style.display =
                (query !== '' || selectedGenre !== '') && trackCount === 0
                    ? 'none'
                    : '';

            albumsSection.style.display =
                query !== '' && albumCount === 0 ? 'none' : '';

            artistsSection.style.display =
                query !== '' && artistCount === 0 ? 'none' : '';

            // Повідомлення про результати
            if (query === '' && selectedGenre === '') {
                feedback.hidden = true;
                feedback.textContent = '';
                return;
            }

            feedback.hidden = false;

            if (query === '' && selectedGenre !== '') {

                feedback.textContent = trackCount > 0
                    ? 'Жанр «' + selectedGenreName +
                      '». Знайдено композицій: ' + trackCount + '.'
                    : 'У жанрі «' + selectedGenreName +
                      '» поки немає композицій.';

            } else if (selectedGenre !== '') {

                feedback.textContent =
                    'За запитом «' + searchInput.value.trim() +
                    '» у жанрі «' + selectedGenreName +
                    '» знайдено композицій: ' + trackCount + '.';

            } else {

                const totalResults = trackCount + albumCount + artistCount;

                feedback.textContent = totalResults > 0
                    ? 'Знайдено результатів: ' + totalResults +
                      '. Композицій: ' + trackCount +
                      ', альбомів: ' + albumCount +
                      ', виконавців: ' + artistCount + '.'
                    : 'Нічого не знайдено. Спробуй інший запит.';

            }

        }

        // Вибір жанру
        genreButtons.forEach(function (button) {

            button.addEventListener('click', function () {

                genreButtons.forEach(function (genreButton) {
                    genreButton.classList.remove('active');
                });

                button.classList.add('active');

                selectedGenre = normalize(button.dataset.genre);
                selectedGenreName = button.textContent.trim();

                updateCatalog();

            });

        });

        // Пошук за кнопкою
        searchButton.addEventListener('click', updateCatalog);

        // Пошук під час введення
        searchInput.addEventListener('input', updateCatalog);

        // Пошук через Enter
        searchInput.addEventListener('keydown', function (event) {

            if (event.key === 'Enter') {
                updateCatalog();
            }

        });

    });
</script>

@endsection
