<?php

namespace Database\Factories;

use App\Models\Period;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Period>
 */
class PeriodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $year = $this->faker->unique()->year();
        return [
            'name' => "Periode $year",
            'start_date' => "$year-01-01",
            'end_date' => "$year-12-31",
            'is_active' => false,
        ];
    }
}
