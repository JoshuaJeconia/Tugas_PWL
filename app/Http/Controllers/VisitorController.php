<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Song;

class VisitorController extends Controller
{
    // Halaman search
    public function searchPage()
    {
        // Jika sudah login, bisa tetap akses search atau redirect ke dashboard
        // Untuk sekarang, biarkan semua orang bisa akses search
        return view('searchsong');
    }

    // Fungsi pencarian
    public function searchSong(Request $request)
    {
        $keyword = $request->input('keyword');

        $songs = Song::where('title', 'like', "%$keyword%")
                    ->orWhere('artist', 'like', "%$keyword%")
                    ->orWhere('genre', 'like', "%$keyword%")
                    ->get();

        return view('searchsong', compact('songs', 'keyword'));
    }
}
