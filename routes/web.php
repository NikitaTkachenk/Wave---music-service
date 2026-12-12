
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MusicController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\AuthController;


// Головна сторінка
Route::get('/', [HomeController::class, 'index']);

// Авторизація та реєстрація
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

// Вихід з акаунта
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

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
})->middleware('auth')->name('profile');

// Авторизація та реєстрація
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

// Сторінки авторизованого користувача
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/favorites', [MusicController::class, 'favorites'])
        ->name('favorites.index');

    Route::post('/favorites/{track}', [MusicController::class, 'addFavorite'])
        ->name('favorites.add');

    Route::delete('/favorites/{track}', [MusicController::class, 'removeFavorite'])
        ->name('favorites.remove');
});
