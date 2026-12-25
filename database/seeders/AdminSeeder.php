<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@angkatan.com'],
            [
                'name' => 'Admin Angkatan',
                'password' => Hash::make('GantiPasswordKuat123!'),
            ]
        );

        $admin->role = 'admin';
        $admin->save();
    }
}
