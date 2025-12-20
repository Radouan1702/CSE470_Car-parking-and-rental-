<?php

namespace Database\Seeders;

use App\Models\Provider;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get role IDs
        $adminRole = Role::where('name', 'admin')->first();
        $providerRole = Role::where('name', 'provider')->first();
        $userRole = Role::where('name', 'user')->first();

        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@carpr.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'phone' => '01700000000',
                'address' => 'Admin Office, Dhaka',
                'status' => 'active',
            ]
        );

        // Create Provider User (mehedi@gmail.com)
        $providerUser = User::firstOrCreate(
            ['email' => 'mehedi@gmail.com'],
            [
                'name' => 'Mehedi Hasan',
                'password' => Hash::make('password123'),
                'role_id' => $providerRole->id,
                'phone' => '01711111111',
                'address' => 'Gulshan 2, Dhaka',
                'status' => 'active',
            ]
        );

        // Create Provider Profile for mehedi@gmail.com
        if (!$providerUser->provider) {
            Provider::create([
                'user_id' => $providerUser->id,
                'provider_type' => 'parking',
                'verification_status' => 'approved', // Pre-approved
                'verification_notes' => 'Pre-approved test account for Mehedi Parking Services',
            ]);
        }

        // Create Regular User (rustom@gmail.com)
        $regularUser = User::firstOrCreate(
            ['email' => 'rustom@gmail.com'],
            [
                'name' => 'Rustom Ahmed',
                'password' => Hash::make('password123'),
                'role_id' => $userRole->id,
                'phone' => '01722222222',
                'address' => 'Banani, Dhaka',
                'status' => 'active',
            ]
        );

        // Create Additional Test Provider
        $provider2User = User::firstOrCreate(
            ['email' => 'provider2@gmail.com'],
            [
                'name' => 'Kamal Hassan',
                'password' => Hash::make('password123'),
                'role_id' => $providerRole->id,
                'phone' => '01733333333',
                'address' => 'Dhanmondi, Dhaka',
                'status' => 'active',
            ]
        );

        if (!$provider2User->provider) {
            Provider::create([
                'user_id' => $provider2User->id,
                'provider_type' => 'parking',
                'verification_status' => 'approved',
                'verification_notes' => 'Pre-approved test account for Kamal Parking Solutions',
            ]);
        }

        // Create Additional Test User
        $user2 = User::firstOrCreate(
            ['email' => 'user2@gmail.com'],
            [
                'name' => 'Fatima Khan',
                'password' => Hash::make('password123'),
                'role_id' => $userRole->id,
                'phone' => '01744444444',
                'address' => 'Uttara, Dhaka',
                'status' => 'active',
            ]
        );

        echo "✓ Admin created: admin@carpr.com (password: password123)\n";
        echo "✓ Provider created: mehedi@gmail.com (password: password123) - APPROVED\n";
        echo "✓ User created: rustom@gmail.com (password: password123)\n";
        echo "✓ Additional provider: provider2@gmail.com (password: password123) - APPROVED\n";
        echo "✓ Additional user: user2@gmail.com (password: password123)\n";
    }
}
