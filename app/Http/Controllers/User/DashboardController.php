<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending' => Reservation::where('user_id', auth()->id())->pending()->count(),
            'approved' => Reservation::where('user_id', auth()->id())->approved()->count(),
            'declined' => Reservation::where('user_id', auth()->id())->declined()->count(),
        ];

        $upcoming = Reservation::with(['room', 'assignedEmployee'])
            ->where('user_id', auth()->id())
            ->where('status', 'approved')
            ->where('event_date', '>=', today())
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->take(5)
            ->get();

        return view('user.dashboard', compact('stats', 'upcoming'));
    }
}
