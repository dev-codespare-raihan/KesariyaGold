<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use App\Models\User;

class PasswordResetController extends Controller
{
    public function PasswordResetForm()
    {
        return view('Basic.Auth.ForgotPasswordForm');
    }

    /**
     * Send a reset link via Smart Lookup (Kesariya ID or Email).
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'userid' => 'required|string'
        ], [
            'userid.required' => 'Please enter your Kesariya ID or Email.'
        ]);

        $input = $request->userid;
        
        // Smart Lookup: Check if input is an Email format, otherwise treat as Kesariya ID
        if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $input)->first();
        } else {
            $user = User::where('referral_code', $input)->first();
        }

        if (!$user) {
            return back()->withInput()
                ->with('notify', ['type' => 'error', 'message' => 'We could not find an account matching that ID or Email.']);
        }

        // Trigger Laravel's built-in broker using the securely fetched email
        $status = Password::broker()->sendResetLink(
            ['email' => $user->email]
        );

        if ($status == Password::RESET_LINK_SENT) {
            // Security Feature: Mask the email (e.g., jo***@example.com) so the user knows where to look
            $emailParts = explode("@", $user->email);
            $maskedName = substr($emailParts[0], 0, 2) . str_repeat("*", strlen($emailParts[0]) - 2);
            $maskedEmail = $maskedName . "@" . end($emailParts);

            return redirect()->route('PasswordResetForm')->with('notify', [
                'type' => 'success', 
                'message' => "Password reset link sent securely to your registered email ({$maskedEmail})."
            ]);
        }

        return redirect()->route('PasswordResetForm')->with('notify', ['type' => 'error', 'message' => 'Unable to send reset link. Please try again.']);
    }

    public function showResetForm(Request $request, $token = null){
        return view('Basic.Auth.PasswordResetForm')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    /**
     * Reset the given user's password securely.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        // The broker verifies the token, email, and expiration before resetting
        $status = Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            return redirect()->route('display_login_page')->with('notify', ['type' => 'success', 'message' => 'Your password has been successfully reset. Please log in.']);
        }

        return redirect()->route('display_login_page')->with('notify', ['type' => 'error', 'message' => 'Invalid or expired token. Please request a new link.']);
    }
}
