<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\User;
use App\Models\UserNetwork;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NetworkPayoutController extends Controller
{
    public function index(Request $request)
    {
        $targetUser = null;
        $downlines  = collect();

        // UPGRADE: Searching strictly by Referral Code
        $searchCode   = $request->input('referral_code');
        $startDateRaw = $request->input('start_date');
        $endDateRaw   = $request->input('end_date');

        if ($searchCode && $startDateRaw && $endDateRaw) {
            $startDate = Carbon::parse($startDateRaw)->startOfDay();
            $endDate   = Carbon::parse($endDateRaw)->endOfDay();

            // 1. FETCH TARGET USER BY REFERRAL CODE (Must have an Active Package)
            $targetUser = User::where('referral_code', $searchCode)
                ->where(function ($q) {
                    $q->whereHas('investments', function ($query) {
                        $query->where('status', 'active');
                    })->orWhereHas('bookings', function ($query) {
                        $query->where('status', 'active');
                    });
                })
                ->with(['account'])
                ->withSum(['investmentEarnings as gross_roi' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                }], 'amount')
                ->withSum(['commissionEarnings as gross_comm' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                }], 'amount')
                ->first();

            if ($targetUser) {
                // Apply 10% Flat Admin Math to Target User
                $this->applyAdminDeductions($targetUser);

                // 2. FETCH DOWNLINES (Strictly Active Packages Only)
                $downlineIds = UserNetwork::where('ancestor_id', $targetUser->id)->pluck('descendant_id');

                $downlines = User::whereIn('id', $downlineIds)
                    ->where(function ($q) {
                        $q->whereHas('investments', function ($query) {
                            $query->where('status', 'active');
                        })->orWhereHas('bookings', function ($query) {
                            $query->where('status', 'active');
                        });
                    })
                    ->with(['account'])
                    ->withSum(['investmentEarnings as gross_roi' => function ($q) use ($startDate, $endDate) {
                        $q->whereBetween('created_at', [$startDate, $endDate]);
                    }], 'amount')
                    ->withSum(['commissionEarnings as gross_comm' => function ($q) use ($startDate, $endDate) {
                        $q->whereBetween('created_at', [$startDate, $endDate]);
                    }], 'amount')
                    ->get();

                // Apply 10% Flat Admin Math to All Downlines
                $downlines->transform(function ($user) {
                    return $this->applyAdminDeductions($user);
                })
                    // Filter out users who generated exactly 0 in this period to keep the UI clean
                    ->filter(function ($user) {
                        return $user->gross_total > 0;
                    })
                    ->sortByDesc('net_payable')
                    ->values();
            }
        }

        return view('Admin.AdminDashboard.AdminNetworkPayout', compact('targetUser', 'downlines', 'searchCode', 'startDateRaw', 'endDateRaw'));
    }

    /**
     * Helper to enforce the strict 10% Admin Charge logic
     */
    private function applyAdminDeductions($user)
    {
        $grossRoi  = (float) ($user->gross_roi ?? 0);
        $grossComm = (float) ($user->gross_comm ?? 0);

        // Flat 10% Charge on both streams
        $roiCharge  = $grossRoi * 0.10;
        $commCharge = $grossComm * 0.10;

        $user->gross_roi   = $grossRoi;
        $user->gross_comm  = $grossComm;
        $user->gross_total = $grossRoi + $grossComm;

        $user->admin_charge = $roiCharge + $commCharge;

        $user->net_roi     = $grossRoi - $roiCharge;
        $user->net_comm    = $grossComm - $commCharge;
        $user->net_payable = $user->net_roi + $user->net_comm;

        return $user;
    }

    public function exportCsv(Request $request)
    {
        $searchCode   = $request->input('referral_code');
        $startDateRaw = $request->input('start_date');
        $endDateRaw   = $request->input('end_date');

        if (!$searchCode || !$startDateRaw || !$endDateRaw) {
            return back()->with('error', 'All filter fields are required for export.');
        }

        $startDate = Carbon::parse($startDateRaw)->startOfDay();
        $endDate   = Carbon::parse($endDateRaw)->endOfDay();

        // 1. Fetch Target User Data for the Export Header
        $targetUser = User::where('referral_code', $searchCode)
            ->where(function ($q) {
                $q->whereHas('investments', function ($query) {
                    $query->where('status', 'active');
                })
                    ->orWhereHas('bookings', function ($query) {
                        $query->where('status', 'active');
                    });
            })
            ->with(['account'])
            ->withSum(['investmentEarnings as gross_roi' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }], 'amount')
            ->withSum(['commissionEarnings as gross_comm' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }], 'amount')
            ->first();

        if (!$targetUser) {
            return back()->with('error', 'Target user is inactive or not found.');
        }

        $this->applyAdminDeductions($targetUser);
        $downlineIds = UserNetwork::where('ancestor_id', $targetUser->id)->pluck('descendant_id');

        // 2. Stream the Response
        $response = new StreamedResponse(function () use ($targetUser, $downlineIds, $startDate, $endDate) {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            // --- TARGET USER SUMMARY BLOCK ---
            fputcsv($handle, ['TARGETED NETWORK PAYOUT AUDIT']);
            fputcsv($handle, ['Period:', $startDate->format('d M Y') . ' to ' . $endDate->format('d M Y')]);
            fputcsv($handle, []);

            fputcsv($handle, ['--- TARGET UPLINE SUMMARY ---']);
            fputcsv($handle, ['Name:', $targetUser->name]);
            fputcsv($handle, ['Referral ID:', $targetUser->referral_code]);
            fputcsv($handle, ['Gross Generated:', number_format($targetUser->gross_total, 2, '.', '')]);
            fputcsv($handle, ['Admin Charge (10%):', '-' . number_format($targetUser->admin_charge, 2, '.', '')]);
            fputcsv($handle, ['Net Payable:', number_format($targetUser->net_payable, 2, '.', '')]);
            fputcsv($handle, []);

            // --- DOWNLINE LEDGER HEADER ---
            fputcsv($handle, ['--- ACTIVE DOWNLINES LEDGER ---']);
            fputcsv($handle, [
                'Downline Name',
                'Referral ID',
                'Gross ROI (INR)',
                'Gross Comm (INR)',
                'Total Gross (INR)',
                'Admin Deductions (10%)',
                'Net Payable (INR)',
                'Bank Name',
                'Account Holder',
                'Account No',
                'IFSC Code'
            ]);

            // --- MEMORY-SAFE DOWNLINE CHUNKING ---
            User::whereIn('id', $downlineIds)
                ->where(function ($q) {
                    $q->whereHas('investments', function ($query) {
                        $query->where('status', 'active');
                    })
                        ->orWhereHas('bookings', function ($query) {
                            $query->where('status', 'active');
                        });
                })
                ->with(['account'])
                ->withSum(['investmentEarnings as gross_roi' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                }], 'amount')
                ->withSum(['commissionEarnings as gross_comm' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                }], 'amount')
                ->chunk(500, function ($users) use ($handle) {
                    foreach ($users as $user) {
                        $this->applyAdminDeductions($user);

                        // Only export downlines who generated money in this period
                        if ($user->gross_total > 0) {
                            fputcsv($handle, [
                                $user->name,
                                $user->referral_code,
                                number_format($user->gross_roi, 2, '.', ''),
                                number_format($user->gross_comm, 2, '.', ''),
                                number_format($user->gross_total, 2, '.', ''),
                                '-' . number_format($user->admin_charge, 2, '.', ''),
                                number_format($user->net_payable, 2, '.', ''),
                                $user->account->bank_name ?? 'N/A',
                                $user->account->account_holder_name ?? 'N/A',
                                $user->account->account_number ?? 'N/A',
                                $user->account->ifsc_code ?? 'N/A'
                            ]);
                        }
                    }
                });

            fclose($handle);
        });

        $fileName = 'Target_Network_Audit_' . $targetUser->referral_code . '_' . now()->format('Ymd_His') . '.csv';
        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

        return $response;
    }
}
