<?php

namespace App\Http\Controllers;

use App\Models\Track;

class MusicController extends Controller
{
    public function index()
    {
        return view('music', [
            'tracks' => config('demo.tracks'),
            'albums' => config('demo.albums'),
            'artists' => config('demo.artists'),
            'genres' => config('demo.genres'),
        ]);
    }

    public function show($id)
    {
        $tracks = config('demo.tracks');

        $track = collect($tracks)->firstWhere('id', (int) $id);

        if (!$track) {
            abort(404);
        }

        return view('track', compact('track'));
    }


    public function recommendations()
    {
        $allTracks = config('demo.tracks');
        $recommendedIds = config('demo.recommendations');

        $tracks = collect($allTracks)
            ->whereIn('id', $recommendedIds)
            ->values();

        return view('recommendations', [
            'tracks' => $tracks,
            'albums' => config('demo.albums'),
            'artists' => config('demo.artists'),
            'genres' => config('demo.genres'),
        ]);
    }

    public function favorites()
    {
        $tracks = auth()->user()
            ->favoriteTracks()
            ->with(['artist', 'album', 'genres'])
            ->latest('favorite_track.created_at')
            ->get();

        return view('favorites', compact('tracks'));
    }

    public function addFavorite(Track $track)
    {
        auth()->user()
            ->favoriteTracks()
            ->syncWithoutDetaching([$track->id]);

        return back()->with('success', 'Композицію додано до улюбленого!');
    }

    public function removeFavorite(Track $track)
    {
        auth()->user()
            ->favoriteTracks()
            ->detach($track->id);

        return back()->with('success', 'Композицію видалено з улюбленого!');
    }
}
