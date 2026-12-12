<?php

namespace App\Http\Controllers;

use App\Models\Track;
use App\Models\Artist;

class HomeController extends Controller
{
    public function index()
    {
        $tracks = Track::with('artist')->latest()->take(5)->get();

        $artists = Artist::all();

        return view('home', compact('tracks', 'artists'));
    }
}
