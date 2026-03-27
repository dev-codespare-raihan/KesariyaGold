<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
class SettingsController extends Controller
{
    /**
     * Display the settings dashboard.
     */
    public function SettingsManage()
    {
        $user = auth()->user();
        $user->load('account'); // Eager load the account details
        
        return view('Basic.Dashboard.SettingsManage', compact('user'));
    }

    /**
     * 1. Update Profile (Name & Email)
     */
    public function ManageProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Ensure the email is unique, but ignore their current email!
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        return redirect()->route('SettingsManage')->with('notify', ['type' => 'success', 'message' => 'Your profile information has been successfully updated.']);
    }

    /**
     * 2. Update Password
     */
    public function ManagePassword(Request $request)
    {
        $request->validate([
            // Laravel natively checks if this matches the currently logged-in user's hash!
            'current_password' => ['required', 'current_password'], 
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('SettingsManage')->with('notify', ['type' => 'success', 'message' => 'Your password has been securely changed.']);
    }

    /**
     * 3. Update Bank & Crypto Payout Details
     */
    public function ManageAccount(Request $request)
    {
        $request->validate([
            'bank_name' => ['nullable', 'string', 'max:150'],
            'account_holder_name' => ['nullable', 'string', 'max:150'],
            'account_number' => ['nullable', 'string', 'max:50'],
            'ifsc_code' => ['nullable', 'string', 'max:20'],
            'crypto_wallet_address' => ['nullable', 'string', 'max:100'], 
        ]);

        $user = auth()->user();

        // Flawlessly create or update the 1-to-1 relationship
        $user->account()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'bank_name' => $request->bank_name,
                'account_holder_name' => $request->account_holder_name,
                'account_number' => $request->account_number,
                'ifsc_code' => strtoupper($request->ifsc_code), // Standardize to uppercase
                'crypto_wallet_address' => $request->crypto_wallet_address,
            ]
        );

        return redirect()->route('SettingsManage')->with('notify', ['type' => 'success', 'message' => 'Your payout destination details have been saved.']);
    }
}
