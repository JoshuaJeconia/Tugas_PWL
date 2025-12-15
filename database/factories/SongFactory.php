<?php

use Illuminate\Database\Eloquent\Factory;
use Illuminate\Support\Str;

class SongFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = \App\Song::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $title = $this->faker->unique()->sentence(mt_rand(2, 4));
        
        return [
            'title' => rtrim($title, '.'), // Hapus titik di akhir
            'artist' => $this->faker->name(),
            'album' => $this->faker->optional(0.8)->sentence(mt_rand(1, 3)),
            'genre' => $this->faker->randomElement([
                'Pop', 'Rock', 'Indie', 'Hip-Hop', 
                'Electronic', 'Jazz', 'Classical', 'Folk', 'R&B'
            ]),
            'release_year' => $this->faker->numberBetween(1970, 2025),
            'duration' => $this->faker->numberBetween(90, 420), // 1.5 - 7 menit
            'poster' => 'covers/' . Str::slug($title) . '.jpg',
            'rating' => $this->faker->randomFloat(1, 1.0, 10.0),
        ];
    }
}