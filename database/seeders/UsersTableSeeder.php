<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        User::truncate(); // Attention : supprime tous les utilisateurs existants

        User::create([
            'name' => 'Admin ',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Tailleur ',
            'email' => 'tailleur@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'tailleur',
        ]);

        User::create([
            'name' => 'Client ',
            'email' => 'client@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'client',
        ]);
    }
}
