<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Hanya menyisakan 1 akun Admin utama agar dapat mulai input mandiri dari awal.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Daycare',
            'email' => 'admin@daycare.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'no_hp' => '081234567890',
            'alamat' => 'Kantor Pengelola Daycare',
        ]);
    }
}
