<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Port;
use App\Models\VesselClass;
use App\Models\WaterBody;
use App\Models\FreightRate;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@shipbroker.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // Create sample user
        $user = User::create([
            'name' => 'John Smith',
            'username' => 'johnsmith',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // Create sample ports
        $ports = [
            ['name' => 'Jebel Ali', 'country' => 'UAE', 'region' => 'Middle East', 'latitude' => 25.0267, 'longitude' => 55.0556, 'type' => 'Port', 'major_port' => true],
            ['name' => 'Fujairah', 'country' => 'UAE', 'region' => 'Middle East', 'latitude' => 25.1167, 'longitude' => 56.3500, 'type' => 'Port', 'major_port' => true],
            ['name' => 'Mumbai', 'country' => 'India', 'region' => 'South Asia', 'latitude' => 19.0760, 'longitude' => 72.8777, 'type' => 'Port', 'major_port' => true],
            ['name' => 'Chennai', 'country' => 'India', 'region' => 'South Asia', 'latitude' => 13.0827, 'longitude' => 80.2707, 'type' => 'Port', 'major_port' => true],
            ['name' => 'Singapore', 'country' => 'Singapore', 'region' => 'Southeast Asia', 'latitude' => 1.2966, 'longitude' => 103.7764, 'type' => 'Port', 'major_port' => true],
            ['name' => 'Rotterdam', 'country' => 'Netherlands', 'region' => 'Europe', 'latitude' => 51.9244, 'longitude' => 4.4777, 'type' => 'Port', 'major_port' => true],
            ['name' => 'Houston', 'country' => 'USA', 'region' => 'North America', 'latitude' => 29.7604, 'longitude' => -95.3698, 'type' => 'Port', 'major_port' => true],
            ['name' => 'Shanghai', 'country' => 'China', 'region' => 'East Asia', 'latitude' => 31.2304, 'longitude' => 121.4737, 'type' => 'Port', 'major_port' => true],
        ];

        foreach ($ports as $portData) {
            Port::create(array_merge($portData, ['user_id' => $user->id]));
        }

        // Create sample vessel classes
        $vesselClasses = [
            ['name' => 'Handysize 30k DWT', 'category' => 'Dry Bulk', 'size_range' => '28,000-35,000 DWT', 'description' => 'Small dry bulk carriers', 'default_speed_kn' => 12.5, 'dwt' => 30000],
            ['name' => 'Handysize 37k DWT', 'category' => 'Dry Bulk', 'size_range' => '35,000-40,000 DWT', 'description' => 'Medium handysize carriers', 'default_speed_kn' => 13.0, 'dwt' => 37000],
            ['name' => 'Supramax 50k DWT', 'category' => 'Dry Bulk', 'size_range' => '45,000-55,000 DWT', 'description' => 'Supramax dry bulk carriers', 'default_speed_kn' => 13.5, 'dwt' => 50000],
            ['name' => 'Supramax 58k DWT', 'category' => 'Dry Bulk', 'size_range' => '55,000-65,000 DWT', 'description' => 'Large supramax carriers', 'default_speed_kn' => 13.5, 'dwt' => 58000],
            ['name' => 'Panamax 75k DWT', 'category' => 'Dry Bulk', 'size_range' => '70,000-80,000 DWT', 'description' => 'Panamax dry bulk carriers', 'default_speed_kn' => 14.0, 'dwt' => 75000],
            ['name' => 'Capesize 180k DWT', 'category' => 'Dry Bulk', 'size_range' => '170,000-200,000 DWT', 'description' => 'Large capesize carriers', 'default_speed_kn' => 14.5, 'dwt' => 180000],
            ['name' => 'MR 37k DWT', 'category' => 'Tankers', 'size_range' => '35,000-40,000 DWT', 'description' => 'Medium range tankers', 'default_speed_kn' => 13.0, 'dwt' => 37000],
            ['name' => 'MR 47k DWT', 'category' => 'Tankers', 'size_range' => '45,000-50,000 DWT', 'description' => 'Large medium range tankers', 'default_speed_kn' => 13.5, 'dwt' => 47000],
            ['name' => 'Aframax 110k DWT', 'category' => 'Tankers', 'size_range' => '105,000-115,000 DWT', 'description' => 'Aframax tankers', 'default_speed_kn' => 14.0, 'dwt' => 110000],
            ['name' => 'VLCC 300k DWT', 'category' => 'Tankers', 'size_range' => '280,000-320,000 DWT', 'description' => 'Very large crude carriers', 'default_speed_kn' => 15.0, 'dwt' => 300000],
        ];

        foreach ($vesselClasses as $vesselData) {
            VesselClass::create(array_merge($vesselData, ['user_id' => $user->id]));
        });

        // Create sample water bodies
        $waterBodies = [
            ['name' => 'Arabian Gulf (Persian Gulf)', 'type' => 'Gulf', 'latitude' => 26.0, 'longitude' => 52.0, 'description' => 'Major oil shipping route'],
            ['name' => 'Arabian Sea', 'type' => 'Sea', 'latitude' => 15.0, 'longitude' => 70.0, 'description' => 'Connects Middle East to India'],
            ['name' => 'Bay of Bengal', 'type' => 'Bay', 'latitude' => 15.0, 'longitude' => 88.0, 'description' => 'Major trade route to India'],
            ['name' => 'Mediterranean Sea', 'type' => 'Sea', 'latitude' => 35.0, 'longitude' => 18.0, 'description' => 'Connects Europe to Middle East'],
            ['name' => 'Red Sea', 'type' => 'Sea', 'latitude' => 22.0, 'longitude' => 38.0, 'description' => 'Suez Canal route'],
            ['name' => 'South China Sea', 'type' => 'Sea', 'latitude' => 12.0, 'longitude' => 110.0, 'description' => 'Major Asian trade route'],
            ['name' => 'North Sea', 'type' => 'Sea', 'latitude' => 56.0, 'longitude' => 3.0, 'description' => 'European oil and gas region'],
        ];

        foreach ($waterBodies as $waterBodyData) {
            WaterBody::create(array_merge($waterBodyData, ['user_id' => $user->id]));
        });

        // Create sample freight rates
        $freightRates = [
            ['pol' => 'Jebel Ali', 'pod' => 'Mumbai', 'vessel_class' => 'Handysize 37k DWT', 'rate' => 15800, 'currency' => 'USD', 'cargo_type' => 'Steel', 'cargo_quantity' => 35000, 'ship_owner' => 'ABC Shipping', 'charterer' => 'XYZ Trading', 'laycan' => '15-20 Jan', 'remarks' => 'Fixed for steel cargo', 'market_condition' => 'High', 'date_recorded' => now()->subDays(1)],
            ['pol' => 'Fujairah', 'pod' => 'Chennai', 'vessel_class' => 'Supramax 58k DWT', 'rate' => 18200, 'currency' => 'USD', 'cargo_type' => 'Coal', 'cargo_quantity' => 55000, 'ship_owner' => 'DEF Maritime', 'charterer' => 'GHI Corp', 'laycan' => '20-25 Jan', 'remarks' => 'Coal cargo to India', 'market_condition' => 'Stable', 'date_recorded' => now()->subDays(2)],
            ['pol' => 'Singapore', 'pod' => 'Rotterdam', 'vessel_class' => 'Panamax 75k DWT', 'rate' => 22100, 'currency' => 'USD', 'cargo_type' => 'Grain', 'cargo_quantity' => 70000, 'ship_owner' => 'JKL Lines', 'charterer' => 'MNO Trading', 'laycan' => '25-30 Jan', 'remarks' => 'Grain cargo to Europe', 'market_condition' => 'High', 'date_recorded' => now()->subDays(3)],
            ['pol' => 'Houston', 'pod' => 'Shanghai', 'vessel_class' => 'Capesize 180k DWT', 'rate' => 28500, 'currency' => 'USD', 'cargo_type' => 'Iron Ore', 'cargo_quantity' => 170000, 'ship_owner' => 'PQR Shipping', 'charterer' => 'STU Corp', 'laycan' => '30 Jan - 5 Feb', 'remarks' => 'Iron ore to China', 'market_condition' => 'Stable', 'date_recorded' => now()->subDays(4)],
        ];

        foreach ($freightRates as $rateData) {
            FreightRate::create(array_merge($rateData, ['user_id' => $user->id]));
        }
    }
}
