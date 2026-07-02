<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\WithdrawalNotificationMail;
use App\Models\User;
use App\Models\Withdrawal;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\StreamedResponse;


class AdminWithdrawal extends Controller
{
    // public function AdminWithdrawProcess(Request $request)
    // {
    //     $query = Withdrawal::with('user')->where('status', 'pending')
    //         ->whereHas('user', function ($query) {
    //             $query->where('is_blocked', false);
    //         });

    //     if ($request->filled('search')) {
    //         $search = $request->search;
    //         $query->whereHas('user', function ($q) use ($search) {
    //             $q->where('name', 'like', "%{$search}%")
    //                 ->orWhere('email', 'like', "%{$search}%")
    //                 ->orWhere('referral_code', 'like', "%{$search}%");
    //         });
    //     }
    //     if ($request->filled('start_date')) {
    //         $query->whereDate('created_at', '>=', $request->start_date);
    //     }
    //     if ($request->filled('end_date')) {
    //         $query->whereDate('created_at', '<=', $request->end_date);
    //     }
    //     $withdrawals = $query->oldest()->paginate(50);
    //     $withdrawals->appends($request->all());
    //     $alreadyRunToday = Withdrawal::whereDate('created_at', now()->toDateString())->exists();
    //     return view('Admin.AdminDashboard.AdminWithdrawProcess', compact('withdrawals', 'alreadyRunToday'));
    // }

    // public function massGenerate(Request $request)
    // {
    //     // 1. Database-backed Daily Lock check
    //     if (Withdrawal::whereDate('created_at', now()->toDateString())->exists()) {
    //         return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', ['type' => 'error', 'message' => 'Mass withdrawals have already been generated today.']);
    //     }

    //     // 2. Fetch and process users in chunks directly
    //     $query = User::with(['investment_wallet', 'commissionWallet'])
    //         ->where('is_blocked', false)
    //         ->whereHas('investment_wallet', function ($q) {
    //             $q->where('balance', '>', 0); })
    //         ->orWhereHas('commissionWallet', function ($q) {
    //             $q->where('balance', '>', 0); });

    //     $query->chunkById(500, function ($users) {
    //         $withdrawalsData = [];
    //         $investmentWalletIds = [];
    //         $commissionWalletIds = [];
    //         $emailsToSend = [];
    //         $now = now();

    //         foreach ($users as $user) {
    //             $invBal = $user->investment_wallet ? $user->investment_wallet->balance : 0;
    //             $comBal = $user->commissionWallet ? $user->commissionWallet->balance : 0;
    //             $totalGross = $invBal + $comBal;

    //             if ($totalGross > 0) {
    //                 $fee = round($totalGross * 0.10, 2);

    //                 $withdrawalsData[] = [
    //                     'user_id' => $user->id,
    //                     'investment_amount' => $invBal,
    //                     'commission_amount' => $comBal,
    //                     'gross_amount' => $totalGross,
    //                     'admin_fee' => $fee,
    //                     'net_payable' => $totalGross - $fee,
    //                     'status' => 'pending',
    //                     'created_at' => $now,
    //                     'updated_at' => $now,
    //                 ];

    //                 if ($invBal > 0)
    //                     $investmentWalletIds[] = $user->investment_wallet->id;
    //                 if ($comBal > 0)
    //                     $commissionWalletIds[] = $user->commissionWallet->id;

    //                 $emailsToSend[] = [
    //                     'user' => $user,
    //                     'gross' => $totalGross,
    //                     'fee' => $fee,
    //                     'net' => $totalGross - $fee
    //                 ];
    //             }
    //         }

    //         // 3. Execute the bulk database transactions instantly
    //         DB::transaction(function () use ($withdrawalsData, $investmentWalletIds, $commissionWalletIds) {
    //             if (!empty($withdrawalsData))
    //                 Withdrawal::insert($withdrawalsData);
    //             if (!empty($investmentWalletIds))
    //                 DB::table('investment_wallets')->whereIn('id', $investmentWalletIds)->update(['balance' => 0]);
    //             if (!empty($commissionWalletIds))
    //                 DB::table('commission_wallets')->whereIn('id', $commissionWalletIds)->update(['balance' => 0]);
    //         });

    //         try {
    //             foreach ($emailsToSend as $mailData) {
    //                 Mail::to($mailData['user']->email)
    //                     ->queue(new WithdrawalNotificationMail(
    //                         $mailData['user'],
    //                         $mailData['gross'],
    //                         $mailData['fee'],
    //                         $mailData['net'],
    //                         'pending'
    //                     ));
    //             }
    //         } catch (\Throwable $th) {
    //             return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', ['type' => 'warning', 'message' => 'All accounts settled and payouts generated successfully! But Mail Not Sent']);
    //         }
    //     });

    //     return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', ['type' => 'success', 'message' => 'All accounts settled and payouts generated successfully!']);
    // }

