<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Investment;
use App\Models\InvestmentRemark;
use App\Models\InvestmentWallet;
use App\Models\User;
use Illuminate\Http\Request;

class AdminInvestmentController extends Controller
{
    public function AdminAllInvestments(Request $request)
    {
        // 1. Start the query and Eager Load the user to prevent N+1 database crashes
        $query = Investment::with('user');

        // 2. Production-Grade Search (Searches User Name, Kesariya ID, or Trx ID)
        $query->when($request->search, function ($q) use ($request) {
            $q->where(function ($subQuery) use ($request) {
                $subQuery->whereHas('user', function ($userQuery) use ($request) {
                    $userQuery->where('name', 'like', '%' . $request->search . '%')
                        ->orWhere('referral_code', 'like', '%' . $request->search . '%');
                })->orWhere('tnx_id', 'like', '%' . $request->search . '%');
            });
        });

        // 3. Status Filter Dropdown
        $query->when($request->status, function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        // 4. Paginate results and keep the search URL parameters active
        $investments = $query->latest()->paginate(15)->withQueryString();

        // 5. Calculate Live Financial Stats for the Admin Dashboard Cards
        $stats = [
            'total_active_amount' => Investment::where('status', 'active')->sum('amount') ?? 0,
            'total_roi_generated' => InvestmentWallet::sum('locked_balance') ?? 0,
            'active_contracts' => Investment::where('status', 'active')->count() ?? 0,
        ];

        return view('Admin.AdminDashboard.AdminInvestments', compact('investments', 'stats'));
    }

    public function AdminSpecificInvestment(Investment $investment)
    {
        // $investment->load('user');
        $investment->load(['user', 'remarks']);
        $earnings = $investment->earnings()->latest()->paginate(15);
        return view('Admin.AdminDashboard.AdminSpecificInvestment', compact('investment', 'earnings'));
    }

    public function AdminSpecificInvestmentStatusUpdate(Request $request, Investment $investment)
    {
        $request->validate([
            'status' => 'required|in:active,completed,stop'
        ]);
        try {
            $investment->update([
                'status' => $request->status
            ]);
            return redirect()->route('Admin.AdminSpecificInvestment', $investment)->with('notify', ['type' => 'success', 'message' => 'Investment status updated successfully.']);
        } catch (\Throwable $th) {
            return redirect()->route('Admin.AdminSpecificInvestment', $investment)->with('notify', ['type' => 'error', 'message' => 'Server Error : During Investment Update']);

        }
    }

    public function AdminPendingInvestments(Request $request)
    {
        $query = Investment::with('user')->where('status', 'pending');

        // Allow searching by name, ID, or Trx ID within the pending list
        $query->when($request->search, function ($q) use ($request) {
            $q->where(function ($subQuery) use ($request) {
                $subQuery->whereHas('user', function ($userQuery) use ($request) {
                    $userQuery->where('name', 'like', '%' . $request->search . '%')
                        ->orWhere('referral_code', 'like', '%' . $request->search . '%');
                })->orWhere('transaction_id', 'like', '%' . $request->search . '%');
            });
        });

        $pendingInvestments = $query->oldest()->paginate(15)->withQueryString();

        return view('Admin.AdminDashboard.AdminPendingInvestments', compact('pendingInvestments'));
    }

    public function AdminPendingInvestmentApprove(Investment $investment)
    {
        if ($investment->status !== 'pending') {
            return redirect()->route('Admin.AdminPendingInvestments')->with('notify', ['type' => 'error', 'message' => 'This investment is no longer pending.']);
        }
        try {
            $investment->update([
                'status' => 'active',
            ]);

            return redirect()->route('Admin.AdminPendingInvestments')->with('notify', ['type' => 'success', 'message' => 'Investment approved! The ROI contract is now active.']);
        } catch (\Throwable $th) {
            return redirect()->route('Admin.AdminPendingInvestments')->with('notify', ['type' => 'error', 'message' => 'Server Error During Investment Approval !']);
        }
    }

    public function AdminPendingInvestmentReject(Investment $investment)
    {
        if ($investment->status !== 'pending') {
            return redirect()->route('Admin.AdminPendingInvestments')->with('notify', ['type' => 'error', 'message' => 'This investment is no longer pending.']);
        }
        try {
            $investment->update([
                'status' => 'reject',
            ]);
            return redirect()->route('Admin.AdminPendingInvestments')->with('notify', ['type' => 'warning', 'message' => 'Investment request has been rejected.']);
        } catch (\Throwable $th) {
            return redirect()->route('Admin.AdminPendingInvestments')->with('notify', ['type' => 'error', 'message' => 'Server Error : During Investment Rejection !']);
        }

    }

    public function AdminNewInvestment()
    {
        $users = User::select('id', 'name', 'email', 'referral_code')->get();
        return view('Admin.AdminDashboard.AdminNewInvestment', compact('users'));
    }

    public function AdminNewInvestmentStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1000',
            'transaction_id' => 'required|string',
            'status' => 'required|in:pending,active',
            'receipt_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'payment_screenshot' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // THE CHECKER: Prevent new investment if an active or expired booking exists
        // $existingBooking = Booking::where('user_id', $request->user_id)
        //     ->whereIn('status', ['active', 'expired'])
        //     ->first();

        // if ($existingBooking) {
        //     return redirect()->back()
        //         ->withInput() // Keeps the data the admin already typed
        //         ->with('notify', [
        //             'type' => 'error',
        //             'message' => "This user already has an {$existingBooking->status} booking. Please use the 'Upgrade Booking' feature instead of creating a new investment."
        //         ]);
        // }

        try {
            $receiptPath = null;
            $screenshotPath = null;

            // Handle Receipt Image Upload
            if ($request->hasFile('receipt_image')) {
                $receiptPath = $request->file('receipt_image')->store('investments/receipts', 'public');
            }

            // Handle Payment Screenshot Upload
            if ($request->hasFile('payment_screenshot')) {
                $screenshotPath = $request->file('payment_screenshot')->store('investments/screenshots', 'public');
            }

            $investment = Investment::create([
                'user_id' => $request->user_id,
                'amount' => $request->amount,
                'tnx_id' => $request->transaction_id,
                'status' => $request->status,
                'receipt_image' => $receiptPath,
                'payment_screenshot' => $screenshotPath,
            ]);

            $investment->load('user');

            return redirect()->route('Admin.AdminNewInvestment')
                ->with('notify', ['type' => 'success', 'message' => 'Investment manually created and user notified!']);

        } catch (\Throwable $th) {
            return redirect()->back()
                ->withInput()
                ->with('notify', ['type' => 'error', 'message' => 'Server Error: Investment could not be created!']);
        }
    }

