<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Period;

class PeriodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Period::create([
            'name' => 'Periode 2024/2025',
            'start_date' => '2024-01-01',
            'end_date' => '2024-12-31',
            'is_active' => false,
        ]);

        Period::create([
            'name' => 'Periode 2025/2026',
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
        ]);
    }
}
