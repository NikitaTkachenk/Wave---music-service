<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{

    public function index()
    {
        $tracks = collect(config('demo.tracks'));

        $playlists = collect(config('demo.playlists'))
            ->map(function ($playlist) use ($tracks) {
                $playlist['track_list'] = $tracks
                    ->whereIn('id', $playlist['tracks'])
                    ->values();

                return $playlist;
            });

        return view('playlists', [
            'playlists' => $playlists,
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'description' => 'nullable|max:500'
        ]);

        $playlist = Playlist::create([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return redirect()->route('playlists.show', $playlist);
    }

    public function show(Playlist $playlist)
    {
        $playlist->load('tracks.artist');

        $availableTracks = Track::whereDoesntHave(
            'playlists',
            function ($query) use ($playlist) {
                $query->where('playlists.id', $playlist->id);
            }
        )->with('artist')->get();

        return view('playlist-show', compact(
            'playlist',
            'availableTracks'
        ));
    }

    public function addTrack(Request $request, Playlist $playlist)
    {
        $request->validate([
            'track_id' => 'required|exists:tracks,id'
        ]);

        $playlist->tracks()->syncWithoutDetaching([
            $request->track_id
        ]);

        return back()->with('success', 'Композицію додано до плейлиста!');
    }

    public function removeTrack(Playlist $playlist, Track $track)
    {
        $playlist->tracks()->detach($track->id);

        return back()->with('success', 'Композицію видалено!');
    }

    public function destroy(Playlist $playlist)
    {
        $playlist->delete();

        return redirect()->route('playlists.index')
            ->with('success', 'Плейлист видалено!');
    }
}

