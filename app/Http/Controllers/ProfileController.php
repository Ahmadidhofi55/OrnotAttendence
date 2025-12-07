<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
// Pastikan model ini di-import

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $user->load('position.division', 'office');
        $startOfMonth = Carbon::now()->startOfMonth();
        $today        = Carbon::today();

        $totalWorkingDays = 0;
        $period           = \Carbon\CarbonPeriod::create($startOfMonth, $today);
        foreach ($period as $date) {
            if (! $date->isWeekend()) {
                $totalWorkingDays++;
            }
        }

        $presentDays = Attendance::where('user_id', $user->id)
            ->whereBetween('date', [$startOfMonth, $today])
            ->count();

        $attendanceRate = $totalWorkingDays > 0
            ? round(($presentDays / $totalWorkingDays) * 100)
            : 0;

        $pendingRequestsCount = LeaveRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();
        $recentActivities = [];
        if (class_exists(ActivityLog::class)) {
            $recentActivities = ActivityLog::where('user_id', $user->id)
                ->latest()
                ->limit(5)
                ->get();
        }

        return view('admin.profile.index', compact(
            'user',
            'attendanceRate',
            'pendingRequestsCount',
            'recentActivities'
        ));
    }

    /**
     * Update General Information (Name, Email, Contact).
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone'   => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        // Update user directly with validated data
        $user->update($validated);

        // LOGGING
        ActivityLog::record(
            'Update Profile',
            "Updated general profile information for {$user->name}."
        );

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Update Password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            // Laravel's built-in rule checks if current_password matches DB
            'current_password' => ['required', 'current_password'],
            // Ensures complexity and confirmation check
            'password'         => ['required', 'confirmed', Password::defaults()],
        ]);

        // Update password
        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        // LOGGING
        ActivityLog::record(
            'Change Password',
            "Successfully changed account password."
        );

        return back()->with('success', 'Password changed successfully!');
    }
}
