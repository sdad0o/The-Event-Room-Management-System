<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Reservation;

class ScheduleController extends Controller
{
    public function index()
    {
        $assignments = Reservation::with(['user', 'room'])
            ->forEmployee(auth()->id())
            ->where('event_date', '>=', today())
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->get();

        $today_tasks = Reservation::with(['user', 'room'])
            ->forEmployee(auth()->id())
            ->where('event_date', today())
            ->orderBy('start_time')
            ->get();

        return view('employee.schedule.index', compact('assignments', 'today_tasks'));
    }
}
