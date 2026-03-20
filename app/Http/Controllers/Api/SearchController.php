<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoomType;
use App\Models\RatePlan;
use App\Models\Inventory;
use App\Models\Booking;
use App\Models\Discount;
use Carbon\Carbon;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1'
        ]);

        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);

        $dates = [];
        for ($d = $checkIn->copy(); $d < $checkOut; $d->addDay()) {
            $dates[] = $d->format('Y-m-d');
        }

        $rooms = RoomType::with('ratePlans')->get();
        $response = [];

        foreach ($rooms as $room) {

            // capacity check
            if ($request->guests > $room->capacity) continue;

            $ratePlansData = [];

            foreach ($room->ratePlans as $plan) {

                $totalBase = 0;
                $minAvailable = PHP_INT_MAX;

                foreach ($dates as $date) {

                    $inv = Inventory::where('rate_plan_id', $plan->id)
                        ->where('date', $date)
                        ->first();

                    if (!$inv) {
                        $minAvailable = 0;
                        continue;
                    }

                    $booked = Booking::where('rate_plan_id', $plan->id)
                        ->where('check_in', '<=', $date)
                        ->where('check_out', '>', $date)
                        ->sum('rooms_booked');

                    $available = $inv->total_rooms - $booked;
                    $minAvailable = min($minAvailable, $available);

                    $totalBase += $inv->price;
                }

                $discountTotal = 0;
                $applied = [];

                $discounts = Discount::where('rate_plan_id', $plan->id)->get();

                foreach ($discounts as $disc) {

                    if ($disc->type == 'early_bird') {
                        $daysDiff = now()->diffInDays($checkIn, false);

                        if ($daysDiff >= $disc->days_before) {
                            $amt = ($totalBase * $disc->percentage) / 100;
                            $discountTotal += $amt;

                            $applied[] = [
                                'type' => 'Early Bird',
                                'amount' => round($amt, 2)
                            ];
                        }
                    }

                    if ($disc->type == 'long_stay') {
                        if (count($dates) >= $disc->min_days) {
                            $amt = ($totalBase * $disc->percentage) / 100;
                            $discountTotal += $amt;

                            $applied[] = [
                                'type' => 'Long Stay',
                                'amount' => round($amt, 2)
                            ];
                        }
                    }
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

            $response[] = [
                'room_type' => $room->name,
                'rate_plans' => $ratePlansData
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $response
        ]);
    }
}