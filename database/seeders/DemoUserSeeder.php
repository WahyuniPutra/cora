<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $demoAccounts = [
            [
                'name' => 'dr. Raka Pratama, Sp.PD',
                'email' => 'dokter@demo.com',
                'password' => Hash::make('password'),
                'role' => 'stakeholder',
                'institution' => 'Klinik Kesehatan Komunitas',
                'position' => 'Dokter Umum',
                'date_of_birth' => '1990-08-14',
                'gender' => 'Male',
                'education' => 'Profesi Dokter',
                'work_status' => 'Full-time',
                'geographic_location' => 'Urban (Perkotaan)',
                'family_environment' => 'Married with children',
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'pasien@demo.com',
                'password' => Hash::make('password'),
                'role' => 'stakeholder',
                'institution' => 'Masyarakat Umum',
                'position' => 'Pasien',
                'date_of_birth' => '1987-11-05',
                'gender' => 'Male',
                'education' => 'SMA/SMK',
                'work_status' => 'Full-time',
                'geographic_location' => 'Rural (Pedesaan/Remote)',
                'family_environment' => 'Married with children',
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Siti Nur Aisyah',
                'email' => 'staff@demo.com',
                'password' => Hash::make('password'),
                'role' => 'stakeholder',
                'institution' => 'Klinik Kesehatan Komunitas',
                'position' => 'Staf Administrasi / Front Office',
                'date_of_birth' => '1996-03-22',
                'gender' => 'Female',
                'education' => 'D3 Administrasi Perkantoran',
                'work_status' => 'Full-time',
                'geographic_location' => 'Suburban (Pinggiran Kota)',
                'family_environment' => 'Married',
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($demoAccounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                $account
            );
        }
    }
}