    // public function AdminNewInvestmentStore(Request $request)
    // {
    //     $request->validate([
    //         'user_id' => 'required|exists:users,id',
    //         'amount' => 'required|numeric|min:1000',
    //         'transaction_id' => 'required|string',
    //         'status' => 'required|in:pending,active'
    //     ]);

    //     // THE CHECKER: Prevent new investment if an active or expired booking exists
    //     $existingBooking = Booking::where('user_id', $request->user_id)
    //         ->whereIn('status', ['active', 'expired'])
    //         ->first();

    //     if ($existingBooking) {
    //         return redirect()->back()
    //             ->withInput() // Keeps the data the admin already typed
    //             ->with('notify', [
    //                 'type' => 'error',
    //                 'message' => "This user already has an {$existingBooking->status} booking. Please use the 'Upgrade Booking' feature instead of creating a new investment."
    //             ]);
    //     }

    //     try {
    //         $investment = Investment::create([
    //             'user_id' => $request->user_id,
    //             'amount' => $request->amount,
    //             'tnx_id' => $request->transaction_id,
    //             'status' => $request->status,
    //         ]);

    //         $investment->load('user');

    //         return redirect()->route('Admin.AdminNewInvestment')
    //             ->with('notify', ['type' => 'success', 'message' => 'Investment manually created and user notified!']);

    //     } catch (\Throwable $th) {

    //         return redirect()->back()
    //             ->withInput()
    //             ->with('notify', ['type' => 'error', 'message' => 'Server Error: Investment could not be created!']);
    //     }
    // }

    public function storeRemark(Request $request, $investment_id)
    {
        $request->validate([
            'remark' => 'required|string|max:1000'
        ]);

        InvestmentRemark::create([
            'investment_id' => $investment_id,
            'remark' => $request->remark
        ]);

        return back()->with('notify', [
            'type' => 'success',
            'message' => 'Remark securely attached to investment timeline.'
        ]);
    }
}
