<?php

namespace Database\Factories;

use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gallery>
 */
class GalleryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'activity_id' => \App\Models\Activity::factory(),
            'division_id' => \App\Models\Division::factory(),
            'user_id' => \App\Models\User::factory(),
            'title' => $this->faker->sentence(),
            'description' => $this->faker->sentence(),
            'file_path' => 'galleries/fake.jpg',
            'file_type' => 'image',
            'is_featured' => $this->faker->boolean(10),
        ];
    }
}
