<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\MfaCodeNotification;
use App\Traits\LogsActivity;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers, LogsActivity;

    protected $redirectTo = '/home';
    protected $maxAttempts = 5;
    protected $decayMinutes = 2;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * After credentials are validated, generate MFA code and redirect
     * to the verification page instead of completing the login.
     */
    protected function authenticated(Request $request, $user)
    {
        // Log the user OUT immediately — they must pass MFA first
        $this->guard()->logout();

        // Generate a 6-digit code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->update([
            'mfa_code'       => $code,
            'mfa_expires_at' => now()->addMinutes(10),
        ]);

        // Send code via email
        $user->notify(new MfaCodeNotification($code));

        // Store user ID in session for the MFA verification step
        $request->session()->put('mfa_user_id', $user->id);
        $request->session()->regenerate();

        return redirect()->route('mfa.verify.form');
    }

    /**
     * Log the user out — invalidate session and regenerate token.
     */
    public function logout(Request $request)
    {
        $user = auth()->user();
        if ($user) {
            $this->logActivity('logout', 'Auth', $user->id, 'User logged out: ' . $user->name . ' (' . $user->email . ')');
        }

        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
