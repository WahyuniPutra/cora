<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StakeholderUserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $metadataByPrefix = [
            'dokter' => [
                'name' => 'dr. Raka Pratama',
                'institution' => 'Klinik Kesehatan Komunitas',
                'position' => 'Dokter Umum',
                'date_of_birth' => '1990-08-14',
                'gender' => 'Male',
                'education' => 'Profesi Dokter',
                'work_status' => 'Full-time',
                'geographic_location' => 'Urban (Perkotaan)',
                'family_environment' => 'Married with children',
            ],
            'staffadministrasi' => [
                'name' => 'Siti Nur Aisyah',
                'institution' => 'Klinik Kesehatan Komunitas',
                'position' => 'Staf Administrasi / Front Office',
                'date_of_birth' => '1996-03-22',
                'gender' => 'Female',
                'education' => 'D3 Administrasi Perkantoran',
                'work_status' => 'Full-time',
                'geographic_location' => 'Suburban (Pinggiran Kota)',
                'family_environment' => 'Married',
            ],
            'pasien' => [
                'name' => 'Budi Santoso',
                'institution' => 'Masyarakat Umum',
                'position' => 'Karyawan Swasta',
                'date_of_birth' => '1987-11-05',
                'gender' => 'Male',
                'education' => 'SMA/SMK',
                'work_status' => 'Full-time',
                'geographic_location' => 'Rural (Pedesaan/Remote)',
                'family_environment' => 'Married with children',
            ],
        ];

        foreach ($metadataByPrefix as $prefix => $meta) {
            for ($i = 1; $i <= 11; $i++) {
                $email = "{$prefix}kelompok{$i}@example.com";
                $passwordPlain = "kelompok{$i}";

                DB::table('users')->updateOrInsert(
                    ['email' => $email],
                    [
                        'name' => $meta['name'],
                        'password' => Hash::make($passwordPlain),
                        'role' => 'stakeholder',
                        'institution' => $meta['institution'],
                        'position' => $meta['position'],
                        'date_of_birth' => $meta['date_of_birth'],
                        'gender' => $meta['gender'],
                        'education' => $meta['education'],
                        'work_status' => $meta['work_status'],
                        'geographic_location' => $meta['geographic_location'],
                        'family_environment' => $meta['family_environment'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}
