
@extends('layouts.app')

@section('title', 'Улюблене | WAVE')

@section('content')

<div class="page-header">
    <div>
        <p class="page-subtitle">ТВОЯ МУЗИЧНА КОЛЕКЦІЯ</p>
        <h1>Улюблене</h1>
        <p class="page-description">
            Композиції, які ти зберіг для себе.
        </p>
    </div>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="music-section">

    <div class="section-heading">
        <div>
            <h2>Улюблені композиції</h2>
            <p>Твоя персональна добірка музики</p>
        </div>

        <span class="playlist-count">
            {{ $tracks->count() }} композицій
        </span>
    </div>

    <div class="favorite-list">

        @forelse($tracks as $track)

            <div class="favorite-track">

                <div class="favorite-track-info">
                    <div class="favorite-track-icon">♫</div>

                    <div>
                        <h3>{{ $track->title }}</h3>

                        <p>
                            {{ $track->artist->name ?? 'Невідомий виконавець' }}
                            @if($track->album)
                                · {{ $track->album->title }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="favorite-track-genres">
                    @foreach($track->genres as $genre)
                        <span>{{ $genre->name }}</span>
                    @endforeach
                </div>

                <span class="favorite-duration">
                    @if($track->duration)
                        {{ gmdate('i:s', $track->duration) }}
                    @else
                        --:--
                    @endif
                </span>

                <form
                    action="{{ route('favorites.remove', $track) }}"
                    method="POST"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="favorite-remove"
                        title="Видалити з улюбленого"
                    >
                        ♥
                    </button>
                </form>

            </div>

        @empty

            <div class="favorite-empty">
                <div>♡</div>
                <h3>Тут поки що порожньо</h3>
                <p>
                    Додавай композиції до улюбленого,
                    щоб вони з'являлися в цій добірці.
                </p>

                <a href="{{ url('/music') }}" class="btn-primary">
                    Перейти до каталогу
                </a>
            </div>

        @endforelse

    </div>

</div>

@endsection