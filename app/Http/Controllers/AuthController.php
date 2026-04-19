<?php

namespace App\Http\Controllers;
use App\Models\UserNetwork;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;

class AuthController extends Controller
{
    public function display_register_page(Request $request)
    {
        $sponsor = null;
        $refCode = $request->query('ref');
        // If a referral code is in the URL, verify it exists in the database
        if ($refCode) {
            $sponsor = User::where('referral_code', $refCode)->first();
        }
        return view('Basic.Auth.register', ['sponsor' => $sponsor]);
    }

    public function display_login_page()
    {
        return view('Basic.Auth.login');
    }

    public function store_user(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'mobile' => 'required|digits:10',
            'password' => 'required|min:6',
            'ref_code' => 'nullable|exists:users,referral_code'
        ]);

        try {
            $referrer = null;
            $referrerId = null;
            if ($request->filled('ref_code')) {
                $referrer = User::where('referral_code', $request->ref_code)->first();
                if ($referrer) {
                    $referrerId = $referrer->id;
                }
            }

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'password' => Hash::make($request->password),
                'referred_by' => $referrerId
            ]);

            if ($referrer != null) {
                $referrer->increment('total_directs');
                $this->buildNetwork($user, $referrer);
            }

            try {
                // Sending Welcome mail to new Users
                Mail::to($user->email)->send(new WelcomeEmail($user));
            } catch (\Throwable $th) {
                Log::error("Mail Sending Failed for {$user->email}: " . $th->getMessage());
                return redirect()->route('display_register_page')->with('notify', [
                    'type' => 'error',
                    'message' => 'Mail Error: ' . $th->getMessage()
                ]);
            }
            return redirect()->route('display_register_page')->with([
                'notify' => ['type' => 'success', 'message' => 'User Registered !'],
                'user' => $user
            ]);
        } catch (\Throwable $th) {
            return redirect()->route('display_register_page')->with('notify', ['type' => 'error', 'message' => 'Server Error !']);
        }

    }

    public function login_process(Request $request)
    {
        $request->validate([
            'userid' => 'required|string',
            'password' => 'required|string'
        ]);

        $loginType = filter_var($request->userid, FILTER_VALIDATE_EMAIL) ? 'email' : 'referral_code';

        $credentials = [
            $loginType => $request->userid,
            'password' => $request->password,
            'active' => 1
        ];

        try {
            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('dashboard');
            }

            return redirect()->route('display_login_page')->with('notify', [
                'type' => 'error',
                'message' => 'Invalid Credentials!'
            ]);

        } catch (\Throwable $th) {
            return redirect()->route('display_login_page')->with('notify', [
                'type' => 'error',
                'message' => 'Server Error: Something went wrong.'
            ]);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('display_login_page')->with('notify', [
            'type' => 'success',
            'message' => 'You have been successfully logged out!'
        ]);
    }

    private function buildNetwork($user, $parent)
    {
        // direct
        UserNetwork::create([
            'ancestor_id' => $parent->id,
            'descendant_id' => $user->id,
            'level' => 1
        ]);

        // inherit ancestors
        $ancestors = UserNetwork::where('descendant_id', $parent->id)->get();

        foreach ($ancestors as $ancestor) {
            UserNetwork::create([
                'ancestor_id' => $ancestor->ancestor_id,
                'descendant_id' => $user->id,
                'level' => $ancestor->level + 1
            ]);
        }
    }

    
}
