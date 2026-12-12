<?php

namespace App\Http\Controllers;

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

    public function favorites()
    {
        $allTracks = config('demo.tracks');
        $favoriteIds = config('demo.favorites');

        $tracks = collect($allTracks)
            ->whereIn('id', $favoriteIds)
            ->values();

        return view('favorites', compact('tracks'));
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
}
