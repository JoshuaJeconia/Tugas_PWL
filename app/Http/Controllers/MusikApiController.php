<?php

namespace App\Http\Controllers;

use App\Song;

class MusikApiController extends Controller
{
    public function apimusik()
    {
        $songs = Song::all();

        return response()->json([
            'status' => 200,
            'message' => 'Success',
            'data' => $songs
        ], 200);
    }
}
