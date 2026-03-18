<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;
use App\Models\Inventory;
use App\Models\Booking;
use App\Models\Discount;
use Carbon\Carbon;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Room Types
        $standard = RoomType::create([
            'name' => 'Standard',
            'capacity' => 3,
            'total_rooms' => 5
        ]);

        $deluxe = RoomType::create([
            'name' => 'Deluxe',
            'capacity' => 3,
            'total_rooms' => 5
        ]);

        // 2. March Month Inventory
        $start = Carbon::create(2026, 3, 1);
        $end = Carbon::create(2026, 3, 31);

        while ($start <= $end) {

            foreach ([$standard, $deluxe] as $room) {

                Inventory::create([
                    'room_type_id' => $room->id,
                    'date' => $start->toDateString(),
                    'available_rooms' => 5,
                    'base_price' => rand(2000, 5000)
                ]);
            }

            $start->addDay();
        }

        // 3. Dummy Bookings (reduce availability indirectly)
        Booking::create([
            'room_type_id' => $standard->id,
            'check_in' => '2026-03-10',
            'check_out' => '2026-03-15',
            'rooms_booked' => 3
        ]);

        Booking::create([
            'room_type_id' => $deluxe->id,
            'check_in' => '2026-03-20',
            'check_out' => '2026-03-25',
            'rooms_booked' => 5
        ]);

        // 4. Discounts
        Discount::create([
            'type' => 'long_stay',
            'value' => 10, // 10%
            'min_days' => 5
        ]);

        Discount::create([
            'type' => 'last_minute',
            'value' => 15, // 15%
            'days_before_checkin' => 3
        ]);
    }
}