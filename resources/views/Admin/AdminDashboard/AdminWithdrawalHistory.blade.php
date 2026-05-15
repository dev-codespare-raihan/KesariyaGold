@extends('layouts.AdminDashboard')
@section('title')
    Kesariya Admin - Withdrawal History
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">Withdrawal History</h2>
        <p class="mb-0">Review previously processed payouts and pending transfers.</p>
    </div>
</div>

<div class="card card-body border-0 shadow mb-4">
    <form action="{{ route('Admin.AdminWithdrawalHistory') }}" method="GET">
        <div class="row align-items-end">
            
            <div class="col-12 col-md-3 mb-3 mb-md-0">
                <label class="form-label small fw-bold">Search User</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <svg class="icon icon-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="search" class="form-control" placeholder="Name, Email, or ID" value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-12 col-md-2 mb-3 mb-md-0">
                <label class="form-label small fw-bold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="reject" {{ request('status') == 'reject' ? 'selected' : '' }}>Reject</option>
                </select>
            </div>

            <div class="col-12 col-md-2 mb-3 mb-md-0">
                <label class="form-label small fw-bold">From Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>

            <div class="col-12 col-md-2 mb-3 mb-md-0">
                <label class="form-label small fw-bold">To Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>

            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                @if(request()->hasAny(['search', 'status', 'start_date', 'end_date']))
                    <a href="{{ route('Admin.AdminWithdrawalHistory') }}" class="btn btn-outline-gray-400 w-100">Clear</a>
                @endif
            </div>

        </div>
    </form>
</div>

<div class="card card-body border-0 shadow table-wrapper table-responsive mb-4">
    <table class="table table-hover align-items-center">
        <thead class="thead-light">
            <tr>
                <th class="border-0 rounded-start">Last Updated</th>
                <th class="border-0">User Info</th>
                <th class="border-0">Bank Details</th>
                <th class="border-0">Wallet Source</th>
                <th class="border-0 text-success">Net Paid</th>
                <th class="border-0 rounded-end text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($withdrawals as $withdrawal)
                <tr>
                    <td>
                        <span class="fw-bold d-block">{{ $withdrawal->updated_at->format('d M Y') }}</span>
                        <span class="small text-muted">{{ $withdrawal->updated_at->format('h:i A') }}</span>
                    </td>

                    <td>
                        <div class="d-block">
                            <span class="fw-bold d-block text-gray-900">{{ $withdrawal->user->name ?? 'Deleted User' }}</span>
                            <span class="small text-muted">{{ $withdrawal->user->referral_code ?? 'N/A' }}</span>
                        </div>
                    </td>

                    <td>
                        <div class="small">
                            <span class="text-muted">Bank:</span> <span class="fw-bold">{{ $withdrawal->user->account->bank_name ?? 'N/A' }}</span><br>
                            <span class="text-muted">A/C:</span> <span class="text-dark font-monospace">{{ $withdrawal->user->account->account_number ?? 'N/A' }}</span><br>
                            <span class="text-muted">IFSC:</span> <span class="text-dark font-monospace">{{ $withdrawal->user->account->ifsc_code ?? 'N/A' }}</span>
                        </div>
                    </td>

                    <td>
                        <div class="small">
                            @if($withdrawal->investment_amount > 0)
                                <span class="d-block text-dark">Cashback: ₹{{ number_format($withdrawal->investment_amount, 2) }}</span>
                            @endif
                            @if($withdrawal->commission_amount > 0)
                                <span class="d-block" style="color: #4f46e5;">Ref Com. : ₹{{ number_format($withdrawal->commission_amount, 2) }}</span>
                            @endif
                            @if($withdrawal->salary_amount > 0)
                                <span class="d-block" style="color: #4f46e5;">Salary: ₹{{ number_format($withdrawal->salary_amount, 2) }}</span>
                            @endif
                            <span class="d-block mt-1 text-muted" style="font-size: 11px;">Fee: ₹{{ number_format($withdrawal->admin_fee, 2) }}</span>
                        </div>
                    </td>

                    <td>
                        <span class="fw-extrabold text-success fs-6">₹{{ number_format($withdrawal->net_payable, 2) }}</span>
                    </td>
                    
                    <td class="text-center">
                        @if($withdrawal->status === 'approved')
                            <span class="badge bg-success text-white px-2 py-1">
                                <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Approved
                            </span>
                        @else
                            <span class="badge bg-danger text-dark px-2 py-1">
                                <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"> <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"></path></svg>
                                Reject
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <svg class="icon icon-lg text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h5 class="fw-normal mt-2">No transaction history found</h5>
                        <p>Try adjusting your search filters.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="mt-4">
        {{ $withdrawals->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection