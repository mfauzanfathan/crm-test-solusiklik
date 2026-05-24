<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superadmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@crm.com',
            'password' => Hash::make('password'),
            'division_id' => 1,
        ]);
        $superadmin->assignRole('Superadmin');

        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@crm.com',
            'password' => Hash::make('password'),
            'division_id' => 1,
        ]);
        $admin->assignRole('Admin');

        $manager = User::create([
            'name' => 'Manager Sales',
            'email' => 'manager@crm.com',
            'password' => Hash::make('password'),
            'division_id' => 2,
        ]);
        $manager->assignRole('Manager');

        $agent = User::create([
            'name' => 'Agent Sales 1',
            'email' => 'agent@crm.com',
            'password' => Hash::make('password'),
            'division_id' => 2,
        ]);
        $agent->assignRole('Agent');
    }
}