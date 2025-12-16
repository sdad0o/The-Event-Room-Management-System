<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Reservation;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms' => Room::count(),
            'pending_requests' => Reservation::pending()->count(),
            'approved_today' => Reservation::approved()
                ->where('event_date', today())
                ->count(),
            'total_users' => User::count(),
            'admins' => User::role('Admin')->count(),
            'managers' => User::role('Manager')->count(),
            'employees' => User::role('Employee')->count(),
            'users' => User::role('User')->count(),
        ];

        $recent_reservations = Reservation::with(['user', 'room'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_reservations'));
    }
}
