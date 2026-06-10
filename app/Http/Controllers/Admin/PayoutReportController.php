<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PayoutReportController extends Controller
{
    /**
     * Display the payout report interface and data.
     */
    public function index(Request $request)
    {
        $reportData = collect();
        $summary = [
            'gross_total'  => 0,
            'total_charge' => 0,
            'net_payable'  => 0,
        ];
        
        $startDateRaw = $request->input('start_date');
        $endDateRaw   = $request->input('end_date');

        if ($startDateRaw && $endDateRaw) {
            $startDate = Carbon::parse($startDateRaw)->startOfDay();
            $endDate   = Carbon::parse($endDateRaw)->endOfDay(); 

            $users = User::with(['account'])
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->whereHas('investmentEarnings', function ($q) use ($startDate, $endDate) {
                        $q->whereBetween('created_at', [$startDate, $endDate]);
                    })
                    ->orWhereHas('commissionEarnings', function ($q) use ($startDate, $endDate) {
                        $q->whereBetween('created_at', [$startDate, $endDate]);
                    });
                })
                ->withSum(['investmentEarnings as gross_roi' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                }], 'amount')
                ->withSum(['commissionEarnings as gross_comm' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                }], 'amount')
                ->get();

            // Mathematical Mapping (Gross -> Deductions -> Net)
            $reportData = $users->map(function ($user) {
                $grossRoi  = (float) ($user->gross_roi ?? 0);
                $grossComm = (float) ($user->gross_comm ?? 0);
                
                $roiCharge  = $grossRoi * 0.05;
                $commCharge = $grossComm * 0.10;
                
                $user->gross_roi    = $grossRoi;
                $user->gross_comm   = $grossComm;
                $user->gross_total  = $grossRoi + $grossComm;
                
                $user->roi_charge   = $roiCharge;
                $user->comm_charge  = $commCharge;
                $user->total_charge = $roiCharge + $commCharge;
                
                $user->net_payable  = ($grossRoi - $roiCharge) + ($grossComm - $commCharge);

                return $user;
            })
            ->sortByDesc('net_payable')
            ->values();

            // Calculate Master Summary for Top Cards
            $summary['gross_total']  = $reportData->sum('gross_total');
            $summary['total_charge'] = $reportData->sum('total_charge');
            $summary['net_payable']  = $reportData->sum('net_payable');
        }

        return view('Admin.AdminDashboard.AdminPayoutReport', compact('reportData', 'summary', 'startDateRaw', 'endDateRaw'));
    }

    /**
     * Export the generated report to CSV with a Detailed Accounting Summary.
     */
    public function exportCsv(Request $request)
    {
        $startDateRaw = $request->input('start_date');
        $endDateRaw   = $request->input('end_date');

        if (!$startDateRaw || !$endDateRaw) {
            return back()->with('error', 'Date range is required for export.');
        }

        $startDate = Carbon::parse($startDateRaw)->startOfDay();
        $endDate   = Carbon::parse($endDateRaw)->endOfDay();

        // =========================================================================
        // 1. PRE-CALCULATE MASTER SUMMARY FOR THE EXCEL HEADER
        // =========================================================================
        $totalGrossRoi = (float) DB::table('investment_earnings')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('amount');

        $totalGrossComm = (float) DB::table('commission_earnings')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('amount');

        $totalGrossNetwork  = $totalGrossRoi + $totalGrossComm;
        
        $totalRoiCharge     = $totalGrossRoi * 0.05;
        $totalCommCharge    = $totalGrossComm * 0.10;
        $totalAdminDeducted = $totalRoiCharge + $totalCommCharge;
        
        $totalNetPayable    = $totalGrossNetwork - $totalAdminDeducted;

        // =========================================================================
        // 2. STREAM THE CSV RESPONSE
        // =========================================================================
        $response = new StreamedResponse(function () use (
            $startDate, $endDate, 
            $totalGrossRoi, $totalGrossComm, $totalGrossNetwork, 
            $totalRoiCharge, $totalCommCharge, $totalAdminDeducted, 
            $totalNetPayable
        ) {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            // --- HEADER BLOCK ---
            fputcsv($handle, ['SYSTEM PAYOUT RECONCILIATION REPORT']);
            fputcsv($handle, ['Period:', $startDate->format('d M Y') . ' to ' . $endDate->format('d M Y')]);
            fputcsv($handle, []);

            // --- DETAILED FINANCIAL SUMMARY BLOCK ---
            fputcsv($handle, ['--- MASTER FINANCIAL SUMMARY ---']);
            fputcsv($handle, ['Total Gross ROI Generated:', number_format($totalGrossRoi, 2, '.', '')]);
            fputcsv($handle, ['Total Gross Commission Generated:', number_format($totalGrossComm, 2, '.', '')]);
            fputcsv($handle, ['TOTAL GROSS NETWORK EARNINGS:', number_format($totalGrossNetwork, 2, '.', '')]);
            fputcsv($handle, []);
            fputcsv($handle, ['Admin Charge - ROI (5%):', '-' . number_format($totalRoiCharge, 2, '.', '')]);
            fputcsv($handle, ['Admin Charge - Comm (10%):', '-' . number_format($totalCommCharge, 2, '.', '')]);
            fputcsv($handle, ['TOTAL ADMIN DEDUCTIONS KEPT:', '-' . number_format($totalAdminDeducted, 2, '.', '')]);
            fputcsv($handle, []);
            fputcsv($handle, ['FINAL NET PAYABLE TO USERS:', number_format($totalNetPayable, 2, '.', '')]);
            fputcsv($handle, []);
            
            // --- DETAILED USER BREAKDOWN TABLE ---
            fputcsv($handle, ['--- INDIVIDUAL USER PAYOUT LEDGER ---']);
            fputcsv($handle, [
                'User Name', 
                'Referral ID', 
                'Gross ROI (INR)', 
                'Gross Comm (INR)', 
                'Gross Total (INR)',
                'Admin Charge ROI (5%)',
                'Admin Charge Comm (10%)',
                'Total Admin Charge (INR)',
                'Net Payable (INR)', 
                'Bank Name', 
                'Account Holder',
                'Account No', 
                'IFSC Code'
            ]);

            // Memory-safe Chunking for User Rows
            User::with(['account'])
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->whereHas('investmentEarnings', function ($q) use ($startDate, $endDate) {
                        $q->whereBetween('created_at', [$startDate, $endDate]);
                    })
                    ->orWhereHas('commissionEarnings', function ($q) use ($startDate, $endDate) {
                        $q->whereBetween('created_at', [$startDate, $endDate]);
                    });
                })
                ->withSum(['investmentEarnings as gross_roi' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                }], 'amount')
                ->withSum(['commissionEarnings as gross_comm' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                }], 'amount')
                ->chunk(500, function ($users) use ($handle) {
                    foreach ($users as $user) {
                        $grossRoi  = (float) ($user->gross_roi ?? 0);
                        $grossComm = (float) ($user->gross_comm ?? 0);
                        $grossTotal = $grossRoi + $grossComm;
                        
                        $roiCharge  = $grossRoi * 0.05;
                        $commCharge = $grossComm * 0.10;
                        $totalCharge = $roiCharge + $commCharge;
                        
                        $netPayable = $grossTotal - $totalCharge;

                        fputcsv($handle, [
                            $user->name, 
                            $user->referral_code, 
                            number_format($grossRoi, 2, '.', ''), 
                            number_format($grossComm, 2, '.', ''), 
                            number_format($grossTotal, 2, '.', ''), 
                            number_format($roiCharge, 2, '.', ''), 
                            number_format($commCharge, 2, '.', ''), 
                            number_format($totalCharge, 2, '.', ''), 
                            number_format($netPayable, 2, '.', ''), 
                            $user->account->bank_name ?? 'N/A', 
                            $user->account->account_holder_name ?? 'N/A', 
                            $user->account->account_number ?? 'N/A', 
                            $user->account->ifsc_code ?? 'N/A'
                        ]);
                    }
                });

            fclose($handle);
        });

        $fileName = 'Master_Payout_Resolution_' . now()->format('Ymd_His') . '.csv';
        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');
        
        return $response;
    }
}