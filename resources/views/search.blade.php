<!DOCTYPE html>
<html>
<head>
    <title>Hotel Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-5xl mx-auto mt-10">

    <h1 class="text-3xl font-bold mb-6">Hotel Booking Search</h1>

    <!-- SEARCH CARD -->
    <div class="bg-white p-6 rounded-2xl shadow-md">
        <form method="GET" action="{{ url('/search') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">

            <div>
                <label class="text-sm font-medium">Check In</label>
                <input type="date" name="check_in"
                    value="{{ $check_in ?? now()->format('Y-m-d') }}"
                    class="w-full border rounded-lg p-2 mt-1" required>
            </div>

            <div>
                <label class="text-sm font-medium">Check Out</label>
                <input type="date" name="check_out"
                    value="{{ $check_out ?? now()->addDay()->format('Y-m-d') }}"
                    class="w-full border rounded-lg p-2 mt-1" required>
            </div>

                       <div>
                <label class="text-sm font-medium">Guests</label>
                <input type="number" name="guests" min="1" max="4"
                    value="{{ $guests ?? 1 }}"
                    class="w-full border rounded-lg p-2 mt-1"
                    required>
            </div>

            <div>
                <label class="text-sm font-medium">Meal Plan</label>
                <select name="meal_plan"
                    class="w-full border rounded-lg p-2 mt-1">
                    <option value="room_only" {{ ($meal_plan ?? '') == 'room_only' ? 'selected' : '' }}>Room Only</option>
                    <option value="breakfast" {{ ($meal_plan ?? '') == 'breakfast' ? 'selected' : '' }}>Breakfast</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg w-full">
                    Search
                </button>
                <a href="{{ url('/') }}" class="text-sm text-gray-500 underline">Clear</a>
            </div>

        </form>
    </div>

    <!-- RESULTS -->
@if(isset($results))
<div class="mt-10">
    <h2 class="text-2xl font-bold mb-6">Available Rooms</h2>

    <div class="grid md:grid-cols-2 gap-8">

        @foreach($results as $room)
        <div class="bg-white rounded-2xl shadow-lg p-6">

            <!-- ROOM TITLE -->
            <h3 class="text-xl font-bold mb-4 text-gray-800">
                {{ $room['room_type'] }}
            </h3>

            <!-- RATE PLANS -->
            <div class="space-y-4">

                @foreach($room['rate_plans'] as $plan)
                <div class="border rounded-xl p-4 hover:shadow-md transition">

                    <!-- PLAN HEADER -->
                    <div class="flex justify-between items-center mb-2">
                        <div>
                            <p class="font-semibold text-gray-700">
                                {{ $plan['rate_plan'] }}
                            </p>
                            <p class="text-sm text-gray-500">
                                {{ $plan['meal'] }}
                            </p>
                        </div>

                        <!-- STATUS -->
                        <span class="text-sm px-3 py-1 rounded-full 
                            {{ $plan['available'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $plan['available'] ? 'Available' : 'Sold Out' }}
                        </span>
                    </div>

                    <!-- PRICING -->
                   <div class="mt-3 space-y-1 text-sm">

                    <p class="text-gray-500">
                        Base Price:
                        <span class="font-medium text-gray-800">
                            ₹{{ $plan['base_price'] }}
                        </span>
                    </p>

                   @if($plan['discount'] > 0)
                    <p class="text-green-600 text-sm">
                        Discount ({{ $plan['discount_percent'] ?? 10 }}%): -₹{{ $plan['discount'] }}
                    </p>
                @else
                    <p class="text-gray-400 text-sm">No discounts applied</p>
                @endif

                <hr class="my-2">

                <p class="text-blue-600 font-bold text-lg">
                    Final Price: ₹{{ $plan['final_price'] }}
                </p>

                </div>
                    <!-- CTA -->
                    @if($plan['available'])
                    <button class="mt-3 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                        Select
                    </button>
                    @else
                    <button disabled class="mt-3 w-full bg-gray-300 text-gray-600 py-2 rounded-lg cursor-not-allowed">
                        Sold Out
                    </button>
                    @endif

                </div>
                @endforeach

            </div>
        </div>
        @endforeach

    </div>
</div>
@endif

</div>

</body>
</html>