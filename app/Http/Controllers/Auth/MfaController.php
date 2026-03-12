<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Traits\LogsActivity;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MfaController extends Controller
{
    use LogsActivity;

    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the MFA verification form.
     */
    public function showVerifyForm(Request $request)
    {
        if (!$request->session()->has('mfa_user_id')) {
            return redirect()->route('login');
        }

        $user = User::find($request->session()->get('mfa_user_id'));
        if (!$user) {
            return redirect()->route('login');
        }

        $maskedEmail = $this->maskEmail($user->email);

        return view('auth.mfa-verify', compact('maskedEmail'));
    }

    /**
     * Verify the MFA code entered by user.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'mfa_code' => 'required|string|size:6',
        ]);

        $userId = $request->session()->get('mfa_user_id');
        if (!$userId) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Session expired. Please login again.']);
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'User not found.']);
        }

        // Check if code has expired
        if (!$user->mfa_expires_at || Carbon::parse($user->mfa_expires_at)->isPast()) {
            $user->update(['mfa_code' => null, 'mfa_expires_at' => null]);
            return redirect()->route('login')
                ->withErrors(['email' => 'Verification code has expired. Please login again.']);
        }

        // Verify the code using timing-safe comparison
        if (!hash_equals($user->mfa_code, $request->mfa_code)) {
            return back()->withErrors(['mfa_code' => 'Invalid verification code. Please try again.']);
        }

        // Clear the MFA code
        $user->update(['mfa_code' => null, 'mfa_expires_at' => null]);

        // Clear session MFA data
        $request->session()->forget(['mfa_user_id', 'mfa_remember']);

        // Log the user in
        Auth::login($user, $request->session()->get('mfa_remember', false));
        $request->session()->regenerate();

        $this->logActivity('login', 'Auth', $user->id, 'User logged in (MFA verified): ' . $user->name . ' (' . $user->email . ')');

        return redirect()->intended('/home');
    }

    /**
     * Resend the MFA code.
     */
    public function resend(Request $request)
    {
        $userId = $request->session()->get('mfa_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        // Rate limit: only allow resend if previous code is older than 60 seconds
        if ($user->mfa_expires_at) {
            $codeCreatedAt = Carbon::parse($user->mfa_expires_at)->subMinutes(10);
            if ($codeCreatedAt->diffInSeconds(now()) < 60) {
                return back()->with('warning', 'Please wait before requesting a new code.');
            }
        }

        // Generate new code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->update([
            'mfa_code' => $code,
            'mfa_expires_at' => now()->addMinutes(10),
        ]);

        // Send email
        $user->notify(new \App\Notifications\MfaCodeNotification($code));

        return back()->with('success', 'A new verification code has been sent to your email.');
    }

    /**
     * Mask email for display (e.g., r***@gmail.com)
     */
    private function maskEmail($email)
    {
        $parts = explode('@', $email);
        $name = $parts[0];
        $domain = $parts[1];
        $masked = substr($name, 0, 1) . str_repeat('*', max(strlen($name) - 1, 2));
        return $masked . '@' . $domain;
    }
}
