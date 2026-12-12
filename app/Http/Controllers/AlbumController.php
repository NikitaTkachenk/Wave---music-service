<?php

namespace App\Http\Controllers;

class AlbumController extends Controller
{
    public function index()
    {
        return view('albums', [
            'albums' => config('demo.albums'),
        ]);
    }
}
