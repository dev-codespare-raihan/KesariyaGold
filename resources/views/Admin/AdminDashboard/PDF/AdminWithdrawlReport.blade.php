<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Master Payout Report</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; color: #1f2937; margin: 0; padding: 0; }
        
        /* Branded Header Styles */
        .header-table { width: 100%; margin-bottom: 25px; border-bottom: 2px solid #b91c1c; padding-bottom: 15px; }
        .header-table td { border: none; padding: 0; vertical-align: middle; }
        .logo-cell { width: 40%; text-align: left; }
        .logo-cell img { max-height: 65px; width: auto; }
        .info-cell { width: 60%; text-align: right; }
        .info-cell h1 { margin: 0; font-size: 22px; text-transform: uppercase; letter-spacing: 1px; color: #111827; }
        .info-cell p { margin: 4px 0 0; color: #4B5563; font-size: 11px; }
        
        /* Table Styles */
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th, .data-table td { border: 1px solid #9CA3AF; padding: 6px 8px; text-align: left; vertical-align: top; }
        .data-table th { background-color: #f3f4f6; font-weight: bold; text-transform: uppercase; font-size: 9px; color: #374151; }
        
        /* Utilities */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-danger { color: #dc2626; }
        .text-success { color: #16a34a; font-weight: bold; }
        .amount { font-weight: bold; font-size: 11px; }
        .footer-row th { background-color: #e5e7eb; font-size: 11px; padding: 8px; }
        .sub-text { font-size: 9px; color: #6b7280; }
        .mono { font-family: monospace; font-size: 11px; color: #111827; }
        .momo-signature-regular {
            font-family: "Momo Signature", cursive;
            font-weight: 400;
            font-style: normal;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td class="logo-cell">
                <span class="sidebar-icon">
                    <img src="{{ asset('app/assets/img/brand/dark.png') }}" height="60" width="60" alt="Kesariya Logo">
                </span>
                <h2 class="mt-1 ms-1 sidebar-text momo-signature-regular">Kesariya Gold</h2>
            </td>
            <td class="info-cell">
                <h1>Master Payout Report</h1>
                <p><strong>Generated on:</strong> {{ now()->format('d M Y, h:i A') }}</p>
                <p><strong>Status:</strong> <span style="color: #d97706; font-weight: bold;">PENDING TRANSFERS</span></p>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 3%;" class="text-center">#</th>
                <th style="width: 15%;">User Info</th>
                <th style="width: 24%;">Bank Details</th>
                <th style="width: 14%;">Wallet Source</th>
                <th class="text-right" style="width: 11%;">Gross Total</th>
                <th class="text-right" style="width: 11%;">Fee (10%)</th>
                <th class="text-right" style="width: 14%;">Net Payable</th>
                <th class="text-center" style="width: 8%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($withdrawals as $index => $w)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    
                    <td>
                        <strong>{{ $w->user->name ?? 'Deleted' }}</strong><br>
                        <span class="sub-text">ID: {{ $w->user->referral_code ?? 'N/A' }}</span>
                    </td>
                    
                    <td>
                        <span class="sub-text">Bank:</span> <strong>{{ $w->user->account->bank_name ?? 'N/A' }}</strong><br>
                        <span class="sub-text">A/C:</span> <span class="mono">{{ $w->user->account->account_number ?? 'N/A' }}</span><br>
                        <span class="sub-text">IFSC:</span> <span class="mono">{{ $w->user->account->ifsc_code ?? 'N/A' }}</span>
                    </td>
                    
                    <td>
                        @if($w->investment_amount > 0)
                            <span style="color: #374151;">ROI: {{ number_format($w->investment_amount, 2) }}</span><br>
                        @endif
                        @if($w->commission_amount > 0)
                            <span style="color: #4f46e5;">Com: {{ number_format($w->commission_amount, 2) }}</span>
                        @endif
                    </td>
                    
                    <td class="text-right">{{ number_format($w->gross_amount, 2) }}</td>
                    <td class="text-right text-danger">-{{ number_format($w->admin_fee, 2) }}</td>
                    <td class="text-right text-success amount">{{ number_format($w->net_payable, 2) }}</td>
                    
                    <td class="text-center">
                        <span style="color: #d97706; font-weight: bold; font-size: 9px;">Pending</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px;">No pending payouts found.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="footer-row">
                <th colspan="4" class="text-right">GRAND TOTALS:</th>
                <th class="text-right">{{ number_format($totalGross, 2) }}</th>
                <th class="text-right text-danger">-{{ number_format($totalFee, 2) }}</th>
                <th class="text-right text-success amount" style="font-size: 13px;">{{ number_format($totalNet, 2) }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table>

</body>
</html>