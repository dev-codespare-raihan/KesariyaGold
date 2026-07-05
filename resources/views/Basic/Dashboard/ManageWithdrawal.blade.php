@extends('layouts.Dashboard')

@section('title')
    Kesariya - Manage Withdraw
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">My Payout History</h2>
        <p class="mb-0">Track your generated payouts and bank transfers.</p>
    </div>
</div>

<div class="card card-body border-0 shadow mb-4">
    <form action="{{ route('ManageWithdrawal') }}" method="GET">
        <div class="row align-items-end">
            
            <div class="col-12 col-md-3 mb-3 mb-md-0">
                <label class="form-label small fw-bold">Payment Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Transfer</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved (Paid)</option>
                    <option value="reject" {{ request('status') == 'reject' ? 'selected' : '' }}>Rejected (Refunded)</option>
                </select>
            </div>

            <div class="col-12 col-md-3 mb-3 mb-md-0">
                <label class="form-label small fw-bold">From Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>

            <div class="col-12 col-md-3 mb-3 mb-md-0">
                <label class="form-label small fw-bold">To Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>

            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-info w-100">Filter</button>
                @if(request()->hasAny(['status', 'start_date', 'end_date']))
                    <a href="{{ route('ManageWithdrawal') }}" class="btn btn-outline-gray-400 w-100">Clear</a>
                @endif
            </div>

        </div>
    </form>
</div>

<div class="card card-body border-0 shadow table-wrapper table-responsive mb-4">
    <table class="table table-hover align-items-center">
        <thead class="thead-light">
            <tr>
                <th class="border-0 rounded-start">Date Processed</th>
                <th class="border-0">Wallet Sources</th>
                <th class="border-0">Gross Amount</th>
                <th class="border-0 text-danger">Fee (10%)</th>
                <th class="border-0 text-success">Net Paid</th>
                <th class="border-0 rounded-end text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($withdrawals as $withdrawal)
                <tr>
                    <td>
                        <span class="fw-bold d-block">{{ $withdrawal->created_at->format('d M Y') }}</span>
                        <span class="small text-muted">{{ $withdrawal->created_at->format('h:i A') }}</span>
                    </td>

                    <td>
                        <div class="small">
                            @if($withdrawal->investment_amount > 0)
                                <span class="d-block text-dark">Cashback Wallet: <span class="fw-bold">₹{{ number_format($withdrawal->investment_amount, 2) }}</span></span>
                            @endif
                            @if($withdrawal->commission_amount > 0)
                                <span class="d-block" style="color: #4f46e5;">Ref. Comm : <span class="fw-bold">₹{{ number_format($withdrawal->commission_amount, 2) }}</span></span>
                            @endif
                            @if($withdrawal->salary_amount > 0)
                                <span class="d-block" style="color: #4f46e5;">Salary: <span class="fw-bold">₹{{ number_format($withdrawal->salary_amount, 2) }}</span></span>
                            @endif
                        </div>
                    </td>

                    <td>
                        @if($withdrawal->status === 'rejected')
                            <span class="text-muted text-decoration-line-through">₹{{ number_format($withdrawal->gross_amount, 2) }}</span>
                        @else
                            <span class="fw-normal">₹{{ number_format($withdrawal->gross_amount, 2) }}</span>
                        @endif
                    </td>

                    <td>
                        @if($withdrawal->status === 'rejected')
                            <span class="text-muted text-decoration-line-through">-₹{{ number_format($withdrawal->admin_fee, 2) }}</span>
                        @else
                            <span class="fw-bold text-danger">-₹{{ number_format($withdrawal->admin_fee, 2) }}</span>
                        @endif
                    </td>

                    <td>
                        @if($withdrawal->status === 'rejected')
                            <span class="text-muted text-decoration-line-through">₹{{ number_format($withdrawal->net_payable, 2) }}</span>
                            <br><span class="badge bg-gray-200 text-gray-800 mt-1" style="font-size: 10px;">Refunded</span>
                        @else
                            <span class="fw-extrabold text-success fs-6">₹{{ number_format($withdrawal->net_payable, 2) }}</span>
                        @endif
                    </td>
                    
                    <td class="text-center">
                        @if($withdrawal->status === 'approved')
                            <span class="badge bg-success text-white px-2 py-1">
                                <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Paid
                            </span>
                        @elseif($withdrawal->status === 'reject')
                            <span class="badge bg-danger text-white px-2 py-1">
                                <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                Rejected
                            </span>
                        @else
                            <span class="badge bg-warning text-dark px-2 py-1">
                                <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Pending
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <svg class="icon icon-lg text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h5 class="fw-normal mt-2">No payout history found</h5>
                        <p>Your generated withdrawals will appear here.</p>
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