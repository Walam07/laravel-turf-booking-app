<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Venue;
use App\Models\Sport;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::all();
        return view('bookings.index', ['bookings' => $bookings]);
    }

    public function create()
    {
        $sports = Sport::all();
        return view('booking_form', ['sports' => $sports]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'venue_id' => 'required|exists:venues,id',
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);
        
        $start_string = $data['date'] . ' ' . $data['start_time'];
        $end_string = $data['date'] . ' ' . $data['end_time'];

        $start = Carbon::parse($start_string);
        $end = Carbon::parse($end_string);

        $venue = Venue::find($data['venue_id']);
        
        $booking = Booking::create([
            'user_id' => 1,
            'venue_id' => $venue->id,
            'start_time' => $start,
            'end_time' => $end,
        ]);

        return redirect()->route('bookings.create')->with('success', 'Your Booking is successful!');
    }
    
    public function getVenues(Request $request)
    {
        $venues = Venue::where('sport_id', $request->sport_id)->get();
        return response()->json($venues);
    }
}