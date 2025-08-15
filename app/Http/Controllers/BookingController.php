<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()
            ->bookings()
            ->with('event')
            ->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'seats' => 'required|integer|min:1',
        ]);

        $event = Event::find($validated['event_id']);

        if ($event->available_seats < $validated['seats']) {
            return response()->json(['error' => 'Not enough seats available'], 400);
        }

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'event_id' => $event->id,
            'seats' => $validated['seats']
        ]);

        $event->available_seats -= $validated['seats'];
        $event->save();

        return response()->json($booking, 201);
    }
}
