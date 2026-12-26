<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\OrganizationProfile;

class OrganizationProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profiles = [
            ['key' => 'org_name', 'value' => 'MATEPALA', 'type' => 'text'],
            ['key' => 'org_description', 'value' => 'Mahasiswa Pecinta Alam (MATEPALA) adalah organisasi yang mewadahi mahasiswa dalam kegiatan di alam bebas, konservasi lingkungan, dan kemanusiaan.', 'type' => 'text'],
            ['key' => 'org_vision', 'value' => 'Terwujudnya insan pecinta alam yang tangguh, beretika, dan peduli terhadap kelestarian lingkungan hidup.', 'type' => 'text'],
            ['key' => 'org_mission', 'value' => json_encode([
                'Meningkatkan keterampilan anggota dalam kegiatan alam bebas.',
                'Melaksanakan kegiatan konservasi sumber daya alam dan lingkungan.',
                'Menumbuhkan rasa persaudaraan dan kepedulian sosial antar anggota.',
                'Menjaga kode etik pecinta alam Indonesia.'
            ]), 'type' => 'json'],
            ['key' => 'org_established', 'value' => '2000', 'type' => 'text'],
            ['key' => 'org_logo', 'value' => '', 'type' => 'image'],
            ['key' => 'org_tagline', 'value' => 'Jelajah Alam, Jaga Jiwa', 'type' => 'text'],
        ];

        foreach ($profiles as $profile) {
            OrganizationProfile::create($profile);
        }
    }
}
