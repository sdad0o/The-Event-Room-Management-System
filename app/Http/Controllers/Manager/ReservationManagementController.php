<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;

class ReservationManagementController extends Controller
{
    public function pending()
    {
        $reservations = Reservation::with(['user', 'room'])
            ->pending()
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->get();

        return view('manager.reservations.pending', compact('reservations'));
    }

    public function approve(Request $request, Reservation $reservation)
    {
        $request->validate([
            'manager_notes' => 'nullable|string',
        ]);

        $reservation->update([
            'status' => 'approved',
            'manager_id' => auth()->id(),
            'manager_notes' => $request->manager_notes,
        ]);

        return back()->with('success', 'Reservation approved successfully!');
    }

    public function decline(Request $request, Reservation $reservation)
    {
        $request->validate([
            'manager_notes' => 'required|string',
        ]);

        $reservation->update([
            'status' => 'declined',
            'manager_id' => auth()->id(),
            'manager_notes' => $request->manager_notes,
        ]);

        return back()->with('success', 'Reservation declined.');
    }

    public function approved()
    {
        $reservations = Reservation::with(['user', 'room', 'assignedEmployee'])
            ->approved()
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->get();

        $employees = User::role('Employee')->get();

        return view('manager.reservations.approved', compact('reservations', 'employees'));
    }

    public function assignEmployee(Request $request, Reservation $reservation)
    {
        $request->validate([
            'assigned_employee_id' => 'required|exists:users,id',
        ]);

        // Verify the user has Employee role
        $employee = User::findOrFail($request->assigned_employee_id);
        if (!$employee->hasRole('Employee')) {
            return back()->with('error', 'Selected user is not an employee.');
        }

        $reservation->update([
            'assigned_employee_id' => $request->assigned_employee_id,
        ]);

        return back()->with('success', 'Employee assigned successfully!');
    }

    public function schedule()
    {
        $reservations = Reservation::with(['user', 'room', 'assignedEmployee'])
            ->approved()
            ->where('event_date', '>=', today())
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->get();

        return view('manager.schedule.index', compact('reservations'));
    }
}
