<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'clock_in_time',
        'clock_in_lat',
        'clock_in_lng',
        'clock_out_time',
        'clock_out_lat',
        'clock_out_lng',
        'status',
    ];

    protected $casts = [
        'date'          => 'date',
        'clock_in_lat'  => 'float',
        'clock_in_lng'  => 'float',
        'clock_out_lat' => 'float',
        'clock_out_lng' => 'float',
        'clock_in_time' => 'datetime',
        'clock_out_time' => 'datetime',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper to calculate working hours.
     */
    public function getWorkDurationAttribute()
    {
        if ($this->clock_out_time) {
            $start = Carbon::parse($this->clock_in_time);
            $end   = Carbon::parse($this->clock_out_time);
            return $start->diff($end)->format('%Hh %Im');
        }
        return '-';
    }
}
