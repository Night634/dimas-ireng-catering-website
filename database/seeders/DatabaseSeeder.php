<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Dapur Dimas Ireng
        User::updateOrCreate(
            ['email' => 'admin@dimasireng.id'],
            [
                'name'     => 'Admin Dapur Dimas Ireng',
                'role'     => 'admin',
                'password' => Hash::make('admin12345'),
            ]
        );

        // Akun Contoh Customer
        User::updateOrCreate(
            ['email' => 'arya.kusuma@mitraindonesia.co.id'],
            [
                'name'     => 'Raden Arya Kusuma',
                'role'     => 'customer',
                'password' => Hash::make('password123'),
            ]
        );
    }
}