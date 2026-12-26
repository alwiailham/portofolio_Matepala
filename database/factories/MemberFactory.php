<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'period_id' => \App\Models\Period::factory(),
            'division_id' => \App\Models\Division::factory(),
            'name' => $this->faker->name(),
            'position' => $this->faker->jobTitle(),
            'position_level' => 'divisi',
            'student_id' => $this->faker->numerify('##########'),
            'bio' => $this->faker->sentence(),
            'is_active' => true,
            'sort_order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
