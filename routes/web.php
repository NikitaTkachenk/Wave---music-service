
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MusicController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\PlaylistController;

// Головна сторінка
Route::get('/', [HomeController::class, 'index']);

// Музичний каталог
Route::get('/music', [MusicController::class, 'index']);
Route::get('/music/{id}', [MusicController::class, 'show']);

// Мої плейлисти
Route::get('/playlists', [PlaylistController::class, 'index'])
    ->name('playlists.index');

Route::post('/playlists', [PlaylistController::class, 'store'])
    ->name('playlists.store');

Route::get('/playlists/{playlist}', [PlaylistController::class, 'show'])
    ->name('playlists.show');

Route::post('/playlists/{playlist}/tracks', [PlaylistController::class, 'addTrack'])
    ->name('playlists.tracks.add');

Route::delete('/playlists/{playlist}/tracks/{track}', [PlaylistController::class, 'removeTrack'])
    ->name('playlists.tracks.remove');

Route::delete('/playlists/{playlist}', [PlaylistController::class, 'destroy'])
    ->name('playlists.destroy');

// Улюблене
Route::get('/favorites', [MusicController::class, 'favorites']);

// Рекомендації
Route::get('/recommendations', [MusicController::class, 'recommendations']);

// Виконавці
Route::get('/artists', [ArtistController::class, 'index']);

// Альбоми
Route::get('/albums', [AlbumController::class, 'index']);

// Профіль
Route::get('/profile', function () {
    return view('profile');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
