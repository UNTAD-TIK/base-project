<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat role jika belum ada
        $role = Role::firstOrCreate(['name' => 'super_admin', 'name' => 'operator']);

        // Buat user admin
        $user = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Tambahkan role ke user
        $user->assignRole('super_admin');

        // Buat user admin
        $operator = User::factory()->create([
            'name' => 'Operator',
            'email' => 'operator@example.com',
            'password' => Hash::make('password'),
        ]);

        // Tambahkan role ke user
        $operator->assignRole('operator');
    }
}
