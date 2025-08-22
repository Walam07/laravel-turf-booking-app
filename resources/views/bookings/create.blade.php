<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book a Turf</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; }
        form { max-width: 600px; margin: 0 auto; padding: 2rem; border: 1px solid #ccc; border-radius: 8px; }
        label, input, select, button { display: block; margin-bottom: 1rem; }
        input, select { width: 100%; padding: 0.5rem; }
        button { padding: 0.75rem 1.5rem; background-color: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <h1>Book a Turf</h1>
    <form action="/bookings" method="POST">
        @csrf

        <div>
            <label for="venue_id">Venue:</label>
            <select name="venue_id" id="venue_id" required>
                <option value="">Select a Venue</option>
                {{-- This loop assumes you are passing venues from the controller --}}
                @foreach ($venues as $venue)
                    <option value="{{ $venue->id }}">{{ $venue->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="start_time">Start Time:</label>
            <input type="datetime-local" name="start_time" id="start_time" required>
        </div>

        <div>
            <label for="end_time">End Time:</label>
            <input type="datetime-local" name="end_time" id="end_time" required>
        </div>

        <button type="submit">Book Now</button>
    </form>

</body>
</html>