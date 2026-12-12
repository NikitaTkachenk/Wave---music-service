
@extends('layouts.app')

@section('title', 'WAVE - Головна')

@section('content')

    <div class="topbar">
        <div>
            <h1>Доброго дня!</h1>
            <p>Знайди музику під свій настрій</p>
        </div>

        <input
            type="text"
            class="search"
            placeholder="Пошук музики, виконавців..."
        >
    </div>

    <section class="hero">
        <small>ПЛЕЙЛИСТ ТИЖНЯ</small>

        <h2>Музика для гарного настрою</h2>

        <a href="/music" class="hero-button">
            ▶ Слухати
        </a>
    </section>

    <section>

        <div class="section-header">
            <h2>Популярні композиції</h2>

            <a href="/music">Увесь каталог →</a>
        </div>

        <div class="track-list">

            @forelse ($tracks as $track)

                <div class="track-card">

                    <div class="track-cover"></div>

                    <div class="track-info">
                        <div>
                            <h3>{{ $track->title }}</h3>

                            <p>
                                {{ $track->artist->name ?? 'Невідомий виконавець' }}
                            </p>
                        </div>

                        <a href="/music/{{ $track->id }}" class="play-button">
                            ▶
                        </a>
                    </div>

                </div>

            @empty

                <p>Поки що композицій немає.</p>

            @endforelse

        </div>

    </section>

    <section>

        <div class="section-header">
            <h2>Підібрано для вас</h2>
        </div>

        <div class="recommendation">
            <p>На основі ваших уподобань та прослуховувань</p>

            <small>
                Персональні добірки оновлюються автоматично
            </small>
        </div>

    </section>

@endsection
