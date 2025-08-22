<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Turf Booking</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Book Your Turf</h1>
        
            <div class="bg-orange-300 text-pink-900 p-4 rounded-lg mb-4">
                {{ session('success') }} This is test
            </div>
       
        <form method="POST" action="/bookings" class="space-y-6">
            @csrf
            <div>
                <label for="sport" class="block text-sm font-medium text-gray-700">Select a Sport</label>
                <select id="sport" name="sport_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">-- Select a Sport --</option>
                    @foreach ($sports as $sport)
                        <option value="{{ $sport->id }}">{{ $sport->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="venue" class="block text-sm font-medium text-gray-700">Select a Venue</label>
                <select id="venue" name="venue_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">-- Select a Venue --</option>
                </select>
            </div>
            <div class="flex space-x-4">
                <div class="w-1/2">
                    <label for="date" class="block text-sm font-medium text-gray-700">Date</label>
                    <input type="date" id="date" name="date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="w-1/2">
                    <label for="start_time" class="block text-sm font-medium text-gray-700">Start Time</label>
                    <input type="time" id="start_time" name="start_time" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
            <div>
                <label for="end_time" class="block text-sm font-medium text-gray-700">End Time</label>
                <input type="time" id="end_time" name="end_time" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Submit Booking
            </button>
        </form>
    </div>
        <script>
    document.getElementById('sport').addEventListener('change', async function () {
        let sportId = this.value;
        let venueDropdown = document.getElementById('venue');

        // Show loading text
        venueDropdown.innerHTML = '<option>-- Loading Venues --</option>';

        if (!sportId) {
            venueDropdown.innerHTML = '<option>-- Select a Venue --</option>';
            return;
        }

        let venues = await fetch('/venues/' + sportId).then(res => res.json());

        // Reset and add default option
        venueDropdown.innerHTML = '<option>-- Select a Venue --</option>';

        // Add venue options
        venues.forEach(v => {
            venueDropdown.innerHTML += `<option value="${v.id}">${v.name}</option>`;
        });
    });
    </script>

</body>
</html>