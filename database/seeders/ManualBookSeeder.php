<?php

namespace Database\Seeders;

use App\Models\ManualBook;
use Illuminate\Database\Seeder;

class ManualBookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ManualBook::updateOrCreate(
            ['title' => 'Manual Book CORA'],
            [
                'drive_url' => 'https://drive.google.com',
                'description' => 'Buku panduan lengkap penggunaan sistem Agen Wawancara Digital CORA.',
                'is_active' => true,
                'order' => 1,
            ]
        );
    }
}
