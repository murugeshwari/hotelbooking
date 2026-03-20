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
    public function search($checkIn, $checkOut, $guests)
    {
        $checkIn = Carbon::parse($checkIn);
        $checkOut = Carbon::parse($checkOut);

        $period = CarbonPeriod::create($checkIn, $checkOut->copy()->subDay());

        $rooms = RoomType::with('ratePlans')->get();

        $results = [];

        foreach ($rooms as $room) {

            // capacity check
            if ($guests > $room->capacity) continue;

            $ratePlansData = [];

            foreach ($room->ratePlans as $plan) {

                $minAvailable = PHP_INT_MAX;
                $totalBase = 0;

                foreach ($period as $date) {

                    $inventory = Inventory::where('rate_plan_id', $plan->id)
                        ->where('date', $date->toDateString())
                        ->first();

                    if (!$inventory) {
                        $available = 0;
                    } else {
                        $booked = Booking::where('rate_plan_id', $plan->id)
                            ->where('check_in', '<=', $date)
                            ->where('check_out', '>', $date)
                            ->sum('rooms_booked');

                        $available = $inventory->total_rooms - $booked;
                    }

                    $minAvailable = min($minAvailable, $available);
                    //$totalBase += $inventory ? $inventory->price : 0;
                    if (!$inventory) {
                        $minAvailable = 0;
                        break; // stop calculation if no inventory
                    }

                    $totalBase += $inventory->price;
                }

               // DISCOUNTS
                $discountTotal = 0;
                $applied = [];

                $discounts = Discount::where('rate_plan_id', $plan->id)->get();

                // Decide BEST discount instead of stacking (important)
                $bestDiscountAmount = 0;
                $bestDiscount = null;


                foreach ($discounts as $disc) {

                    $currentDiscount = 0;

                    // Early Bird
                    if ($disc->type === 'early_bird') {
                        $daysBefore = now()->diffInDays($checkIn, false);
                        if ($daysBefore >= $disc->days_before) {
                            $currentDiscount = ($totalBase * $disc->percentage) / 100;
                        }
                    }

                    // Long Stay
                    if ($disc->type === 'long_stay') {
                        $days = $checkIn->diffInDays($checkOut);

                        if ($days >= $disc->min_days) {
                            $currentDiscount = ($totalBase * $disc->percentage) / 100;
                        }
                    }

                    // Pick highest discount (business-safe logic)
                    if ($currentDiscount > $bestDiscountAmount) {
                        $bestDiscountAmount = $currentDiscount;
                        $bestDiscount = [
                            'type' => ucfirst(str_replace('_', ' ', $disc->type)),
                            'percent' => $disc->percentage,
                            'amount' => round($currentDiscount, 2)
                        ];
                    }
                }

                // Final apply
                if ($bestDiscount) {
                    $discountTotal = $bestDiscountAmount;
                    $applied[] = $bestDiscount;
                }

                $final = $totalBase - $discountTotal;

                $ratePlansData[] = [
                    'rate_plan' => $plan->name,
                    'meal' => $plan->meal_type,
                    'available' => $minAvailable > 0,
                    'rooms_left' => $minAvailable,
                    'base_price' => round($totalBase, 2),
                    'discount' => round($discountTotal, 2),
                    'final_price' => round($final, 2),
                    'applied_discounts' => $applied
                ];
            }

            $results[] = [
                'room_type' => $room->name,
                'rate_plans' => $ratePlansData
            ];
        }

        return $results;
    }
}