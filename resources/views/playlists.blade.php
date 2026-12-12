
@extends('layouts.app')

@section('title', 'Мої плейлисти | WAVE')

@section('content')

<div class="page-header">
    <div>
        <p class="page-subtitle">ТВОЯ МУЗИЧНА КОЛЕКЦІЯ</p>
        <h1>Мої плейлисти</h1>
        <p class="page-description">
            Збирай улюблені композиції в окремі добірки.
        </p>
    </div>
</div>

<div class="playlist-featured">
    <div>
        <p class="page-subtitle">ТВОЯ БІБЛІОТЕКА</p>
        <h2>Моя музика</h2>
        <p>Усі твої плейлисти в одному місці.</p>
        <span>{{ count($playlists) }} плейлистів</span>
    </div>
</div>

<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Створені плейлисти</h2>
            <p>Твої музичні добірки</p>
        </div>
    </div>

    <div class="playlist-grid">

        @forelse($playlists as $playlist)
            <div class="playlist-card">

                <div class="playlist-card-cover">
                    <img
                        src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=500"
                        alt="{{ $playlist['name'] }}"
                    >
                </div>

                <h3>{{ $playlist['name'] }}</h3>

                <p>{{ $playlist['description'] }}</p>

                <span>
                    {{ count($playlist['track_list']) }} композицій
                </span>

                <div class="playlist-card-tracks">
                    @foreach($playlist['track_list'] as $track)
                        <p>
                            {{ $track['title'] }} · {{ $track['artist'] }}
                        </p>
                    @endforeach
                </div>

            </div>
        @empty
            <p>Поки що немає створених плейлистів.</p>
        @endforelse

    </div>
</div>

@endsection
