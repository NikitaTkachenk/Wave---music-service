<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>{{ $track->title }}</title>
</head>
<body>

    <h1>{{ $track->title }}</h1>

    <p>Виконавець: {{ $track->artist->name }}</p>

    @if ($track->album)
        <p>Альбом: {{ $track->album->title }}</p>
    @endif

    <p>Тривалість: {{ $track->duration ?? 'Невідома' }} секунд</p>

    <h3>Жанри:</h3>

    @foreach ($track->genres as $genre)
        <p>{{ $genre->name }}</p>
    @endforeach

    <a href="/music">Повернутися до каталогу</a>

</body>
</html>