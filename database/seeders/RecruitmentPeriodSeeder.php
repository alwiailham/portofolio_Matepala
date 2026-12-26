<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RecruitmentPeriod;
use Carbon\Carbon;

class RecruitmentPeriodSeeder extends Seeder
{
    public function run(): void
    {
        RecruitmentPeriod::create([
            'name' => 'Pendidikan Dasar Angkatan 20',
            'year' => 2026,
            'start_date' => Carbon::now()->subDays(5),
            'end_date' => Carbon::now()->addDays(10),
            'quota' => 50,
            'is_open' => true,
            'description' => 'Rekrutmen anggota baru MATEPALA angkatan ke-20.',
        ]);

        RecruitmentPeriod::create([
            'name' => 'Pendidikan Dasar Angkatan 19',
            'year' => 2025,
            'start_date' => Carbon::now()->subYear()->subDays(30),
            'end_date' => Carbon::now()->subYear()->subDays(10),
            'quota' => 40,
            'is_open' => false,
            'description' => 'Rekrutmen anggota baru MATEPALA angkatan ke-19.',
        ]);
    }
}
