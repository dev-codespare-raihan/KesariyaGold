@extends('layouts.AdminDashboard')
@section('title', 'Master Payout Reconciliation')

@section('content')
<div class="py-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="h4 mb-1">Master Payout Reconciliation</h1>
        <p class="text-muted mb-0">Calculate Net Payable payouts after strictly applying Admin Charges (5% ROI, 10% Comm).</p>
    </div>
</div>

<!-- FILTER PANEL -->
<div class="card border-0 shadow mb-4">
    <div class="card-body p-4">
        <form action="{{ route('Admin.AdminPayout') }}" method="GET">
            <div class="row align-items-end">
                <div class="col-12 col-md-4 mb-3 mb-md-0">
                    <label class="fw-bold">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" required>
                </div>
                <div class="col-12 col-md-4 mb-3 mb-md-0">
                    <label class="fw-bold">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" required>
                    <small class="text-success fw-bold"><i class="fas fa-info-circle"></i> Calculates completely through the end of this selected date.</small>
                </div>
                <div class="col-12 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100"><i class="fas fa-search me-2"></i> Generate Ledger</button>
                    @if($startDateRaw && $endDateRaw)
                        <a href="{{ route('Admin.AdminPayoutReportExport', request()->query()) }}" class="btn btn-success text-white w-100">
                            <i class="fas fa-file-csv me-2"></i> Export CSV
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

@if($startDateRaw && $endDateRaw)
<!-- MASTER SUMMARY TIER (3-Column Layout) -->
<div class="row mb-4">
    <div class="col-12 col-md-4 mb-4 mb-md-0">
        <div class="card border-0 shadow bg-gray-800 text-white h-100">
            <div class="card-body">
                <h6 class="text-gray-400 mb-2"><i class="fas fa-chart-line me-2"></i>Gross Generated (Platform)</h6>
                <h3 class="fw-extrabold text-info mb-0">₹{{ number_format($summary['gross_total'], 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4 mb-4 mb-md-0">
        <div class="card border-0 shadow bg-danger-subtle h-100">
            <div class="card-body">
                <h6 class="text-danger fw-bold mb-2"><i class="fas fa-cut me-2"></i>Total Admin Charges Kept</h6>
                <h3 class="fw-extrabold text-danger mb-0">₹{{ number_format($summary['total_charge'], 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow bg-success text-white h-100">
            <div class="card-body">
                <h6 class="text-white-50 mb-2"><i class="fas fa-money-check-alt me-2"></i>Actual Net Payable (To Users)</h6>
                <h3 class="fw-extrabold mb-0">₹{{ number_format($summary['net_payable'], 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- USER BREAKDOWN TABLE -->
<div class="card border-0 shadow">
    <div class="card-header border-bottom bg-white py-3">
        <h6 class="fw-bold mb-0">Detailed User Payout Ledger (Net Resolution)</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
            <table class="table table-hover table-centered table-nowrap mb-0">
                <thead class="bg-gray-800 text-white sticky-top">
                    <tr>
                        <th class="border-0 px-4">User Details</th>
                        <th class="border-0 text-end">Gross Earnings</th>
                        <th class="border-0 text-end text-danger">Admin Deductions</th>
                        <th class="border-0 text-end px-4 text-success">Net Payable</th>
                        <th class="border-0 px-4">Bank Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reportData as $row)
                        <tr>
                            <td class="px-4 align-middle">
                                <span class="fw-bold d-block text-dark">{{ $row->name }}</span>
                                <small class="text-muted">{{ $row->referral_code }}</small>
                            </td>
                            
                            <!-- GROSS EARNINGS -->
                            <td class="text-end align-middle">
                                <span class="d-block text-gray-800 fw-bold">₹{{ number_format($row->gross_total, 2) }}</span>
                                @if($row->gross_roi > 0) <small class="text-muted d-block">ROI: ₹{{ number_format($row->gross_roi, 2) }}</small> @endif
                                @if($row->gross_comm > 0) <small class="text-muted d-block">Comm: ₹{{ number_format($row->gross_comm, 2) }}</small> @endif
                            </td>
                            
                            <!-- ADMIN CHARGES -->
                            <td class="text-end align-middle">
                                <span class="d-block text-danger fw-bold">-₹{{ number_format($row->total_charge, 2) }}</span>
                                @if($row->roi_charge > 0) <small class="text-danger-subtle d-block">5% ROI: -₹{{ number_format($row->roi_charge, 2) }}</small> @endif
                                @if($row->comm_charge > 0) <small class="text-danger-subtle d-block">10% Comm: -₹{{ number_format($row->comm_charge, 2) }}</small> @endif
                            </td>
                            
                            <!-- NET PAYABLE -->
                            <td class="text-end align-middle px-4">
                                <span class="fw-extrabold text-success fs-5">₹{{ number_format($row->net_payable, 2) }}</span>
                            </td>
                            
                            <!-- BANK DETAILS -->
                            <td class="px-4 align-middle">
                                @if($row->account)
                                    <span class="d-block fw-bold text-gray-800">{{ $row->account->bank_name }}</span>
                                    <small class="text-muted d-block">A/C: {{ $row->account->account_number }}</small>
                                    <small class="text-muted">IFSC: {{ $row->account->ifsc_code }}</small>
                                @else
                                    <span class="badge bg-danger">Not Updated</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-file-invoice fa-3x mb-3 text-gray-300"></i>
                                <h5>No Payouts Found</h5>
                                <p>No earnings were generated in this specific date range.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection