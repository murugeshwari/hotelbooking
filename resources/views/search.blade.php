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
                <input type="number" name="guests" max="3"
                    value="{{ $guests ?? 1 }}"
                    class="w-full border rounded-lg p-2 mt-1" required>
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
        <div class="mt-8">
            <h2 class="text-xl font-semibold mb-4">Results</h2>

            <div class="grid md:grid-cols-2 gap-6">

                @foreach($results as $room)
                    <div class="bg-white p-5 rounded-2xl shadow-md">

                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-bold">{{ $room['room_type'] }}</h3>

                            @if($room['available'])
                                <span class="text-green-600 font-semibold">Available</span>
                            @else
                                <span class="text-red-600 font-semibold">Sold Out</span>
                            @endif
                        </div>

                        <div class="mt-3 text-sm text-gray-600">
                            Meal Plan:
                            <span class="font-medium text-gray-800">
                                {{ ucfirst(str_replace('_', ' ', $room['meal_plan'])) }}
                            </span>
                        </div>

                        <div class="mt-4">
                            @if($room['available'])
                                <p class="text-2xl font-bold text-blue-600">
                                    ₹{{ $room['price'] }}
                                </p>
                                <p class="text-xs text-gray-500">Total for stay</p>
                            @else
                                <p class="text-gray-400">Not Available</p>
                            @endif
                        </div>

                    </div>
                @endforeach

            </div>
        </div>
    @endif

</div>

</body>
</html>