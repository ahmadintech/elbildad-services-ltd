<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ScholarshipRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure role exists
        $role = Role::firstOrCreate(['name' => 'scholar_agent', 'guard_name' => 'web']);

        // Create default Scholarship Agent
        $agent = User::firstOrCreate(
            ['email' => 'scholar_agent@elbildad.ng'],
            [
                'name' => 'Scholarship Agent',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $agent->syncRoles([$role->name]);

        // Configure Khalifa Yakubu as Scholarship Admin
        $khalifa = User::firstOrCreate(
            ['email' => 'Khalipayakubu@gmail.com'],
            [
                'name' => 'Khalifa Yakubu',
                'password' => Hash::make('Elbildad@2026!'),
                'email_verified_at' => now(),
            ]
        );
        $khalifa->syncRoles(['admin', 'scholar_agent']);
    }
}

