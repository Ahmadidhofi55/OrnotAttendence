<?php

namespace App\Http\Controllers;

use App\Models\QrToken;
use App\Models\User;
use App\Models\ActivityLog; 
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QrTokenController extends Controller
{
    public function index(Request $request)
    {
        $query = QrToken::with('user')->latest();

        if ($request->has('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $tokens = $query->paginate(10); // Standardized to 10

        return view('admin.qr_tokens.index', compact('tokens'));
    }

    public function create()
    {
        $employees = User::where('role', 'user')->where('is_active', true)->get();
        return view('admin.qr_tokens.create', compact('employees'));
    }

    /**
     * Generate the token.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'          => 'required|exists:users,id',
            'validity_minutes' => 'required|integer|min:1|max:60',
        ]);

        $nonce = Str::random(32);

        $token = QrToken::create([
            'user_id'    => $request->user_id,
            'nonce'      => $nonce,
            'expires_at' => now()->addMinutes((int) $request->validity_minutes),
        ]);

        $user = User::find($request->user_id);
        ActivityLog::record(
            'Generate Token',
            "Generated new QR token for {$user->name}, valid for {$request->validity_minutes} minutes."
        );

        return redirect()->route('admin.qr-tokens.show', $token->id)
            ->with('success', 'Secure QR Token generated successfully!');
    }

    /**
     * Display the QR Code.
     */
    public function show(QrToken $qrToken)
    {
        if (! $qrToken->isValid()) {
            return back()->with('error', 'This QR Token has expired.');
        }
        $qrToken->load('user.position');
        ActivityLog::record(
            'View Token',
            "Accessed QR token details for {$qrToken->user->name}."
        );

        return view('admin.qr_tokens.show', compact('qrToken'));
    }

    public function destroy(QrToken $qrToken)
    {
        $userName = $qrToken->user->name ?? 'Unknown User';

        $qrToken->delete();
        ActivityLog::record(
            'Revoke Token',
            "Manually revoked QR token for {$userName}."
        );

        return back()->with('success', 'Token revoked successfully.');
    }
}
