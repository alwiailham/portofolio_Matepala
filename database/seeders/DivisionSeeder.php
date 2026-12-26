<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Division;
use Illuminate\Support\Str;

class DivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisions = [
            [
                'name' => 'Rock Climbing',
                'description' => 'Bidang yang berfokus pada teknik panjat tebing dan panjat dinding.',
                'vision' => 'Menjadi divisi panjat tebing yang unggul dalam teknik dan prestasi.',
                'mission' => 'Melakukan latihan rutin, ekspedisi panjat tebing, dan perlombaan.',
            ],
            [
                'name' => 'Mountaineering',
                'description' => 'Bidang yang berfokus pada pendakian gunung dan penjelajahan hutan.',
                'vision' => 'Menjadi divisi pendakian yang tangguh dan memiliki etika lingkungan.',
                'mission' => 'Melakukan pendakian rutin, navigasi darat, dan survival.',
            ],
            [
                'name' => 'Caving',
                'description' => 'Bidang yang berfokus pada penelusuran gua dan ilmu speleologi.',
                'vision' => 'Menjadi divisi penelusuran gua yang profesional dalam pemetaan dan konservasi.',
                'mission' => 'Melakukan penelusuran gua, pemetaan gua, dan studi speleologi.',
            ],
        ];

        foreach ($divisions as $div) {
            Division::create([
                'name' => $div['name'],
                'slug' => Str::slug($div['name']),
                'description' => $div['description'],
                'vision' => $div['vision'],
                'mission' => $div['mission'],
                'is_active' => true,
            ]);
        }
    }
}
