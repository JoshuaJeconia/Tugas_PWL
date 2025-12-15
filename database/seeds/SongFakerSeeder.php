<?php

use Illuminate\Database\Seeder;
use App\Song;
use Illuminate\Support\Str;
use Faker\Factory as FakerFactory;

class SongFakerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = FakerFactory::create();

        for ($i = 0; $i < 50; $i++) {
            $title = rtrim($faker->unique()->sentence(mt_rand(2, 4)), '.');

            Song::create([
                'title' => $title,
                'artist' => $faker->name(),
                'album' => $faker->optional(0.8)->sentence(mt_rand(1, 3)),
                'genre' => $faker->randomElement([
                    'Pop', 'Rock', 'Indie', 'Hip-Hop',
                    'Electronic', 'Jazz', 'Classical', 'Folk', 'R&B',
                ]),
                'release_year' => $faker->numberBetween(1970, 2025),
                'duration' => $faker->numberBetween(90, 420),
                'poster' => 'covers/' . Str::slug($title) . '.jpg',
                'rating' => $faker->randomFloat(1, 1.0, 10.0),
            ]);
        }
    }
}