<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Attendance;
use App\Models\ActivityLog;
use App\Models\LeaveRequest;

class AdminController extends Controller
{
   public function index()
    {
        $today = Carbon::today();
        $totalEmployees = User::where('role', 'user')->where('is_active', true)->count();
        $attendanceToday = Attendance::whereDate('date', $today)->get();
        $presentCount = $attendanceToday->count();
        $lateCount = $attendanceToday->where('status', 'late')->count();
        $attendancePercentage = $totalEmployees > 0 ? round(($presentCount / $totalEmployees) * 100) : 0;
        $yesterdayPresent = Attendance::whereDate('date', Carbon::yesterday())->count();
        $trend = $presentCount - $yesterdayPresent;
        $trendText = $trend >= 0 ? "+{$trend}% since yesterday" : "{$trend}% since yesterday";
        $onLeaveCount = LeaveRequest::where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();

        $pendingRequests = LeaveRequest::with('user.position')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->limit(5)
            ->get();

        $pendingCount = LeaveRequest::where('status', 'pending')->count();

        $liveAttendance = Attendance::with('user.position')
            ->whereDate('date', $today)
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        $recentActivities = class_exists(ActivityLog::class)
            ? ActivityLog::with('user')->latest()->limit(3)->get()
            : collect([]);

        return view('admin.dashboard', compact(
            'totalEmployees',
            'presentCount',
            'lateCount',
            'onLeaveCount',
            'attendancePercentage',
            'trendText',
            'trend',
            'pendingRequests',
            'pendingCount',
            'liveAttendance',
            'recentActivities'
        ));
    }
}
