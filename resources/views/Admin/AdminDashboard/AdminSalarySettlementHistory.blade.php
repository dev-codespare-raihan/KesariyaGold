@extends('layouts.AdminDashboard')

@section('title')
    Kesariya Admin - Salary Settlement History
@endsection

@section('content')
<div class="container-fluid py-4">
    
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4 gap-3">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4 fw-bolder mb-0 text-dark">Settlement Ledger</h2>
            <p class="text-muted small mb-0">Filter and review all historical salary transactions.</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('Admin.AdminSalarySettlement') }}" class="btn btn-sm btn-dark d-inline-flex align-items-center shadow-sm">
                <i class="fas fa-arrow-left me-2"></i> Back to Pending
            </a>
        </div>
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body p-4">
            <form action="{{ route('Admin.AdminSalarySettlementHistory') }}" method="GET" class="row g-3 align-items-end">
                
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Search User or Ref ID</label>
                    <input type="text" name="search" class="form-control" placeholder="Name, Email, or SET-..." value="{{ request('search') }}">
                </div>
                
                <div class="col-12 col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                
                <div class="col-12 col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">From Date</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                
                <div class="col-12 col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">To Date</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                
                <div class="col-12 col-md-3">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn btn-dark fw-bold w-100 shadow-sm">
                            <i class="fas fa-search me-2"></i> Filter
                        </button>
                        <a href="{{ route('Admin.AdminSalarySettlementHistory') }}" class="btn btn-outline-gray-600 fw-bold w-100">
                            Reset
                        </a>
                    </div>
                </div>
                
            </form>
        </div>
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-centered table-hover table-nowrap mb-0 align-middle">
                    <thead class="thead-light text-muted small text-uppercase fw-bold">
                        <tr>
                            <th class="ps-4 border-bottom">Date</th>
                            <th class="border-bottom">User</th>
                            <th class="border-bottom">Reference ID</th>
                            <th class="border-bottom">Amount</th>
                            <th class="text-end pe-4 border-bottom">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($settlements as $row)
                            <tr>
                                <td class="ps-4 small fw-semibold text-muted">
                                    {{ $row->created_at->format('d M Y, h:i A') }}
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $row->user->name }}</div>
                                    <div class="small text-muted">{{ $row->user->email }}</div>
                                    <div class="small text-muted">{{ $row->user->referral_code }}</div>
                                </td>
                                <td class="small font-monospace text-primary fw-bold">
                                    {{ $row->reference_id }}
                                </td>
                                <td class="fw-bolder text-dark">
                                    ₹{{ number_format($row->amount, 2) }}
                                </td>
                                <td class="text-end pe-4">
                                    @if($row->status === 'pending')
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending</span>
                                    @elseif($row->status === 'approved')
                                        <span class="badge bg-success px-3 py-2 rounded-pill"><i class="fas fa-check me-1"></i> Approved</span>
                                    @else
                                        <span class="badge bg-danger px-3 py-2 rounded-pill" title="{{ $row->admin_note }}"><i class="fas fa-times me-1"></i> Rejected</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted mb-3"><i class="fas fa-search fa-3x opacity-25"></i></div>
                                    <h5 class="fw-bold text-dark">No Records Found</h5>
                                    <p class="text-muted mb-0">Try adjusting your filters or date range.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($settlements->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $settlements->links() }}
            </div>
        @endif
    </div>
</div>
@endsection