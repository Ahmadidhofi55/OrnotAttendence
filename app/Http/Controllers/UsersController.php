<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use App\Models\QrToken;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class UsersController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', Carbon::today())
            ->first();

        $attendanceCount = Attendance::where('user_id', $user->id)
            ->whereMonth('date', Carbon::now()->month)
            ->count();

        $recentLogs = Attendance::where('user_id', $user->id)
            ->latest('date')
            ->limit(5)
            ->get();

        return view('users.dashboard', compact('user', 'todayAttendance', 'attendanceCount', 'recentLogs'));
    }

    public function attendance()
    {
        $user = Auth::user();

        $attendances = Attendance::where('user_id', $user->id)
            ->latest('date')
            ->paginate(10);

        return view('users.attendence.index', compact('attendances'));
    }

    public function generateQr()
    {
        $user  = Auth::user();
        $nonce = Str::random(32);

        QrToken::create([
            'user_id'    => $user->id,
            'nonce'      => $nonce,
            'expires_at' => now()->addMinutes(2),
        ]);

        return response()->json([
            'status'     => 'success',
            'qr_code'    => $nonce,
            'expires_in' => 120,
        ]);
    }

    public function payslip()
    {
        $user = Auth::user();

        $payrolls = Payroll::where('user_id', $user->id)
            ->latest('month')
            ->paginate(10);

        return view('users.payslip.index', compact('payrolls'));
    }

    public function show($id)
    {
        $payslip = Payroll::findOrFail($id);

        if ($payslip->user_id !== Auth::id()) {
            abort(403, 'You do not have permission to view this payslip.');
        }

        return view('users.payslip.show', compact('payslip'));
    }


    public function leaves()
    {
        $user = Auth::user();

        $requests = LeaveRequest::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('users.leaves.index', compact('requests'));
    }

    /**
     * Display the current user's profile view.
     */
    public function profile(Request $request)
    {
        // Fetch user data with necessary relations for the view
        $user = $request->user();
        $user->load('position.division', 'office');

        return view('users.profile.profile', compact('user'));
    }

    /**
     * Update General Profile Information (General Info).
     * This method takes over the old ProfileController@update logic.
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

        $user->update($validated);

        if (class_exists(ActivityLog::class)) {
            ActivityLog::record(
                'Update Profile',
                "Updated general profile information for {$user->name}."
            );
        }

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Update Password.
     * This method takes over the old ProfileController@updatePassword logic.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        if (class_exists(ActivityLog::class)) {
            ActivityLog::record(
                'Change Password',
                "Successfully changed account password for {$request->user()->name}."
            );
        }

        return back()->with('success', 'Password changed successfully!');
    }
}
