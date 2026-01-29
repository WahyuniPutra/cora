<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class StakeholderUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Pak Slamet Riyadi',
                'email' => 'slamet.riyadi@gmail.com',
                'institution' => 'Perpustakaan Desa Sukamaju',
                'position' => 'Pengelola Perpustakaan',
                'password' => 'perpus123',
                'date_of_birth' => '1968-04-12',
                'education' => 'SMA',
            ],
            [
                'name' => 'Rina Putri',
                'email' => 'rinaputri@student.com',
                'institution' => 'SMA Negeri 1 Sukamaju',
                'position' => 'Siswa',
                'password' => 'siswa123',
                'date_of_birth' => '2007-09-22',
                'education' => 'SMA (sedang berjalan)',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@gmail.com',
                'institution' => 'Masyarakat Desa Sukamaju',
                'position' => 'Wirausaha',
                'password' => 'warga123',
                'date_of_birth' => '1985-05-05',
                'education' => 'D3 Manajemen',
            ],
            [
                'name' => 'Dwi Lestari',
                'email' => 'dwi.lestari@disdik.id',
                'institution' => 'Dinas Pendidikan Kabupaten',
                'position' => 'Staf Pembinaan Literasi',
                'password' => 'disdik123',
                'date_of_birth' => '1992-01-18',
                'education' => 'S1 Pendidikan',
            ],
        ];

        foreach ($users as $userData) {
            DB::table('users')->updateOrInsert(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make($userData['password']),
                    'role' => 'stakeholder',
                    'institution' => $userData['institution'],
                    'position' => $userData['position'],
                    'date_of_birth' => $userData['date_of_birth'],
                    'education' => $userData['education'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
