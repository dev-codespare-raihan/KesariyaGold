<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function display_admin_login_page(){
        return view('Admin.AdminAuth.AdminLogin');
    }

    public function admin_login_process(Request $request){
        // 1. Validate input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        try {
            if (Auth::guard('admin')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('Admin.AdminDashboard');
            }

            return redirect()->route('Admin.Login')->with(
                'notify',
                [
                    'type' => 'error',
                    'message' => 'Server Error : Invalid Credential'
                ]
            );
        } catch (\Throwable $th) {
            // 3. Fail gracefully
            return redirect()->route('Admin.Login')->with(
                'notify',
                [
                    'type' => 'error',
                    'message' => 'Server Error: Something went wrong.'
                ]
            );
        }
    }
}
