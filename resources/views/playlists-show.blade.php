
@extends('layouts.app')

@section('title', 'WAVE - ' . $playlist->name)

@section('content')

<div class="page-heading">
    <div>
        <h1>{{ $playlist->name }}</h1>
        <p>{{ $playlist->description ?? 'Мій музичний плейлист' }}</p>
    </div>

    <a href="/playlists" class="primary-button">
        ← Мої плейлисти
    </a>
</div>

<div class="catalog-banner">
    <div>
        <small>МІЙ ПЛЕЙЛИСТ</small>
        <h2>{{ $playlist->name }}</h2>
        <p>{{ $playlist->tracks->count() }} композицій</p>
    </div>
</div>

@if (session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

<div class="section-header">
    <h2>Композиції плейлиста</h2>
</div>

<div class="playlist-track-list">

    @forelse ($playlist->tracks as $track)

        <div class="playlist-track">

            <div class="mini-cover">♫</div>

            <div class="playlist-track-info">
                <h3>{{ $track->title }}</h3>
                <p>{{ $track->artist->name ?? 'Невідомий виконавець' }}</p>
            </div>

            <a href="/music/{{ $track->id }}" class="play-button">
                ▶
            </a>

            <form
                action="{{ route('playlists.tracks.remove', [$playlist, $track]) }}"
                method="POST"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="delete-button">
                    Видалити
                </button>
            </form>

        </div>

    @empty

        <div class="empty-state">
            <h3>У плейлисті ще немає композицій</h3>
            <p>Додай музику зі свого каталогу.</p>
        </div>

    @endforelse

</div>

<div class="section-header">
    <h2>Додати композицію</h2>
</div>

<div class="playlist-form">

    <form
        action="{{ route('playlists.tracks.add', $playlist) }}"
        method="POST"
    >
        @csrf

        <label>Вибери композицію</label>

        <select name="track_id" required>
            <option value="">Оберіть композицію</option>

            @foreach ($availableTracks as $track)
                <option value="{{ $track->id }}">
                    {{ $track->title }} -
                    {{ $track->artist->name ?? 'Невідомий виконавець' }}
                </option>
            @endforeach

        </select>

        @error('track_id')
            <p class="form-error">{{ $message }}</p>
        @enderror

        <button type="submit" class="primary-button">
            ＋ Додати композицію
        </button>

    </form>

</div>

@endsection
