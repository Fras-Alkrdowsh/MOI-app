<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'المدير العام',
            'email' => 'admin@example.com',
            'branch_id' => 1,
            'office_id'=>1,
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // Create regular user
        User::create([
            'name' => 'مستخدم عادي',
            'branch_id' => 1,
            'office_id'=>1,
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user'
        ]);
    }
}
