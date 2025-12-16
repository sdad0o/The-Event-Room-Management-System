<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending_count' => Reservation::pending()->count(),
            'today_events' => Reservation::approved()
                ->where('event_date', today())
                ->count(),
            'upcoming_events' => Reservation::approved()
                ->where('event_date', '>', today())
                ->count(),
            'unassigned' => Reservation::approved()
                ->whereNull('assigned_employee_id')
                ->count(),
        ];

        $pending_reservations = Reservation::with(['user', 'room'])
            ->pending()
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->take(5)
            ->get();

        $today_events = Reservation::with(['user', 'room', 'assignedEmployee'])
            ->approved()
            ->where('event_date', today())
            ->orderBy('start_time')
            ->get();

        return view('manager.dashboard', compact('stats', 'pending_reservations', 'today_events'));
    }
}
