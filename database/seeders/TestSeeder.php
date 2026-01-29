<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class TestSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        // Insert just one record
        DB::table('antipola')->insert([
            'code' => 'QF99',
            'category' => 'Question Formulation',
            'description' => 'Test description.',
            'bad_example' => 'Bad?',
            'good_example' => 'Good?',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
