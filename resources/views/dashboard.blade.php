<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f3f4f6; /* A light gray background */
            margin: 0;
            padding: 2rem;
        }
        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 2rem;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .heading {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #1f2937;
        }
        .success-message {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #34d399;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        .booking-card {
            background-color: #f9fafb;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }
        .booking-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .booking-info h3 {
            font-weight: 600;
            margin: 0;
            color: #1f2937;
        }
        .booking-info p {
            font-size: 0.875rem;
            color: #4b5563;
            margin: 0.25rem 0 0 0;
        }
        .status-badge {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 9999px;
        }
        .status-confirmed {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-cancelled {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .total-amount {
            font-weight: 700;
            color: #1f2937;
            margin-top: 0.25rem;
        }
        .no-bookings {
            color: #4b5563;
        }
    </style>
</head>
<body>
    <div class="container">
        @if (session('success'))
            <div class="success-message">
                <strong>Success!</strong> {{ session('success') }}
            </div>
        @endif

        <h2 class="heading">My Bookings</h2>

        @if (!empty($bookings))
            @foreach ($bookings as $booking)
                <div class="booking-card">
                    <div class="booking-details">
                        <div class="booking-info">
                            <h3>{{ $booking['venue'] }} - {{ $booking['sport'] }}</h3>
                            <p>{{ $booking['date'] }} from {{ $booking['start_time'] }} to {{ $booking['end_time'] }}</p>
                        </div>
                        <div class="booking-status">
                            @if ($booking['status'] === 'CONFIRMED')
                                <span class="status-badge status-confirmed">Confirmed</span>
                            @elseif ($booking['status'] === 'PENDING')
                                <span class="status-badge status-pending">Pending</span>
                            @else
                                <span class="status-badge status-cancelled">Cancelled</span>
                            @endif
                            <p class="total-amount">₹{{ number_format($booking['total_amount'], 2) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <p class="no-bookings">You have no bookings yet.</p>
        @endif
    </div>
</body>
</html>