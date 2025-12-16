<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'event_date',
        'start_time',
        'end_time',
        'event_title',
        'event_description',
        'special_needs',
        'status',
        'manager_id',
        'manager_notes',
        'assigned_employee_id',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(User::class, 'assigned_employee_id');
    }

    // Query Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeDeclined($query)
    {
        return $query->where('status', 'declined');
    }

    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('assigned_employee_id', $employeeId)
                     ->where('status', 'approved');
    }

    // Conflict Detection
    public static function hasConflict($roomId, $date, $startTime, $endTime, $excludeId = null)
    {
        return static::where('room_id', $roomId)
            ->where('event_date', $date)
            ->where('status', '!=', 'declined')
            ->where(function($query) use ($startTime, $endTime) {
                $query->where('start_time', '<', $endTime)
                      ->where('end_time', '>', $startTime);
            })
            ->when($excludeId, function($q) use ($excludeId) {
                $q->where('id', '!=', $excludeId);
            })
            ->exists();
    }
}
