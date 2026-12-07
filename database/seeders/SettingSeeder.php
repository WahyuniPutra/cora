<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::updateOrCreate(
            ['key' => 'manual_book_url'],
            [
                'value' => 'https://drive.google.com',
                'label' => 'Link Google Drive Manual Book CORA',
                'description' => 'Tautan ke dokumen buku panduan pengguna CORA di Google Drive.',
            ]
        );
    }
}