    // public function massGenerate(Request $request)
    // {
    //     // 1. Database-backed Daily Lock check
    //     if (Withdrawal::whereDate('created_at', now()->toDateString())->exists()) {
    //         return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //             'type' => 'error', 
    //             'message' => 'Mass withdrawals have already been generated today.'
    //         ]);
    //     }

    //     // 2. Fetch and process users in chunks directly
    //     // SECURITY FIX: Grouped the wallet checks so `is_blocked` applies strictly to ALL conditions.
    //     $query = User::with(['investment_wallet', 'commissionWallet', 'salaryWallet'])
    //         ->where('is_blocked', false)
    //         ->where(function ($query) {
    //             $query->whereHas('investment_wallet', function ($q) {
    //                 $q->where('balance', '>', 0);
    //             })
    //             ->orWhereHas('commissionWallet', function ($q) {
    //                 $q->where('balance', '>', 0);
    //             })
    //             ->orWhereHas('salaryWallet', function ($q) {
    //                 $q->where('balance', '>', 0);
    //             });
    //         });

    //     $query->chunkById(500, function ($users) {
    //         $withdrawalsData     = [];
    //         $investmentWalletIds = [];
    //         $commissionWalletIds = [];
    //         $salaryWalletIds     = []; // Added array for salary tracking
    //         $emailsToSend        = [];
    //         $now                 = now();

    //         foreach ($users as $user) {
    //             // Safely cast to float to ensure accurate math
    //             $invBal = $user->investment_wallet ? (float) $user->investment_wallet->balance : 0;
    //             $comBal = $user->commissionWallet ? (float) $user->commissionWallet->balance : 0;
    //             $salBal = $user->salaryWallet ? (float) $user->salaryWallet->balance : 0; // Added Salary

    //             $totalGross = $invBal + $comBal + $salBal;

    //             if ($totalGross > 0) {
    //                 $fee = round($totalGross * 0.10, 2);

    //                 $withdrawalsData[] = [
    //                     'user_id'           => $user->id,
    //                     'investment_amount' => $invBal,
    //                     'commission_amount' => $comBal,
    //                     'salary_amount'     => $salBal, // Important: Tracks exactly where the money came from
    //                     'gross_amount'      => $totalGross,
    //                     'admin_fee'         => $fee,
    //                     'net_payable'       => $totalGross - $fee,
    //                     'status'            => 'pending',
    //                     'created_at'        => $now,
    //                     'updated_at'        => $now,
    //                 ];

    //                 // Map which specific wallets need to be zeroed out
    //                 if ($invBal > 0) $investmentWalletIds[] = $user->investment_wallet->id;
    //                 if ($comBal > 0) $commissionWalletIds[] = $user->commissionWallet->id;
    //                 if ($salBal > 0) $salaryWalletIds[]     = $user->salaryWallet->id;

    //                 $emailsToSend[] = [
    //                     'user'  => $user,
    //                     'gross' => $totalGross,
    //                     'fee'   => $fee,
    //                     'net'   => $totalGross - $fee
    //                 ];
    //             }
    //         }

    //         // 3. Execute the bulk database transactions instantly
    //         DB::transaction(function () use ($withdrawalsData, $investmentWalletIds, $commissionWalletIds, $salaryWalletIds) {
    //             if (!empty($withdrawalsData)) {
    //                 Withdrawal::insert($withdrawalsData);
    //             }
    //             if (!empty($investmentWalletIds)) {
    //                 DB::table('investment_wallets')->whereIn('id', $investmentWalletIds)->update(['balance' => 0]);
    //             }
    //             if (!empty($commissionWalletIds)) {
    //                 DB::table('commission_wallets')->whereIn('id', $commissionWalletIds)->update(['balance' => 0]);
    //             }
    //             if (!empty($salaryWalletIds)) {
    //                 DB::table('salary_wallets')->whereIn('id', $salaryWalletIds)->update(['balance' => 0]); // Zero out salary wallets
    //             }
    //         });

    //         // 4. Dispatch Emails
    //         // Placed try/catch INSIDE the loop so if one email dispatch fails, it doesn't break the entire chunk of 500 emails
    //         // foreach ($emailsToSend as $mailData) {
    //         //     try {
    //         //         Mail::to($mailData['user']->email)->queue(new WithdrawalNotificationMail(
    //         //             $mailData['user'],
    //         //             $mailData['gross'],
    //         //             $mailData['fee'],
    //         //             $mailData['net'],
    //         //             'pending'
    //         //         ));
    //         //     } catch (\Throwable $th) {
    //         //         \Log::error("Withdrawal Email failed for User ID: {$mailData['user']->id}. Error: " . $th->getMessage());
    //         //     }
    //         // }
    //     });

    //     return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //         'type' => 'success', 
    //         'message' => 'All accounts settled and payouts generated successfully!'
    //     ]);
    // }

