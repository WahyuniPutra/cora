<?php

return [
    'required' => 'Kolom :attribute wajib diisi.',
    'email' => 'Kolom :attribute harus berupa alamat email yang valid.',
    'min' => [
        'string' => 'Kolom :attribute minimal :min karakter.',
    ],
    'max' => [
        'string' => 'Kolom :attribute maksimal :max karakter.',
    ],
    'unique' => 'Kolom :attribute sudah digunakan.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'in' => 'Kolom :attribute tidak valid.',
    'date' => 'Kolom :attribute harus berupa tanggal yang valid.',

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'kata sandi',
        'password_confirmation' => 'konfirmasi kata sandi',
        'institution' => 'mitra',
        'position' => 'pekerjaan',
        'date_of_birth' => 'tanggal lahir',
        'gender' => 'jenis kelamin',
        'education' => 'pendidikan terakhir',
        'work_status' => 'status pekerjaan',
        'geographic_location' => 'lokasi geografis',
        'family_environment' => 'lingkungan keluarga',
    ],
];
