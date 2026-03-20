<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;
use App\Models\RatePlan;
use App\Models\Inventory;
use App\Models\Discount;
use Carbon\Carbon;

class HotelSeeder extends Seeder
{
    public function run()
    {
        // 🔹 Room Types
        $standard = RoomType::create([
            'name' => 'Standard',
            'capacity' => 3
        ]);

        $deluxe = RoomType::create([
            'name' => 'Deluxe',
            'capacity' => 4
        ]);

        // 🔹 Rate Plans
        $standardEP = RatePlan::create([
            'room_type_id' => $standard->id,
            'name' => 'EP',
            'meal_type' => 'Room Only'
        ]);

        $standardCP = RatePlan::create([
            'room_type_id' => $standard->id,
            'name' => 'CP',
            'meal_type' => 'Breakfast Included'
        ]);

        $deluxeCP = RatePlan::create([
            'room_type_id' => $deluxe->id,
            'name' => 'CP',
            'meal_type' => 'Breakfast Included'
        ]);

        $deluxeMAP = RatePlan::create([
            'room_type_id' => $deluxe->id,
            'name' => 'MAP',
            'meal_type' => 'All Meals Included'
        ]);

        // 🔹 Inventory for 30 days
        $start = Carbon::today();

        for ($i = 0; $i < 30; $i++) {

            $date = $start->copy()->addDays($i);

            // Standard EP
            Inventory::create([
                'rate_plan_id' => $standardEP->id,
                'date' => $date,
                'total_rooms' => 5,
                'price' => rand(1800, 2200)
            ]);

            // Standard CP
            Inventory::create([
                'rate_plan_id' => $standardCP->id,
                'date' => $date,
                'total_rooms' => 5,
                'price' => rand(2200, 2600)
            ]);

            // Deluxe CP
            Inventory::create([
                'rate_plan_id' => $deluxeCP->id,
                'date' => $date,
                'total_rooms' => 5,
                'price' => rand(3000, 3500)
            ]);

            // Deluxe MAP
            Inventory::create([
                'rate_plan_id' => $deluxeMAP->id,
                'date' => $date,
                'total_rooms' => 5,
                'price' => rand(3800, 4500)
            ]);
        }

        // 🔹 Discounts

        // EP → 5% early bird
        Discount::create([
            'rate_plan_id' => $standardEP->id,
            'type' => 'early_bird',
            'percentage' => 5,
            'days_before' => 5
        ]);

        // CP → 10%
        Discount::create([
            'rate_plan_id' => $standardCP->id,
            'type' => 'early_bird',
            'percentage' => 10,
            'days_before' => 5
        ]);

        Discount::create([
            'rate_plan_id' => $deluxeCP->id,
            'type' => 'early_bird',
            'percentage' => 10,
            'days_before' => 5
        ]);

        // MAP → 10%
        Discount::create([
            'rate_plan_id' => $deluxeMAP->id,
            'type' => 'early_bird',
            'percentage' => 10,
            'days_before' => 5
        ]);
    }
}