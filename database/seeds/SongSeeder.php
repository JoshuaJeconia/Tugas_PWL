<?php

use Illuminate\Database\Seeder;
use App\Song;

class SongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Song::create([
            'title' => 'MusicVault Demo: Opening Track',
            'artist' => 'Demo Artist',
            'album' => 'MusicVault Sessions',
            'genre' => 'Indie',
            'release_year' => 2024,
            'duration' => 215, // 3 menit 35 detik
            'poster' => 'covers/musicvault-demo.jpg',
            'rating' => 8.2,
        ]);
    }
}