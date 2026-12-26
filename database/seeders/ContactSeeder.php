<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Contact;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contacts = [
            ['type' => 'email', 'label' => 'Email', 'value' => 'admin@matepala.org', 'sort_order' => 1],
            ['type' => 'phone', 'label' => 'WhatsApp', 'value' => '+62-812-3456-7890', 'sort_order' => 2],
            ['type' => 'address', 'label' => 'Sekretariat', 'value' => 'Jl. Kampus No. 1, Universitas MATEPALA', 'sort_order' => 3],
            ['type' => 'instagram', 'label' => 'Instagram', 'value' => 'https://instagram.com/matepala', 'sort_order' => 4],
            ['type' => 'facebook', 'label' => 'Facebook', 'value' => 'https://facebook.com/matepala', 'sort_order' => 5],
            ['type' => 'youtube', 'label' => 'YouTube', 'value' => 'https://youtube.com/matepala', 'sort_order' => 6],
            ['type' => 'tiktok', 'label' => 'TikTok', 'value' => 'https://tiktok.com/@matepala', 'sort_order' => 7],
        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }
    }
}
