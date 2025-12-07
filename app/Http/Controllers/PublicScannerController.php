<?php

namespace App\Http\Controllers;

use App\Models\QrToken;
use App\Models\Attendance;
use Illuminate\Http\Request;

class PublicScannerController extends Controller
{
    /**
     * Display the scanner page (Kiosk View).
     */
    public function index()
    {
        return view('admin.scan.index');
    }

    public function processScan(Request $request)
    {
        $request->validate([
            'nonce' => 'required|string|max:32',
            'lat'   => 'nullable|numeric',
            'lng'   => 'nullable|numeric',
        ]);

        $scanTime = now();

        // 1. Find Token and Validate
        $token = QrToken::with('user.position')->where('nonce', $request->nonce)->first();

        if (! $token || ! $token->user) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or unknown QR Token.'], 404);
        }

        if (! $token->isValid()) {
            return response()->json(['status' => 'error', 'message' => 'Access Token has expired! Please generate a new one.'], 400);
        }

        // 2. Logic: Clock In or Clock Out?
        $user = $token->user;
        $today = $scanTime->toDateString();

        $todayAttendance = Attendance::where('user_id', $user->id)
                                     ->whereDate('date', $today)
                                     ->first();

        $response = [
            'user_name' => $user->name,
            'user_nik' => $user->nik ?? 'N/A',
            'user_position' => $user->position->name ?? 'N/A',
        ];


        if (! $todayAttendance) {
            // A. CLOCK IN
            Attendance::create([
                'user_id'       => $user->id,
                'date'          => $today,
                'clock_in_time' => $scanTime,
                'clock_in_lat'  => $request->lat ?? 0,
                'clock_in_lng'  => $request->lng ?? 0,
                'status'        => 'present'
            ]);

            $response['status'] = 'success';
            $response['message'] = "Clock-in Recorded! Welcome, " . $user->name;
            $response['type'] = 'in';

        } else {
            // B. CLOCK OUT
            if ($todayAttendance->clock_out_time) {
                return response()->json(['status' => 'error', 'message' => 'You have already clocked out today.'], 400);
            }

            $todayAttendance->update([
                'clock_out_time' => $scanTime,
                'clock_out_lat'  => $request->lng ?? 0,
                'clock_out_lng'  => $request->lng ?? 0,
            ]);

            $response['status'] = 'success';
            $response['message'] = "Clock-out Recorded! Goodbye, " . $user->name;
            $response['type'] = 'out';
        }

        return response()->json($response);
    }
}
