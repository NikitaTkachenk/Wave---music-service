
@extends('layouts.app')

@section('title', $playlist->name . ' | WAVE')

@section('content')

<div class="page-header">
    <div>
        <p class="page-subtitle">ТВОЯ МУЗИЧНА КОЛЕКЦІЯ</p>
        <h1>{{ $playlist->name }}</h1>
        <p class="page-description">
            {{ $playlist->description ?? 'Твій персональний плейлист.' }}
        </p>
    </div>

    <a href="{{ route('playlists.index') }}" class="btn-secondary">
        ← Назад до плейлистів
    </a>
</div>

<div class="music-section">

    <div class="section-heading">
        <div>
            <h2>Композиції плейлиста</h2>
            <p>{{ $playlist->tracks->count() }} композицій</p>
        </div>
    </div>

    @forelse($playlist->tracks as $track)
        <div class="track-row">
            <div class="track-info">
                <h3>{{ $track->title }}</h3>
                <p>{{ $track->artist->name ?? 'Невідомий виконавець' }}</p>
            </div>

            <span>
                @if($track->duration)
                    {{ gmdate('i:s', $track->duration) }}
                @else
                    --:--
                @endif
            </span>

            <form
                action="{{ route('playlists.tracks.remove', [$playlist, $track]) }}"
                method="POST"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="btn-delete">
                    Видалити
                </button>
            </form>
        </div>
    @empty
        <p>У цьому плейлисті поки немає композицій.</p>
    @endforelse

</div>

<div class="music-section">
    <div class="section-heading">
        <div>
            <h2>Додати композицію</h2>
            <p>Обери музику зі своєї бібліотеки.</p>
        </div>
    </div>

    @forelse($availableTracks as $track)
        <div class="track-row">
            <div class="track-info">
                <h3>{{ $track->title }}</h3>
                <p>{{ $track->artist->name ?? 'Невідомий виконавець' }}</p>
            </div>

            <form
                action="{{ route('playlists.tracks.add', $playlist) }}"
                method="POST"
            >
                @csrf

                <input
                    type="hidden"
                    name="track_id"
                    value="{{ $track->id }}"
                >

                <button type="submit" class="btn-primary">
                    + Додати
                </button>
            </form>
        </div>
    @empty
        <p>Усі доступні композиції вже додані.</p>
    @endforelse
</div>

@endsection
