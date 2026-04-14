@extends('layouts.Dashboard')

@section('title')
    Kesariya - My Salary Settlements
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4 gap-3">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4 fw-bolder text-dark mb-0">Salary Settlements</h2>
        <p class="text-muted small mb-0">Track your monthly salary sweeps and bank transfer statuses.</p>
    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body p-4">
        <form action="{{ route('ManageSalarySettlements') }}" method="GET" class="row g-3 align-items-end">
            
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved (Paid)</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">From Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">To Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>

            <div class="col-12 col-md-3">
                <div class="d-flex gap-2 w-100">
                    <button type="submit" class="btn btn-dark fw-bold w-100 shadow-sm">
                        <i class="fas fa-filter me-2"></i> Filter
                    </button>
                    @if(request()->hasAny(['status', 'start_date', 'end_date']))
                        <a href="{{ route('ManageSalarySettlements') }}" class="btn btn-outline-gray-600 fw-bold w-100">
                            Clear
                        </a>
                    @endif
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
                        <th class="border-bottom ps-4">Date</th>
                        <th class="border-bottom">Reference ID</th>
                        <th class="border-bottom">Salary Amount</th>
                        <th class="border-bottom">Remarks</th>
                        <th class="border-bottom pe-4 text-end">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($settlements as $row)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark d-block">{{ $row->created_at->format('d M Y') }}</span>
                                <span class="small text-muted">{{ $row->created_at->format('h:i A') }}</span>
                            </td>

                            <td>
                                <span class="font-monospace text-primary fw-bold small">{{ $row->reference_id }}</span>
                            </td>

                            <td>
                                @if($row->status === 'rejected')
                                    <span class="text-muted text-decoration-line-through">₹{{ number_format($row->amount, 2) }}</span>
                                @else
                                    <span class="fw-extrabold text-success fs-6">₹{{ number_format($row->amount, 2) }}</span>
                                @endif
                            </td>

                            <td>
                                @if($row->admin_note)
                                    <span class="small text-danger fw-medium" title="{{ $row->admin_note }}">
                                        <i class="fas fa-info-circle me-1"></i> {{ Str::limit($row->admin_note, 30) }}
                                    </span>
                                @else
                                    <span class="small text-muted">-</span>
                                @endif
                            </td>
                            
                            <td class="pe-4 text-end">
                                @if($row->status === 'approved')
                                    <span class="badge bg-success text-white px-3 py-2 rounded-pill">
                                        <i class="fas fa-check me-1"></i> Approved
                                    </span>
                                @elseif($row->status === 'rejected')
                                    <span class="badge bg-danger text-white px-3 py-2 rounded-pill">
                                        <i class="fas fa-times me-1"></i> Rejected
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                        <i class="fas fa-clock me-1"></i> Pending
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted mb-3"><i class="fas fa-wallet fa-3x opacity-25"></i></div>
                                <h5 class="fw-bold text-dark">No Salary Settlements Yet</h5>
                                <p class="text-muted mb-0">Your monthly salary records and bank sweeps will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($settlements->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $settlements->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection