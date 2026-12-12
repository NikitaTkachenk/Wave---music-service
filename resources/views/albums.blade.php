
@extends('layouts.app')

@section('title', 'Альбоми | WAVE')

@section('content')

<div class="page-header">
    <div>
        <p class="page-subtitle">МУЗИЧНА БІБЛІОТЕКА WAVE</p>
        <h1>Альбоми</h1>
        <p class="page-description">
            Переглядай альбоми різних виконавців та знаходь нову музику.
        </p>
    </div>
</div>

<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Усі альбоми</h2>
            <p>Знайдено {{ count($albums) }} альбомів</p>
        </div>
    </div>

    <div class="music-album-grid">

        @forelse($albums as $album)
            <div class="music-album-card">

                <img
                    src="{{ $album['cover'] }}"
                    alt="{{ $album['title'] }}"
                >

                <h3>{{ $album['title'] }}</h3>

                <p>{{ $album['artist'] }}</p>

                <span>{{ $album['year'] }}</span>

            </div>
        @empty
            <p>Альбоми поки що відсутні.</p>
        @endforelse

    </div>
</div>

@endsection
