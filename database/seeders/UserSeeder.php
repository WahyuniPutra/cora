<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('users')->insert([
            [
                'name' => 'Admin Utama',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'), // login pakai: admin@example.com / password
                'role' => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Stakeholder Test',
                'email' => 'stakeholder@example.com',
                'password' => Hash::make('password'), // login pakai: stakeholder@example.com / password
                'role' => 'stakeholder',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
// To run this seeder:
// php artisan db:seed --class=AntiPolaSeeder