    public function AdminWithdrawProcess(Request $request)
    {
        $query = Withdrawal::with('user')->where('status', 'pending')
            ->whereHas('user', function ($query) {
                $query->where('is_blocked', false);
            });

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('referral_code', 'like', "%{$search}%");
            });
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $withdrawals = $query->oldest()->paginate(50);
        $withdrawals->appends($request->all());

        return view('Admin.AdminDashboard.AdminWithdrawProcess', compact('withdrawals'));
    }

    /**
     * Advanced Parameterized Mass Settlement Engine
     */
    public function massGenerate(Request $request)
    {
        // 1. Strict Validation of Admin Parameters
        $request->validate([
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after_or_equal:start_date',
            'admin_fee'    => 'required|numeric|min:0|max:100',
            'include_roi'  => 'nullable',
            'include_comm' => 'nullable',
            'include_salary' => 'nullable',
        ]);

        if (!$request->has('include_roi') && !$request->has('include_comm') && !$request->has('include_salary')) {
            return back()->with('notify', [
                'type' => 'error',
                'message' => 'You must select at least one wallet source (ROI, Commission, or Salary) to settle.'
            ]);
        }

        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate   = Carbon::parse($request->end_date)->endOfDay();
        $feePercentage = (float) $request->admin_fee;

        $includeRoi  = $request->has('include_roi');
        $includeComm = $request->has('include_comm');
        $includeSal  = $request->has('include_salary');

        // 2. Base Query: Only active users with loaded wallets
        $query = User::with(['investment_wallet', 'commissionWallet', 'salaryWallet'])
            ->where('is_blocked', false);

        // 3. Dynamically Aggregate Date-Bounded Earnings
        if ($includeRoi) {
            $query->withSum(['investmentEarnings as roi_generated' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }], 'amount');
        }
        if ($includeComm) {
            $query->withSum(['commissionEarnings as comm_generated' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }], 'amount');
        }
        if ($includeSal) {
            $query->withSum(['salaryTransactions as sal_generated' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }], 'amount');
        }

        $processedCount = 0;

        // 4. Memory-Safe Processing
        $query->chunkById(500, function ($users) use (&$processedCount, $feePercentage, $includeRoi, $includeComm, $includeSal) {

            $withdrawalsData = [];
            $invDeductions   = [];
            $commDeductions  = [];
            $salDeductions   = [];
            $now = now();

            foreach ($users as $user) {
                $calcRoi  = 0;
                $calcComm = 0;
                $calcSal  = 0;

                // =====================================================================
                // FINTECH SAFETY MATRIX: Min(Generated in Period, Current Wallet Balance)
                // Ensures we NEVER deduct money the user doesn't currently have.
                // =====================================================================
                if ($includeRoi) {
                    $generated = (float) ($user->roi_generated ?? 0);
                    $balance   = (float) ($user->investment_wallet->balance ?? 0);
                    $calcRoi   = max(0, min($generated, $balance));
                }

                if ($includeComm) {
                    $generated = (float) ($user->comm_generated ?? 0);
                    $balance   = (float) ($user->commissionWallet->balance ?? 0);
                    $calcComm  = max(0, min($generated, $balance));
                }

                if ($includeSal) {
                    $generated = (float) ($user->sal_generated ?? 0);
                    $balance   = (float) ($user->salaryWallet->balance ?? 0);
                    $calcSal   = max(0, min($generated, $balance));
                }

                $gross = $calcRoi + $calcComm + $calcSal;

                if ($gross > 0) {
                    // Dynamic Percentage Calculation
                    $fee = round($gross * ($feePercentage / 100), 2);

                    $withdrawalsData[] = [
                        'user_id'           => $user->id,
                        'investment_amount' => $calcRoi,
                        'commission_amount' => $calcComm,
                        'salary_amount'     => $calcSal,
                        'gross_amount'      => $gross,
                        'admin_fee'         => $fee,
                        'net_payable'       => $gross - $fee,
                        'status'            => 'pending',
                        'created_at'        => $now,
                        'updated_at'        => $now,
                    ];

                    // Track specific deductions for safe bulk updating
                    if ($calcRoi > 0)  $invDeductions[$user->investment_wallet->id]  = $calcRoi;
                    if ($calcComm > 0) $commDeductions[$user->commissionWallet->id] = $calcComm;
                    if ($calcSal > 0)  $salDeductions[$user->salaryWallet->id]       = $calcSal;

                    $processedCount++;
                }
            }

            // 5. Execute Highly Optimized Database Transactions
            DB::transaction(function () use ($withdrawalsData, $invDeductions, $commDeductions, $salDeductions) {

                // Batch Insert Withdrawals
                if (!empty($withdrawalsData)) {
                    Withdrawal::insert($withdrawalsData);
                }

                // Safely Decrement Exact Amounts
                foreach ($invDeductions as $id => $amount) {
                    DB::table('investment_wallets')->where('id', $id)->decrement('balance', $amount);
                }
                foreach ($commDeductions as $id => $amount) {
                    DB::table('commission_wallets')->where('id', $id)->decrement('balance', $amount);
                }
                foreach ($salDeductions as $id => $amount) {
                    DB::table('salary_wallets')->where('id', $id)->decrement('balance', $amount);
                }
            });
        });

        return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
            'type'    => 'success',
            'message' => "Settlement Complete! {$processedCount} accounts were successfully processed based on your parameters."
        ]);
    }

    public function exportCsv(Request $request)
{
    $response = new StreamedResponse(function () {
        $handle = fopen('php://output', 'w');

        // Force Excel to read the file as UTF-8 (prevents corrupted characters in names)
        fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // 1. Map the CSV Headers
        fputcsv($handle, [
            '#', 
            'User Name', 
            'User ID (Ref Code)', 
            'Bank Name', 
            'Holder Name',
            'Account Number', 
            'IFSC Code', 
            'ROI Amount', 
            'Commission Amount', 
            'Salary Amount', // NEW COLUMN
            'Gross Total', 
            'Admin Fee', 
            'Net Payable', 
            'Status'
        ]);

        // Initialize counters for the footer row in a clean array
        $index = 1;
        $totals = [
            'inv'   => 0,
            'com'   => 0,
            'sal'   => 0,
            'gross' => 0,
            'fee'   => 0,
            'net'   => 0
        ];

        // 2. Memory-Safe Chunking (Upgraded to chunkById for strict stability)
        Withdrawal::with(['user:id,name,referral_code,is_blocked', 'user.account'])
            ->whereHas('user', function ($q) {
                $q->where('is_blocked', false);
            })
            ->where('status', 'pending')
            ->chunkById(500, function ($withdrawals) use ($handle, &$index, &$totals) {
                foreach ($withdrawals as $w) {
                    
                    // Safely extract relationships
                    $user = $w->user;
                    $account = $user ? $user->account : null;

                    $userName   = $user->name ?? 'Deleted User';
                    $userId     = $user->referral_code ?? 'N/A';
                    $bankName   = $account->bank_name ?? 'N/A';
                    $holderName = $account->account_holder_name ?? 'N/A';
                    $accNum     = $account->account_number ?? 'N/A';
                    $ifsc       = $account->ifsc_code ?? 'N/A';

                    // 3. Write the row data. 
                    // Cast to (float) for absolute math safety and format without thousands separators for Excel formulas.
                    fputcsv($handle, [
                        $index++,
                        $userName,
                        $userId,
                        $bankName,
                        $holderName,
                        $accNum,
                        $ifsc,
                        number_format((float)$w->investment_amount, 2, '.', ''),
                        number_format((float)$w->commission_amount, 2, '.', ''),
                        number_format((float)$w->salary_amount, 2, '.', ''), // OUTPUT SALARY
                        number_format((float)$w->gross_amount, 2, '.', ''),
                        '-' . number_format((float)$w->admin_fee, 2, '.', ''),
                        number_format((float)$w->net_payable, 2, '.', ''),
                        ucfirst($w->status)
                    ]);

                    // Accumulate the totals for the footer
                    $totals['inv']   += (float)$w->investment_amount;
                    $totals['com']   += (float)$w->commission_amount;
                    $totals['sal']   += (float)$w->salary_amount;
                    $totals['gross'] += (float)$w->gross_amount;
                    $totals['fee']   += (float)$w->admin_fee;
                    $totals['net']   += (float)$w->net_payable;
                }
            });

        // 4. Create the HTML Table Footer (Grand Totals)
        fputcsv($handle, []); // Adds a blank spacer row for readability
        fputcsv($handle, [
            '', '', '', '', '', '', 
            'GRAND TOTALS:', 
            number_format($totals['inv'], 2, '.', ''), 
            number_format($totals['com'], 2, '.', ''), 
            number_format($totals['sal'], 2, '.', ''), 
            number_format($totals['gross'], 2, '.', ''), 
            '-' . number_format($totals['fee'], 2, '.', ''), 
            number_format($totals['net'], 2, '.', ''), 
            ''
        ]);

        fclose($handle);
    });

    // 5. Force the browser to download it as a spreadsheet
    // Added hours and minutes to filename so multiple exports in one day don't overwrite each other
    $fileName = 'Master_Withdrawal_Report_' . now()->format('Y-m-d_H-i') . '.csv';
    $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
    $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

    return $response;
}

    // public function exportCsv(Request $request)
    // {
    //     $response = new StreamedResponse(function () {
    //         $handle = fopen('php://output', 'w');

    //         // 1. Map the CSV Headers directly to your HTML Table structure
    //         // We split "Bank Details" and "User Info" into distinct columns for Excel sorting compatibility.
    //         fputcsv($handle, [
    //             '#', 
    //             'User Name', 
    //             'User ID (Ref Code)', 
    //             'Bank Name', 
    //             'Holder Name',
    //             'Account Number', 
    //             'IFSC Code', 
    //             'ROI Wallet Amount', 
    //             'Commission Wallet Amount', 
    //             'Gross Total', 
    //             'Fee (10%)', 
    //             'Net Payable', 
    //             'Status'
    //         ]);

    //         // Initialize counters for the footer row
    //         $index = 1;
    //         $totalGross = 0;
    //         $totalFee = 0;
    //         $totalNet = 0;

    //         // 2. Memory-Safe Chunking to prevent 500 Server Errors on 1000+ records
    //         Withdrawal::with(['user', 'user.account'])
    //             ->whereHas('user', function ($q) {
    //                 $q->where('is_blocked', false);
    //             })
    //             ->where('status', 'pending')
    //             ->oldest()
    //             ->chunk(500, function ($withdrawals) use ($handle, &$index, &$totalGross, &$totalFee, &$totalNet) {
    //                 foreach ($withdrawals as $w) {
                        
    //                     // Safely extract relationships just like your Blade file
    //                     $userName = $w->user->name ?? 'Deleted';
    //                     $userId = $w->user->referral_code ?? 'N/A';
                        
    //                     $bankName = $w->user->account->bank_name ?? 'N/A';
    //                     $holderName = $w->user->account->account_holder_name ?? 'N/A';
    //                     $accNum = $w->user->account->account_number ?? 'N/A';
    //                     $ifsc = $w->user->account->ifsc_code ?? 'N/A';

    //                     // 3. Write the row data. 
    //                     // Note: Using number_format with empty thousands separator ('') so Excel can still run math formulas on the cells.
    //                     fputcsv($handle, [
    //                         $index++,
    //                         $userName,
    //                         $userId,
    //                         $bankName,
    //                         $holderName,
    //                         $accNum,
    //                         $ifsc,
    //                         number_format($w->investment_amount, 2, '.', ''),
    //                         number_format($w->commission_amount, 2, '.', ''),
    //                         number_format($w->gross_amount, 2, '.', ''),
    //                         '-' . number_format($w->admin_fee, 2, '.', ''),
    //                         number_format($w->net_payable, 2, '.', ''),
    //                         'Pending'
    //                     ]);

    //                     // Accumulate the totals for the footer
    //                     $totalGross += $w->gross_amount;
    //                     $totalFee += $w->admin_fee;
    //                     $totalNet += $w->net_payable;
    //                 }
    //             });

    //         // 4. Create the HTML Table Footer (Grand Totals)
    //         fputcsv($handle, []); // Adds a blank spacer row for readability
    //         fputcsv($handle, [
    //             '', '', '', '', '', '', '', 
    //             'GRAND TOTALS:', 
    //             number_format($totalGross, 2, '.', ''), 
    //             '-' . number_format($totalFee, 2, '.', ''), 
    //             number_format($totalNet, 2, '.', ''), 
    //             ''
    //         ]);

    //         fclose($handle);
    //     });

    //     // 5. Force the browser to download it as a spreadsheet
    //     $fileName = 'Master_Withdrawal_Report_' . now()->format('Y-m-d') . '.csv';
    //     $response->headers->set('Content-Type', 'text/csv');
    //     $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

    //     return $response;
    // }

    // public function exportPdf(Request $request)
    // {
    //     // 1. Fetch pending withdrawals and eager-load the user's bank details
    //     $withdrawals = Withdrawal::with(['user', 'user.account'])
    //         ->whereHas('user', function ($q) {
    //             $q->where('is_blocked', false);
    //         })
    //         ->where('status', 'pending')
    //         ->oldest()
    //         ->get();

    //     // 2. Calculate totals for the footer
    //     $totalGross = $withdrawals->sum('gross_amount');
    //     $totalFee = $withdrawals->sum('admin_fee');
    //     $totalNet = $withdrawals->sum('net_payable');

    //     // 3. Load the view in LANDSCAPE mode so all columns fit perfectly
    //     $pdf = Pdf::loadView(
    //         'Admin.AdminDashboard.PDF.AdminWithdrawlReport',
    //         compact('withdrawals', 'totalGross', 'totalFee', 'totalNet')
    //     )->setPaper('a4', 'landscape');

    //     // 4. Download
    //     return $pdf->download('Master_Withdrawal_Report_' . now()->format('Y-m-d') . '.pdf');
    // }

    // public function AdminBulkApprove(Request $request)
    // {
    //     // 1. Strict Validation
    //     $request->validate([
    //         'withdrawal_ids' => 'required|array',
    //         'withdrawal_ids.*' => 'integer|exists:withdrawals,id'
    //     ]);

    //     try {
    //         DB::transaction(function () use ($request) {
    //             // 2. Fetch EXACTLY what was selected and LOCK the rows to prevent race conditions
    //             $withdrawals = Withdrawal::with('user')
    //                 ->whereIn('id', $request->withdrawal_ids)
    //                 ->where('status', 'pending')
    //                 ->lockForUpdate()
    //                 ->get();

    //             if ($withdrawals->isEmpty()) {
    //                 return;
    //             }

    //             // 3. Bulk Update the statuses
    //             Withdrawal::whereIn('id', $withdrawals->pluck('id'))->update([
    //                 'status' => 'approved', 
    //                 'updated_at' => now()
    //             ]);

    //             // 4. Safely queue the notification emails
    //             foreach ($withdrawals as $withdrawal) {
    //                 if ($withdrawal->user && $withdrawal->user->email) {
    //                     Mail::to($withdrawal->user->email)->queue(
    //                         new WithdrawalNotificationMail(
    //                             $withdrawal->user, 
    //                             $withdrawal->gross_amount, 
    //                             $withdrawal->admin_fee, 
    //                             $withdrawal->net_payable, 
    //                             'approved'
    //                         )
    //                     );
    //                 }
    //             }
    //         });

    //         return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //             'type' => 'success',
    //             'message' => count($request->withdrawal_ids) . ' payouts approved successfully.'
    //         ]);

    //     } catch (\Exception $e) {
    //         return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //             'type' => 'error',
    //             'message' => 'An error occurred during approval: ' . $e->getMessage()
    //         ]);
    //     }
    // }

    // public function AdminBulkReject(Request $request)
    // {
    //     $request->validate([
    //         'withdrawal_ids' => 'required|array',
    //         'withdrawal_ids.*' => 'integer'
    //     ]);

    //     try {
    //         DB::transaction(function () use ($request) {

    //             // 1. Fetch the exact models with locking
    //             $withdrawals = Withdrawal::with('user')
    //                 ->whereIn('id', $request->withdrawal_ids)
    //                 ->where('status', 'pending')
    //                 ->lockForUpdate()
    //                 ->get();

    //             if ($withdrawals->isEmpty()) {
    //                 return;
    //             }

    //             Withdrawal::whereIn('id', $withdrawals->pluck('id'))
    //                 ->update([
    //                     'status' => 'reject',
    //                     'updated_at' => now()
    //                 ]);

    //             // 3. Loop only to safely process the wallet refunds
    //             foreach ($withdrawals as $withdrawal) {

    //                 // Failsafe check: Ensure the user and their wallets actually exist
    //                 if ($withdrawal->user) {

    //                     // Refund ROI Wallet
    //                     if ($withdrawal->investment_amount > 0 && $withdrawal->user->investment_wallet) {
    //                         $withdrawal->user->investment_wallet()->increment('balance', $withdrawal->investment_amount);
    //                     }

    //                     // Refund Commission Wallet
    //                     if ($withdrawal->commission_amount > 0 && $withdrawal->user->commissionWallet) {
    //                         $withdrawal->user->commissionWallet()->increment('balance', $withdrawal->commission_amount);
    //                     }
    //                 }
    //             }

    //             try {
    //                 // Inside your existing foreach loop in bulkReject:
    //                 foreach ($withdrawals as $withdrawal) {
    //                     if ($withdrawal->user) {
    //                         Mail::to($withdrawal->user->email)->queue(
    //                             new WithdrawalNotificationMail($withdrawal->user, $withdrawal->gross_amount, $withdrawal->admin_fee, $withdrawal->net_payable, 'reject')
    //                         );
    //                     }
    //                 }
    //             } catch (\Throwable $th) {
    //                 return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //                     'type' => 'warning',
    //                     'message' => 'Selected payouts rejected and fully refunded. But mail not sent'
    //                 ]);
    //             }
    //         });

    //         return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //             'type' => 'success',
    //             'message' => 'Selected payouts rejected and fully refunded.'
    //         ]);

    //     } catch (\Exception $e) {
    //         return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //             'type' => 'error',
    //             'message' => 'Error during refund: ' . $e->getMessage()
    //         ]);
    //     }
    // }

    // public function AdminBulkApprove(Request $request)
    // {
    //     // 1. Strict Validation: Must be an array of valid IDs
    //     $request->validate([
    //         'withdrawal_ids' => 'required|array',
    //         'withdrawal_ids.*' => 'integer|exists:withdrawals,id'
    //     ]);

    //     try {
    //         // 1. Temporarily boost memory and timeout for DOMPDF
    //         ini_set('max_execution_time', 300); // 5 minutes
    //         ini_set('memory_limit', '512M');    // 512 Megabytes

    //         // 2. Fetch pending withdrawals and eager-load the user's bank details
    //         $withdrawals = Withdrawal::with(['user', 'user.account'])
    //             ->whereHas('user', function ($q) {
    //                 $q->where('is_blocked', false);
    //             })
    //             ->where('status', 'pending')
    //             ->oldest()
    //             ->get();

    //         if ($withdrawals->isEmpty())
    //             return redirect()->route('Admin.AdminWithdrawProcess');

    //         DB::transaction(function () use ($withdrawals) {
    //             Withdrawal::whereIn('id', $withdrawals->pluck('id'))->update(['status' => 'approved', 'updated_at' => now()]);
    //         });

    //         try {
    //             foreach ($withdrawals as $withdrawal) {
    //                 if ($withdrawal->user) {
    //                     Mail::to($withdrawal->user->email)->queue(
    //                         new WithdrawalNotificationMail($withdrawal->user, $withdrawal->gross_amount, $withdrawal->admin_fee, $withdrawal->net_payable, 'approved')
    //                     );
    //                 }
    //             }
    //         } catch (\Throwable $th) {
    //             return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //                 'type' => 'success',
    //                 'message' => count($request->withdrawal_ids) . ' payouts approved successfully. But mail not sent !'
    //             ]);
    //         }

    //         return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //             'type' => 'success',
    //             'message' => count($request->withdrawal_ids) . ' payouts approved successfully.'
    //         ]);

    //     } catch (\Exception $e) {
    //         return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //             'type' => 'error',
    //             'message' => 'An error occurred during approval. Please check system logs.'
    //         ]);
    //     }
    // }

    // public function AdminBulkReject(Request $request)
    // {
    //     $request->validate([
    //         'withdrawal_ids' => 'required|array',
    //         'withdrawal_ids.*' => 'integer'
    //     ]);

    //     try {
    //         DB::transaction(function () use ($request) {

    //             // 1. Fetch the exact models with locking
    //             $withdrawals = Withdrawal::with('user')
    //                 ->whereIn('id', $request->withdrawal_ids)
    //                 ->where('status', 'pending')
    //                 ->lockForUpdate()
    //                 ->get();

    //             if ($withdrawals->isEmpty()) {
    //                 return;
    //             }

    //             Withdrawal::whereIn('id', $withdrawals->pluck('id'))
    //                 ->update([
    //                     'status' => 'reject',
    //                     'updated_at' => now()
    //                 ]);

    //             // 3. Loop only to safely process the wallet refunds
    //             foreach ($withdrawals as $withdrawal) {

    //                 // Failsafe check: Ensure the user and their wallets actually exist
    //                 if ($withdrawal->user) {

    //                     // Refund ROI Wallet
    //                     if ($withdrawal->investment_amount > 0 && $withdrawal->user->investment_wallet) {
    //                         $withdrawal->user->investment_wallet()->increment('balance', $withdrawal->investment_amount);
    //                     }

    //                     // Refund Commission Wallet
    //                     if ($withdrawal->commission_amount > 0 && $withdrawal->user->commissionWallet) {
    //                         $withdrawal->user->commissionWallet()->increment('balance', $withdrawal->commission_amount);
    //                     }
    //                 }
    //             }

    //             try {
    //                 // Inside your existing foreach loop in bulkReject:
    //                 foreach ($withdrawals as $withdrawal) {
    //                     if ($withdrawal->user) {
    //                         Mail::to($withdrawal->user->email)->queue(
    //                             new WithdrawalNotificationMail($withdrawal->user, $withdrawal->gross_amount, $withdrawal->admin_fee, $withdrawal->net_payable, 'reject')
    //                         );
    //                     }
    //                 }
    //             } catch (\Throwable $th) {
    //                 return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //                     'type' => 'warning',
    //                     'message' => 'Selected payouts rejected and fully refunded. But mail not sent'
    //                 ]);
    //             }
    //         });

    //         return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //             'type' => 'success',
    //             'message' => 'Selected payouts rejected and fully refunded.'
    //         ]);

    //     } catch (\Exception $e) {
    //         return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
    //             'type' => 'error',
    //             'message' => 'Error during refund: ' . $e->getMessage()
    //         ]);
    //     }
    // }


