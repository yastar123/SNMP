<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::updateOrCreate(
            ['username' => 'super_admin'],
            [
                'password'  => Hash::make('admin123'),
                'full_name' => 'Ahmad Fauzi',
                'email'     => 'ahmad@wifi.id',
                'role'      => 'super_admin',
                'is_active' => true,
            ]
        );

        // Admin 1
        User::updateOrCreate(
            ['username' => 'admin_budi'],
            [
                'password'  => Hash::make('budi123'),
                'full_name' => 'Budi Santoso',
                'email'     => 'budi@wifi.id',
                'role'      => 'admin',
                'is_active' => true,
            ]
        );

        // Admin 2
        User::updateOrCreate(
            ['username' => 'admin_sari'],
            [
                'password'  => Hash::make('sari123'),
                'full_name' => 'Sari Dewi',
                'email'     => 'sari@wifi.id',
                'role'      => 'admin',
                'is_active' => true,
            ]
        );

        // Admin dibekukan
        User::updateOrCreate(
            ['username' => 'admin_riko'],
            [
                'password'  => Hash::make('riko123'),
                'full_name' => 'Riko Pratama',
                'email'     => 'riko@wifi.id',
                'role'      => 'admin',
                'is_active' => false,
            ]
        );
    }
}
