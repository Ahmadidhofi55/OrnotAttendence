<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog; 
use App\Models\User;

class LoginController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if (! $user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if (class_exists(ActivityLog::class)) {
                    ActivityLog::record(
                        'Failed Login',
                        'Attempted login but account is deactivated.',
                        $user->id
                    );
                }

                return back()->withErrors([
                    'email' => 'Your account has been deactivated. Please contact the Admin.',
                ])->onlyInput('email');
            }

            if (class_exists(ActivityLog::class)) {
                ActivityLog::record(
                    'Successful Login',
                    'User logged in successfully.',
                    $user->id
                );
            }

            return $this->redirectBasedOnRole();
        }

        if (class_exists(ActivityLog::class)) {
            $user = User::where('email', $request->email)->first();
            ActivityLog::record(
                'Failed Login',
                'Incorrect credentials provided.',
                $user ? $user->id : null
            );
        }

        return back()->withErrors([
            'email' => 'The email or password you entered is incorrect.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        if (class_exists(ActivityLog::class) && Auth::check()) {
            ActivityLog::record(
                'Logout',
                'User successfully logged out.',
                Auth::id()
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    protected function redirectBasedOnRole()
    {
        $role = Auth::user()->role;
        if ($role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }
        return redirect()->intended(route('user.dashboard'));
    }
}
