<?php

namespace Database\Seeders;

use App\Models\ParkingListing;
use App\Models\ParkingRequest;
use App\Models\ParkingAvailability;
use App\Models\Provider;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ParkingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get providers from providers table
        $provider1 = Provider::first(); // ID 1
        $provider2 = Provider::skip(1)->first(); // ID 2
        
        // Get users
        $user1 = User::where('email', 'rustom@gmail.com')->first();
        $user2 = User::where('email', 'user2@gmail.com')->first();

        // Create parking listings
        $parking1 = ParkingListing::create([
            'provider_id' => $provider1->id,
            'title' => 'Secure Covered Parking - Dhaka Downtown',
            'description' => 'Safe and secure parking in the heart of Dhaka with 24/7 CCTV monitoring.',
            'full_address' => '123 Main Street, Dhaka',
            'status' => 'active',
        ]);

        $parking2 = ParkingListing::create([
            'provider_id' => $provider2->id,
            'title' => 'Open Air Parking - Gulshan',
            'description' => 'Affordable open-air parking in Gulshan residential area.',
            'full_address' => '456 Park Avenue, Gulshan',
            'status' => 'active',
        ]);

        $parking3 = ParkingListing::create([
            'provider_id' => $provider1->id,
            'title' => 'Premium Underground Parking - Banani',
            'description' => 'Ultra-premium underground parking with EV charging stations.',
            'full_address' => '789 Premium Road, Banani',
            'status' => 'active',
        ]);

        // Create parking availability
        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::now()->addDays($i);
            
            ParkingAvailability::create([
                'parking_id' => $parking1->id,
                'date' => $date,
                'start_time' => '08:00:00',
                'end_time' => '22:00:00',
            ]);

            ParkingAvailability::create([
                'parking_id' => $parking2->id,
                'date' => $date,
                'start_time' => '06:00:00',
                'end_time' => '23:00:00',
            ]);

            ParkingAvailability::create([
                'parking_id' => $parking3->id,
                'date' => $date,
                'start_time' => '00:00:00',
                'end_time' => '23:59:00',
            ]);
        }

        // Create parking requests (bookings)
        $request1 = ParkingRequest::create([
            'parking_id' => $parking1->id,
            'user_id' => $user1->id,
            'car_type' => 'medium',
            'start_datetime' => Carbon::now()->subDays(5),
            'end_datetime' => Carbon::now()->subDays(4),
            'status' => 'accepted',
            'total_fare' => 500,
        ]);

        $request2 = ParkingRequest::create([
            'parking_id' => $parking2->id,
            'user_id' => $user2->id,
            'car_type' => 'medium',
            'start_datetime' => Carbon::now()->subDays(3),
            'end_datetime' => Carbon::now()->subDays(2),
            'status' => 'accepted',
            'total_fare' => 300,
        ]);

        $request3 = ParkingRequest::create([
            'parking_id' => $parking3->id,
            'user_id' => $user1->id,
            'car_type' => 'large',
            'start_datetime' => Carbon::now()->addDays(1),
            'end_datetime' => Carbon::now()->addDays(3),
            'status' => 'pending',
            'total_fare' => 2400,
        ]);

        $request4 = ParkingRequest::create([
            'parking_id' => $parking1->id,
            'user_id' => $user2->id,
            'car_type' => 'small',
            'start_datetime' => Carbon::now()->subDays(1),
            'end_datetime' => Carbon::now()->addDays(1),
            'status' => 'accepted',
            'total_fare' => 1000,
        ]);

        echo "\n✅ Parking listings created: 3\n";
        echo "✅ Parking availability created: 21 entries\n";
        echo "✅ Parking requests created: 4\n";
        echo "✅ You can now test the rating system with completed bookings!\n";
    }
}
