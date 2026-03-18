<?php
namespace App\Services;

use App\Models\RoomType;
use App\Models\Inventory;
use App\Models\Booking;
use App\Models\Discount;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class SearchService
{
    public function search($checkIn, $checkOut, $guests, $mealPlan)
    {
        $checkIn = Carbon::parse($checkIn);
        $checkOut = Carbon::parse($checkOut);

        $roomTypes = RoomType::all();
        $results = [];

        foreach ($roomTypes as $room) {

            if ($guests > $room->capacity) {
                continue;
            }

            // REAL AVAILABILITY (inventory - bookings)
            $availableRooms = $this->getAvailability($room->id, $checkIn, $checkOut);

            $isAvailable = $availableRooms > 0;

            // PRICE
            $total = Inventory::where('room_type_id', $room->id)
                ->whereBetween('date', [$checkIn, $checkOut->copy()->subDay()])
                ->sum('base_price');

            // MEAL PLAN
            $days = $checkIn->diffInDays($checkOut);

            if ($mealPlan === 'breakfast') {
                $total += ($days * 500); // fixed breakfast cost
            }

            // DISCOUNTS
            $total = $this->applyDiscounts($total, $checkIn, $checkOut);

            $results[] = [
                'room_type' => $room->name,
                'available' => $isAvailable,
                'price' => $isAvailable ? number_format($total, 2) : null,
                'meal_plan' => $mealPlan
            ];
        }

        return $results;
    }

    private function getAvailability($roomTypeId, $checkIn, $checkOut)
    {
        $period = CarbonPeriod::create($checkIn, $checkOut->copy()->subDay());

        $minAvailable = PHP_INT_MAX;

        foreach ($period as $date) {

            $inventory = Inventory::where('room_type_id', $roomTypeId)
                ->where('date', $date->toDateString())
                ->value('available_rooms');

            $booked = Booking::where('room_type_id', $roomTypeId)
                ->where('check_in', '<=', $date)
                ->where('check_out', '>', $date)
                ->sum('rooms_booked');

            $available = $inventory - $booked;

            $minAvailable = min($minAvailable, $available);
        }

        return $minAvailable;
    }

    private function applyDiscounts($total, $checkIn, $checkOut)
    {
        $days = $checkIn->diffInDays($checkOut);
        $daysBefore = now()->diffInDays($checkIn);

        $discounts = Discount::all();

        foreach ($discounts as $discount) {

            if (
                $discount->type === 'long_stay' &&
                $discount->min_days &&
                $days >= $discount->min_days
            ) {
                $total -= ($total * $discount->value / 100);
            }

            if (
                $discount->type === 'last_minute' &&
                $discount->days_before_checkin !== null &&
                $daysBefore <= $discount->days_before_checkin
            ) {
                $total -= ($total * $discount->value / 100);
            }
        }

        return $total;
    }
}