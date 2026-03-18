<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoomType;
use App\Models\Inventory;
use App\Models\Booking;
use App\Models\Discount;
use Carbon\Carbon;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        // Validation
        $request->validate([
            'check_in'  => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'guests'    => 'required|integer|min:1|max:3',
        ]);

        $checkIn  = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $guests   = $request->guests;

        $dates = [];
        for ($date = $checkIn->copy(); $date < $checkOut; $date->addDay()) {
            $dates[] = $date->format('Y-m-d');
        }

        $roomTypes = RoomType::all();
        $results = [];

        foreach ($roomTypes as $room) {

            //  Guest capacity check
            if ($guests > $room->capacity) {
                continue;
            }

            $totalBasePrice = 0;
            $minAvailable = PHP_INT_MAX;

            foreach ($dates as $date) {

                $inventory = Inventory::where('room_type_id', $room->id)
                    ->where('date', $date)
                    ->first();

                if (!$inventory) {
                    $minAvailable = 0;
                    continue;
                }

                // bookings count
                $booked = Booking::where('room_type_id', $room->id)
                ->where('check_in', '<=', $date)
                ->where('check_out', '>', $date)
                ->sum('rooms_booked');

                $available = $inventory->total_rooms - $booked;
                $minAvailable = min($minAvailable, $available);

                $totalBasePrice += $inventory->price;
            }

            $isAvailable = $minAvailable > 0;

            //  Discount Logic
            $discountAmount = 0;
            $appliedDiscounts = [];

            $stayDays = count($dates);
            $today = Carbon::today();

            $discounts = Discount::all();

            foreach ($discounts as $discount) {

                // Long Stay
                if ($discount->type == 'long_stay' && $stayDays >= $discount->min_days) {
                    $amount = ($totalBasePrice * $discount->percentage) / 100;
                    $discountAmount += $amount;

                    $appliedDiscounts[] = [
                        'type' => 'Long Stay',
                        'amount' => round($amount, 2)
                    ];
                }

                // Last Minute
                if ($discount->type == 'last_minute') {
                    $daysDiff = $today->diffInDays($checkIn, false);

                    if ($daysDiff <= $discount->days_before) {
                        $amount = ($totalBasePrice * $discount->percentage) / 100;
                        $discountAmount += $amount;

                        $appliedDiscounts[] = [
                            'type' => 'Last Minute',
                            'amount' => round($amount, 2)
                        ];
                    }
                }
            }

            $finalPrice = $totalBasePrice - $discountAmount;

            //  Meal Plans (both together)
            $mealPlans = [
                [
                    'type' => 'Room Only',
                    'price' => round($finalPrice, 2),
                ],
                [
                    'type' => 'Breakfast Included',
                    'price' => round($finalPrice + 500, 2), // adjust logic if needed
                ]
            ];

            $results[] = [
                'room_type' => $room->name,
                'available' => $isAvailable,
                'rooms_left' => $minAvailable,
                'base_price' => round($totalBasePrice, 2),
                'discount_total' => round($discountAmount, 2),
                'final_price' => round($finalPrice, 2),
                'discounts' => $appliedDiscounts,
                'meal_plans' => $mealPlans
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $results
        ]);
    }
}