public function AdminBulkApprove(Request $request)
    {
        // 1. Strict Validation
        $request->validate([
            'withdrawal_ids'   => 'required|array',
            'withdrawal_ids.*' => 'integer|exists:withdrawals,id'
        ]);

        $mailErrors = false;

        try {
            DB::transaction(function () use ($request, &$mailErrors) {
                // 2. Fetch EXACTLY what was selected and LOCK the rows to prevent race conditions
                $withdrawals = Withdrawal::with('user')
                    ->whereIn('id', $request->withdrawal_ids)
                    ->where('status', 'pending')
                    ->lockForUpdate()
                    ->get();

                if ($withdrawals->isEmpty()) {
                    return;
                }

                // 3. Bulk Update the statuses
                Withdrawal::whereIn('id', $withdrawals->pluck('id'))->update([
                    'status'     => 'approved', 
                    'updated_at' => now()
                ]);

                // 4. Safely queue the notification emails
                foreach ($withdrawals as $w) {
                    if ($w->user && $w->user->email) {
                        try {
                            Mail::to($w->user->email)->queue(
                                new WithdrawalNotificationMail(
                                    $w->user, 
                                    $w->gross_amount, 
                                    $w->admin_fee, 
                                    $w->net_payable, 
                                    'approved'
                                )
                            );
                        } catch (\Throwable $th) {
                            Log::error("Approval Email failed for User ID: {$w->user->id}. Error: " . $th->getMessage());
                            $mailErrors = true; // Track that an error occurred, but DO NOT stop the transaction
                        }
                    }
                }
            });

            // Return success response OUTSIDE the transaction closure
            $message = count($request->withdrawal_ids) . ' payouts approved successfully.';
            
            if ($mailErrors) {
                return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
                    'type'    => 'warning',
                    'message' => $message . ' (Note: Some email notifications failed to send).'
                ]);
            }

            return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
                'type'    => 'success',
                'message' => $message
            ]);

        } catch (\Exception $e) {
            Log::error('Bulk Approval Error: ' . $e->getMessage());
            return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
                'type'    => 'error',
                'message' => 'An error occurred during approval: ' . $e->getMessage()
            ]);
        }
    }

    public function AdminBulkReject(Request $request)
    {
        // 1. Strict Validation
        $request->validate([
            'withdrawal_ids'   => 'required|array',
            'withdrawal_ids.*' => 'integer|exists:withdrawals,id'
        ]);

        $mailErrors = false;

        try {
            DB::transaction(function () use ($request, &$mailErrors) {

                // 2. Fetch the exact models with locking AND eagerly load the wallets to prevent N+1 query crashes
                $withdrawals = Withdrawal::with([
                    'user.investment_wallet', 
                    'user.commissionWallet', 
                    'user.salaryWallet'
                ])
                ->whereIn('id', $request->withdrawal_ids)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->get();

                if ($withdrawals->isEmpty()) {
                    return;
                }

                // 3. Bulk Update Status
                Withdrawal::whereIn('id', $withdrawals->pluck('id'))->update([
                    'status'     => 'reject',
                    'updated_at' => now()
                ]);

                // 4. Safely process the wallet refunds and emails in a single, clean loop
                foreach ($withdrawals as $w) {
                    if ($w->user) {
                        
                        // Refund ROI Wallet
                        if ($w->investment_amount > 0 && $w->user->investment_wallet) {
                            $w->user->investment_wallet->increment('balance', $w->investment_amount);
                        }

                        // Refund Commission Wallet
                        if ($w->commission_amount > 0 && $w->user->commissionWallet) {
                            $w->user->commissionWallet->increment('balance', $w->commission_amount);
                        }

                        // Refund Salary Wallet (NEW LOGIC)
                        if ($w->salary_amount > 0 && $w->user->salaryWallet) {
                            $w->user->salaryWallet->increment('balance', $w->salary_amount);
                        }

                        // Send Notification
                        if ($w->user->email) {
                            try {
                                Mail::to($w->user->email)->queue(
                                    new WithdrawalNotificationMail(
                                        $w->user, 
                                        $w->gross_amount, 
                                        $w->admin_fee, 
                                        $w->net_payable, 
                                        'reject'
                                    )
                                );
                            } catch (\Throwable $th) {
                                Log::error("Reject Email failed for User ID: {$w->user->id}. Error: " . $th->getMessage());
                                $mailErrors = true;
                            }
                        }
                    }
                }
            });

            // Return response OUTSIDE the transaction
            $message = count($request->withdrawal_ids) . ' payouts rejected and fully refunded.';
            
            if ($mailErrors) {
                return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
                    'type'    => 'warning',
                    'message' => $message . ' (Note: Some email notifications failed to send).'
                ]);
            }

            return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
                'type'    => 'success',
                'message' => $message
            ]);

        } catch (\Exception $e) {
            Log::error('Bulk Reject Error: ' . $e->getMessage());
            return redirect()->route('Admin.AdminWithdrawProcess')->with('notify', [
                'type'    => 'error',
                'message' => 'Error during refund: ' . $e->getMessage()
            ]);
        }
    }
    public function AdminWithdrawalHistory(Request $request)
    {
        // 1. Base Query: Eager load bank details and restrict to requested statuses
        $query = Withdrawal::with(['user.account'])
            ->whereIn('status', ['approved', 'reject']);

        // 2. Status Dropdown Filter
        if ($request->filled('status') && in_array($request->status, ['approved', 'reject'])) {
            $query->where('status', $request->status);
        }

        // 3. Search Filter (Name, Email, or Kesariya ID)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('referral_code', 'like', "%{$search}%");
            });
        }

        // 4. Date Filters (Based on when it was updated/approved)
        if ($request->filled('start_date')) {
            $query->whereDate('updated_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('updated_at', '<=', $request->end_date);
        }

        // 5. Paginate and append URL queries
        $withdrawals = $query->latest('updated_at')->paginate(20)->appends($request->all());

        return view('Admin.AdminDashboard.AdminWithdrawalHistory', compact('withdrawals'));
    }
}
