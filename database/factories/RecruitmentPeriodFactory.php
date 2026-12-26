<?php

namespace Database\Factories;

use App\Models\RecruitmentPeriod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RecruitmentPeriod>
 */
class RecruitmentPeriodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'DIKSAR ' . $this->faker->year(),
            'start_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'end_date' => $this->faker->dateTimeBetween('+1 month', '+2 months'),
            'is_open' => true,
            'description' => $this->faker->paragraph(),
        ];
    }
}
