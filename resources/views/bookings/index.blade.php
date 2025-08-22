<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Bookings</title>
</head>
<body>
    <h1>All Bookings</h1>
    <a href="{{ route('bookings.create') }}">Book a Turf</a>
    <br><br>
    <ul>
        @foreach ($bookings as $booking)
            <li>
                Venue ID: {{ $booking->venue_id }} |
                Starts: {{ $booking->start_time }} |
                Ends: {{ $booking->end_time }}
            </li>
        @endforeach
    </ul>
</body>
</html>