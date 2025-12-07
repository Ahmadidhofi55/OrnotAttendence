<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Attendance::with('user')->orderBy('date', 'desc')->orderBy('clock_in_time', 'desc');

        if ($request->has('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('date')) {
            $query->whereDate('date', $request->date);
        }

        $attendances = $query->paginate(10);

        return view('admin.attendances.index', compact('attendances'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Attendance $attendance)
    {
        $attendance->load('user.position.division');
        return view('admin.attendances.show', compact('attendance'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendance $attendance)
    {
        $employeeName = $attendance->user->name ?? 'Unknown Employee';
        $date = $attendance->date->format('Y-m-d');

        ActivityLog::record(
            'Delete Attendance',
            "Deleted attendance record for {$employeeName} on {$date}"
        );

        $attendance->delete();

        return back()->with('success', 'Attendance record deleted successfully.');
    }
}
