<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\ActivityLog; 
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveRequestController extends Controller
{
    /**
     * Display a listing of leave requests.
     */
    public function index(Request $request)
    {
        $query = LeaveRequest::with('user.position.division')->latest();
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        $leaves = $query->paginate(5);

        return view('admin.leaves.index', compact('leaves'));
    }

    /**
     * Show the form for creating a new leave request.
     */
    public function create()
    {
        $employees = User::where('role', 'user')->get();
        return view('admin.leaves.create', compact('employees'));
    }

    /**
     * Store a newly created leave request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'    => 'required|exists:users,id',
            'type'       => 'required|in:cuti,sakit,izin',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'required|string|max:500',
            'attachment' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        $daysCount = $this->calculateWorkingDays($request->start_date, $request->end_date);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave_attachments', 'public');
        }

        $leave = LeaveRequest::create([
            'user_id'    => $request->user_id,
            'type'       => $request->type,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'days_count' => $daysCount,
            'reason'     => $request->reason,
            'attachment' => $attachmentPath,
            'status'     => 'pending',
        ]);

        $user = User::find($request->user_id);
        ActivityLog::record(
            'Submit Leave',
            "Submitted {$request->type} request for {$user->name} ({$daysCount} days)"
        );

        return redirect()->route('admin.leaves.index')
            ->with('success', 'Leave request submitted successfully!');
    }

    /**
     * Display the specified leave request (For Approval).
     */
    public function show($id)
    {
        $leave = LeaveRequest::with([
            'user',
            'user.position.division',
            'approver',
        ])->findOrFail($id);

        return view('admin.leaves.show', compact('leave'));
    }

    /**
     * Approve or Reject Logic.
     */
    public function updateStatus(Request $request, LeaveRequest $leave)
    {
        $request->validate([
            'status'           => 'required|in:approved,rejected',
            'rejection_reason' => 'required_if:status,rejected',
        ]);

        if ($request->status == 'approved' && $leave->status == 'pending') {
            if ($leave->type == 'cuti') {
                $user = $leave->user;
                if ($user->leave_balance < $leave->days_count) {
                    return back()->with('error', 'Insufficient leave balance!');
                }
                $user->decrement('leave_balance', $leave->days_count);
            }
        }

        $leave->update([
            'status'           => $request->status,
            'approved_by'      => Auth::id(),
            'rejection_reason' => $request->rejection_reason ?? null,
        ]);

        $action = ucfirst($request->status) . ' Leave';
        ActivityLog::record(
            $action,
            "{$action} request for {$leave->user->name} ({$leave->type})"
        );

        return back()->with('success', 'Leave status updated to ' . ucfirst($request->status));
    }

    /**
     * Helper to calculate working days.
     */
    private function calculateWorkingDays($start, $end)
    {
        $startDate = Carbon::parse($start);
        $endDate   = Carbon::parse($end);
        $period    = CarbonPeriod::create($startDate, $endDate);

        // Ensure Holiday model exists and table is seeded
        $holidays  = Holiday::whereYear('holiday_date', date('Y'))->pluck('holiday_date')->toArray();

        $days = 0;
        foreach ($period as $date) {
            if (!$date->isWeekend() && !in_array($date->format('Y-m-d'), $holidays)) {
                $days++;
            }
        }
        return $days;
    }
}
