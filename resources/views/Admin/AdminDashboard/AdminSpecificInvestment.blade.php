@extends('layouts.AdminDashboard')
@section('title')
    Kesariys Admin - Specific Investments
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item"><a href="]#">Investments</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contract Details</li>
            </ol>
        </nav>
        <h2 class="h4">Contract: #{{ $investment->invest_id }}</h2>
        <p class="mb-0">Detailed view of the 30-month Gold ROI contract.</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('Admin.AdminAllInvestments') }}" class="btn btn-sm btn-gray-800 d-inline-flex align-items-center">
            <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to List
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12 col-xl-8">
        
        <div class="card card-body border-0 shadow mb-4">
            <h2 class="h5 mb-4">Investment Overview</h2>
            <div class="row">
                <div class="col-sm-4 mb-3">
                    <div class="text-muted small">Principal Amount</div>
                    <div class="h5 fw-bold text-success">₹{{ number_format($investment->amount) }}</div>
                </div>
                <div class="col-sm-4 mb-3">
                    <div class="text-muted small">Status</div>
                    <div>
                        @if($investment->status === 'active')
                            <span class="badge bg-success badge-lg">Active</span>
                        @elseif($investment->status === 'completed')
                            <span class="badge bg-info badge-lg">Completed</span>
                        @elseif($investment->status === 'stop')
                            <span class="badge bg-danger badge-lg">Stopped</span>
                        @endif
                    </div>
                </div>
                <div class="col-sm-4 mb-3">
                    <div class="text-muted small">Start Date</div>
                    <div class="fw-bold text-gray-900">{{ $investment->start_date ?? 'N/A' }}</div>
                </div>
            </div>
            
            <hr class="my-3">
            
            <div class="row">
                <div class="col-sm-6">
                    <div class="text-muted small mb-1">Total ROI Generated (Lifetime)</div>
                    <div class="h6 fw-bold">₹{{ number_format($investment->earnings->sum('amount') ?? 0) }}</div> 
                </div>
                <div class="col-sm-6">
                    <div class="text-muted small mb-1">Contract End Date (Estimated)</div>
                    <div class="h6 fw-bold">
                        {{ $investment->end_date ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow mb-4">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <h2 class="h5 mb-0">Daily ROI Ledger</h2>
                <span class="badge bg-gray-800">Page {{ $earnings->currentPage() }} of {{ $earnings->lastPage() }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-centered table-nowrap mb-0 rounded">
                        <thead class="thead-light">
                            <tr>
                                <th class="border-0 rounded-start">Date</th>
                                <th class="border-0">Amount</th>
                                <th class="border-0">Type</th>
                                <th class="border-0 rounded-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($earnings as $earning)
                                <tr>
                                    <td class="fw-normal">
                                        {{ $earning->created_at ? $earning->created_at->format('d M Y, h:i A') : 'N/A' }}
                                    </td>
                                    <td class="text-success fw-bold">
                                        +₹{{ number_format($earning->amount, 2) }}
                                    </td>
                                    <td class="fw-normal">
                                        {{ $earning->type ?? 'Daily ROI' }}
                                    </td>
                                    <td>
                                        @if($earning->status === 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @else
                                            <span class="badge bg-success">Credited</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <em>No ROI generated yet. Ledger will update once the daily cron job runs.</em>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            @if($earnings->hasPages())
                <div class="card-footer border-0 pt-4 pb-4">
                    {{ $earnings->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <div class="col-12 col-xl-4">
        
        <div class="card card-body border-0 shadow mb-4">
            <h2 class="h5 mb-4">Investor Profile</h2>
            <div class="d-flex align-items-center mb-4">
                <div class="avatar-md bg-gray-200 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                    <svg class="icon icon-md text-gray-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                </div>
                <div>
                    <h3 class="h6 mb-0">{{ $investment->user->name ?? 'Deleted User' }}</h3>
                    <span class="small text-muted">{{ $investment->user->email ?? 'N/A' }}</span>
                </div>
            </div>
            
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex align-items-center justify-content-between px-0 border-bottom">
                    <div><span class="h6 mb-0">Kesariya ID</span></div>
                    <div><span class="badge bg-gray-800">{{ $investment->user->referral_code ?? 'N/A' }}</span></div>
                </li>
                <li class="list-group-item d-flex align-items-center justify-content-between px-0 border-bottom">
                    <div><span class="h6 mb-0">Joined Date</span></div>
                    <div><span class="small text-gray-800">{{ $investment->user->created_at ??  'N/A' }}</span></div>
                </li>
                <li class="list-group-item d-flex align-items-center justify-content-between px-0 border-bottom">
                    <div><span class="h6 mb-0">Contact</span></div>
                    <div><span class="small text-gray-800">{{ $investment->user->mobile ?? 'Not Provided' }}</span></div>
                </li>
                <li class="list-group-item d-flex align-items-center justify-content-between px-0">
                    <div><span class="h6 mb-0">Tranx ID</span></div>
                    <div><span class="small text-gray-800">{{ $investment->tnx_id ?? 'Not Provided' }}</span></div>
                </li>
            </ul>
        </div>

        <div class="card card-body border-0 shadow mb-4">
            <h2 class="h5 mb-3">Manage Contract</h2>
            <p class="small text-muted mb-4">Manually override the status of this investment contract. This action will be logged.</p>
            
            <form action="{{ route('Admin.AdminSpecificInvestmentStatusUpdate', $investment) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="status" class="form-label fw-bold">Update Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="active" {{ $investment->status === 'active' ? 'selected' : '' }}>Active (Generating ROI)</option>
                        <option value="completed" {{ $investment->status === 'completed' ? 'selected' : '' }}>Completed (30 Months Reached)</option>
                        <option value="stop" {{ $investment->status === 'stop' ? 'selected' : '' }}>Stop (Halted)</option>
                    </select>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-info">Save Changes</button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection