<?php

namespace App\Http\Controllers;

class ArtistController extends Controller
{
    public function index()
    {
        return view('artists', [
            'artists' => config('demo.artists'),
        ]);
    }
}
