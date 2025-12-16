<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['room', 'manager', 'assignedEmployee'])
            ->where('user_id', auth()->id())
            ->orderBy('event_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get();

        return view('user.reservations.index', compact('reservations'));
    }

    public function create()
    {
        $rooms = Room::all();
        return view('user.reservations.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'event_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'event_title' => 'required|string|max:255',
            'event_description' => 'nullable|string',
            'special_needs' => 'nullable|string',
        ]);

        // Check for conflicts
        if (Reservation::hasConflict(
            $validated['room_id'],
            $validated['event_date'],
            $validated['start_time'],
            $validated['end_time']
        )) {
            return back()
                ->withInput()
                ->with('error', 'Room is reserved during this time. Please choose a different time slot.');
        }

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        Reservation::create($validated);

        return redirect()->route('user.reservations.index')
            ->with('success', 'Reservation request submitted successfully! Waiting for manager approval.');
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'event_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'exclude_id' => 'nullable|exists:reservations,id',
        ]);

        $hasConflict = Reservation::hasConflict(
            $request->room_id,
            $request->event_date,
            $request->start_time,
            $request->end_time,
            $request->exclude_id
        );

        return response()->json([
            'available' => !$hasConflict,
            'message' => $hasConflict 
                ? 'Room is reserved during this time' 
                : 'Room is available'
        ]);
    }

    public function destroy(Reservation $reservation)
    {
        // Only allow canceling own pending reservations
        if ($reservation->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Only pending reservations can be canceled.');
        }

        $reservation->delete();

        return redirect()->route('user.reservations.index')
            ->with('success', 'Reservation canceled successfully.');
    }
}
