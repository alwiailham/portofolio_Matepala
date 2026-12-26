<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'equipment_category_id' => \App\Models\EquipmentCategory::factory(),
            'name' => $this->faker->word(),
            'code' => 'ALT-' . $this->faker->unique()->numberBetween(100, 999),
            'brand' => $this->faker->company(),
            'quantity' => $this->faker->numberBetween(1, 10),
            'condition' => 'good',
            'is_lendable' => true,
        ];
    }
}
