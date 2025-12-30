<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PengelolaSeeder extends Seeder
{
    public function run(): void
    {
        $pengelolas = [
    // --- 1. SENI & KREATIVITAS ---
    [
        'name' => 'Pengelola TK Ceria Bandung',
        'email' => 'pengelola1@test.com',
    ],
    [
        'name' => 'Pengelola Daycare Pelangi',
        'email' => 'pengelola2@test.com',
    ],

    // --- 2. MUSIK ---
    [
        'name' => 'Pengelola TK Luluby Bandung',
        'email' => 'pengelola3@test.com',
    ],
    [
        'name' => 'Pengelola Daycare Music Surabaya',
        'email' => 'pengelola4@test.com',
    ],

    // --- 3. SAINS & EKSPERIMEN ---
    [
        'name' => 'Pengelola TK Cermat Surabaya',
        'email' => 'pengelola5@test.com',
    ],
    [
        'name' => 'Pengelola Daycare Cilik Bekasi',
        'email' => 'pengelola6@test.com',
    ],

    // --- 4. AKADEMIK DASAR ---
    [
        'name' => 'Pengelola TK Pintar Surabaya',
        'email' => 'pengelola7@test.com',
    ],
    [
        'name' => 'Pengelola Daycare Cendekia Bandung',
        'email' => 'pengelola8@test.com',
    ],

    // --- 5. SOSIAL & KOMUNIKASI ---
    [
        'name' => 'Pengelola Daycare Bahagia',
        'email' => 'pengelola9@test.com',
    ],
    [
        'name' => 'Pengelola Playgroup Kawan Sejati',
        'email' => 'pengelola10@test.com',
    ],

    // --- 6. OLAHRAGA ---
    [
        'name' => 'Pengelola Daycare Cerah',
        'email' => 'pengelola11@test.com',
    ],
    [
        'name' => 'Pengelola TK Tunas Juara',
        'email' => 'pengelola12@test.com',
    ],
];

        foreach ($pengelolas as $item) {
            User::firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'phone' => '08123456789',
                    'role' => 'pengelola',
                    'password' => Hash::make('password'),
                ]
            );
        }
    }
}
