<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Provider;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $adminRole = Role::where('name', 'admin')->first();
        $providerRole = Role::where('name', 'provider')->first();
        $userRole = Role::where('name', 'user')->first();

        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'status' => 'active',
                'phone' => '+8801711111111',
                'address' => 'Dhaka, Bangladesh',
            ]
        );

        // Create Provider User
        $providerUser = User::firstOrCreate(
            ['email' => 'provider@test.com'],
            [
                'name' => 'Provider User',
                'password' => Hash::make('password'),
                'role_id' => $providerRole->id,
                'status' => 'active',
                'phone' => '+8801722222222',
                'address' => 'Dhaka, Bangladesh',
            ]
        );

        // Create Provider Profile (Approved)
        if ($providerUser->wasRecentlyCreated || !$providerUser->provider) {
            Provider::firstOrCreate(
                ['user_id' => $providerUser->id],
                [
                    'provider_type' => 'both',
                    'verification_status' => 'approved',
                    'verification_notes' => 'Test provider account - auto-approved',
                ]
            );
        }

        // Create Regular User
        $regularUser = User::firstOrCreate(
            ['email' => 'user@test.com'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('password'),
                'role_id' => $userRole->id,
                'status' => 'active',
                'phone' => '+8801733333333',
                'address' => 'Dhaka, Bangladesh',
            ]
        );

        $this->command->info('Test users created successfully!');
        $this->command->info('-----------------------------------');
        $this->command->info('Admin: admin@test.com / password');
        $this->command->info('Provider: provider@test.com / password');
        $this->command->info('User: user@test.com / password');
        $this->command->info('-----------------------------------');
    }
}
