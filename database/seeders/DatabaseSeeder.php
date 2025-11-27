<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::create([
            'id'             => '30',
            'nama'           => 'Tantriani Herawati',
            'email'          => 'bendahara@gmail.com',
            'jabatan'        => 'Admin',
            'password'       => Hash::make('06060715'),
            'is_tunggakan'   => false,
        ]);

         User::create([
            'id'             => '1',
            'nama'           => 'Ademili Yulianti',
            'email'          => 'ademilikitty@gmail.com',
            'jabatan'        => 'Siswa',
            'password'       => Hash::make('29082008'),
            'is_tunggakan'   => false,
        ]);

        User::create([
            'id'             => '8',
            'nama'           => 'Hasna Maulida',
            'email'          => 'hasna@gmail.com',
            'jabatan'        => 'Admin',
            'password'       => Hash::make('06060715'),
            'is_tunggakan'   => false,
        ]);
    }
}
