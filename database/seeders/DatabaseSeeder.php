<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        User::create([
            'name' => 'Kasir1',
            'username' => 'kasir1',
            'password' => Hash::make('kasir123'),
        ]);

        User::create([
            'name' => 'Kasir2',
            'username' => 'kasir2',
            'password' => Hash::make('kasir123'),
        ]);

        User::create([
            'name' => 'Kasir3',
            'username' => 'kasir3',
            'password' => Hash::make('kasir123'),
        ]);
    }
}
