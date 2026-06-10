@extends('layouts.AdminDashboard')
@section('title', 'Targeted Network Payout Audit')

@section('content')
<div class="py-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="h4 mb-1">Targeted Network Payout</h1>
    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body p-4">
        <form action="{{ route('Admin.AdminNetworkPayout') }}" method="GET">
            <div class="row align-items-end">
                <div class="col-12 col-md-3 mb-3 mb-md-0">
                    <label class="fw-bold">User Referral Code</label>
                    <input type="text" name="referral_code" class="form-control text-uppercase" value="{{ request('referral_code') }}" placeholder="e.g. KG123456" required>
                </div>
                <div class="col-12 col-md-3 mb-3 mb-md-0">
                    <label class="fw-bold">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" required>
                </div>
                <div class="col-12 col-md-3 mb-3 mb-md-0">
                    <label class="fw-bold">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" required>
                </div>
                <div class="col-12 col-xl-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100"> Get Payout</button>
                    @if($searchCode && $startDateRaw && $endDateRaw && $targetUser)
                        <a href="{{ route('Admin.NetworkPayoutExport', request()->query()) }}" class="btn btn-success text-white w-100">
                            Export CSV
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

@if($searchCode && $startDateRaw && $endDateRaw)
    @if(!$targetUser)
        <div class="alert alert-danger shadow-sm border-0">
            <i class="fas fa-exclamation-triangle me-2"></i> <strong>Audit Failed:</strong> Referral Code <strong>{{ strtoupper($searchCode) }}</strong> was not found or does <strong>not</strong> have an active investment/booking.
        </div>
    @else
        <h5 class="fw-bold mb-3"><i class="fas fa-user-tie text-primary me-2"></i>Target User Audit: {{ $targetUser->name }} ({{ $targetUser->referral_code }})</h5>
        <div class="row mb-5">
            <div class="col-12 col-md-4 mb-4 mb-md-0">
                <div class="card border-0 shadow bg-gray-800 text-white h-100">
                    <div class="card-body">
                        <h6 class="text-gray-400 mb-2">Target User Gross Generated</h6>
                        <h3 class="fw-extrabold text-info mb-0">₹{{ number_format($targetUser->gross_total, 2) }}</h3>
                        <small class="text-gray-500 d-block mt-2">ROI: ₹{{ number_format($targetUser->gross_roi, 2) }} | Comm: ₹{{ number_format($targetUser->gross_comm, 2) }}</small>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4 mb-4 mb-md-0">
                <div class="card border-0 shadow bg-danger-subtle h-100">
                    <div class="card-body">
                        <h6 class="text-danger fw-bold mb-2">Target User Admin Charges (10%)</h6>
                        <h3 class="fw-extrabold text-danger mb-0">-₹{{ number_format($targetUser->admin_charge, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow bg-success text-white h-100">
                    <div class="card-body">
                        <h6 class="text-white-50 mb-2">Target User Net Payable</h6>
                        <h3 class="fw-extrabold mb-0">₹{{ number_format($targetUser->net_payable, 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-3"><i class="fas fa-users text-info me-2"></i>Active Downline Payout Ledger ({{ $downlines->count() }} Found)</h5>
        <div class="card border-0 shadow">
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                    <table class="table table-hover table-centered table-nowrap mb-0">
                        <thead class="bg-gray-800 text-white sticky-top">
                            <tr>
                                <th class="border-0 px-4">Downline User</th>
                                <th class="border-0 text-end">Gross Earnings</th>
                                <th class="border-0 text-end text-danger">Admin Charge (10%)</th>
                                <th class="border-0 text-end px-4 text-success">Net Payable</th>
                                <th class="border-0 px-4">Bank Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($downlines as $row)
                                <tr>
                                    <td class="px-4 align-middle">
                                        <span class="fw-bold d-block text-dark">{{ $row->name }}</span>
                                        <small class="text-muted">{{ $row->referral_code }}</small>
                                    </td>
                                    
                                    <td class="text-end align-middle">
                                        <span class="d-block text-gray-800 fw-bold">₹{{ number_format($row->gross_total, 2) }}</span>
                                        @if($row->gross_roi > 0) <small class="text-muted d-block">ROI: ₹{{ number_format($row->gross_roi, 2) }}</small> @endif
                                        @if($row->gross_comm > 0) <small class="text-muted d-block">Comm: ₹{{ number_format($row->gross_comm, 2) }}</small> @endif
                                    </td>
                                    
                                    <td class="text-end align-middle">
                                        <span class="d-block text-danger fw-bold">-₹{{ number_format($row->admin_charge, 2) }}</span>
                                    </td>
                                    
                                    <td class="text-end align-middle px-4">
                                        <span class="fw-extrabold text-success fs-5">₹{{ number_format($row->net_payable, 2) }}</span>
                                    </td>
                                    
                                    <td class="px-4 align-middle">
                                        @if($row->account)
                                            <span class="d-block fw-bold text-gray-800">{{ $row->account->bank_name }}</span>
                                            <small class="text-muted d-block">Holder: {{ $row->account->account_holder_name }}</small>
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
                                        <i class="fas fa-sitemap fa-3x mb-3 text-gray-300"></i>
                                        <h5>No Payouts in Downline</h5>
                                        <p>No active downlines generated earnings in this date range.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endif
@endsection