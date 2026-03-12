<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    /**
     * Show the password reset form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string|null  $token
     * @return \Illuminate\View\View
     */
   public function showResetForm(Request $request, $token = null)
{
    return view('auth.passwords.reset', [
        'token' => $token,
        'email' => $request->query('email'), // 👈 REQUIRED
    ]);
}



    /**
     * Handle an incoming password reset request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reset(Request $request)
{
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => [
            'required',
            'string',
            'min:8',           // at least 8 chars
            'regex:/[A-Z]/',   // must contain an uppercase letter
            'regex:/[0-9]/',   // must contain a number
            'regex:/[\W_]/',   // must contain a special character (non-word or underscore)
            'confirmed',
        ],
    ], [
        // Custom validation messages (keeps messages user-friendly)
        'password.min'   => 'Password must be at least :min characters.',
        'password.regex' => 'Password must include at least one uppercase letter, one number, and one special character.',
        'password.confirmed' => 'The password confirmation does not match.',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        }
    );

    if ($status === Password::PASSWORD_RESET) {
    return back()->with('status', 'Your password has been successfully reset. You can now log in.');
}

    // Otherwise return back with error
    return back()->withErrors(['email' => __($status)]);
}

}
