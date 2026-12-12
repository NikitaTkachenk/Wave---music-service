
@extends('layouts.app')

@section('title', 'Виконавці | WAVE')

@section('content')

<div class="page-header">
    <div>
        <p class="page-subtitle">ВІДКРИВАЙ НОВУ МУЗИКУ</p>
        <h1>Виконавці</h1>
        <p class="page-description">
            Знайомся з музикантами та відкривай їхню творчість.
        </p>
    </div>
</div>

<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Усі виконавці</h2>
            <p>Знайдено {{ count($artists) }} виконавців</p>
        </div>
    </div>

    <div class="music-artist-grid">

        @forelse($artists as $artist)
            <div class="music-artist-card">

                <img
                    src="{{ $artist['image'] }}"
                    alt="{{ $artist['name'] }}"
                >

                <h3>{{ $artist['name'] }}</h3>

                <p>{{ $artist['genre'] }}</p>

            </div>
        @empty
            <p>Виконавці поки що відсутні.</p>
        @endforelse

    </div>
</div>

@endsection
