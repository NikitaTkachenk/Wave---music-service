
@extends('layouts.app')

@section('title', 'Улюблене | WAVE')

@section('content')

<div class="favorites-banner">
    <div>
        <p class="page-subtitle">ТВОЯ МУЗИКА</p>
        <h1>Улюблене</h1>
        <p>Усі композиції, які ти додав до своєї колекції.</p>
    </div>

    <div>
        <h2>{{ count($tracks) }}</h2>
        <span>композицій</span>
    </div>
</div>

<div class="favorites-toolbar">
    <h2>Мої улюблені композиції</h2>
    <span>{{ count($tracks) }} треків</span>
</div>

<div class="favorites-table">

    @forelse($tracks as $index => $track)
        <div class="favorite-track">

            <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>

            <img
                src="https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=120"
                alt="{{ $track['title'] }}"
            >

            <div>
                <h3>{{ $track['title'] }}</h3>
                <p>{{ $track['artist'] }}</p>
            </div>

            <span>{{ $track['album'] }}</span>
            <span>{{ $track['duration'] }}</span>

            <button onclick="alert('Плеєр буде додано пізніше')">
                ▶
            </button>

        </div>
    @empty
        <p>У списку поки немає улюблених композицій.</p>
    @endforelse

</div>

@endsection
