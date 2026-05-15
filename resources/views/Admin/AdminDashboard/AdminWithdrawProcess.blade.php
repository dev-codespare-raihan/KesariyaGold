@extends('layouts.AdminDashboard')
@section('title')
    Kesariya Admin - Withdrawal Process
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4 gap-3">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4 fw-bolder text-dark mb-0">Pending Payouts</h2>
        <p class="text-muted small mb-0">Generate, filter, and bulk-process pending bank transfers.</p>
        
        <div class="mt-3">
            <a href="{{ route('Admin.AdminGenerateWithdrawalPDF') }}" class="btn btn-sm btn-success d-inline-flex align-items-center shadow-sm me-2">
                <i class="fas fa-file-csv me-2"></i> Export Mass CSV
            </a>
        </div>
    </div>

    <div class="btn-toolbar mb-2 mb-md-0">
        @if($alreadyRunToday)
            <div class="d-flex align-items-center bg-success text-white px-4 py-2 rounded shadow-sm">
                <i class="fas fa-check-circle me-2"></i>
                <span class="fw-bold fs-6">Settled for Today</span>
            </div>
        @else
            <form id="generate-form" action="{{ route('Admin.AdminGenerateWithdraw') }}" method="POST">
                @csrf
                <button type="submit" id="generate-btn" class="btn btn-warning text-dark fw-bold d-inline-flex align-items-center shadow-sm px-4" onclick="return confirm('WARNING: This will sweep all user wallets and generate pending payouts. Proceed?');">
                    <i class="fas fa-broom me-2" id="btn-icon"></i>
                    <span id="btn-text">Settle All Accounts</span>
                </button>
            </form>
        @endif
    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body p-4">
        <form action="{{ url()->current() }}" method="GET" class="row align-items-end g-3">
            <div class="col-12 col-md-4">
                <label class="form-label small fw-bold text-muted mb-1">Search User</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Name, Email, or Referral ID" value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">From Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">To Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100 shadow-sm"><i class="fas fa-filter me-2"></i> Filter</button>
                @if(request()->hasAny(['search', 'start_date', 'end_date']))
                    <a href="{{ url()->current() }}" class="btn btn-outline-gray-400 w-100">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

<form id="bulk-action-form" method="POST">
    @csrf

    <div id="bulk-actions-container" class="card card-body bg-light border-0 shadow-sm d-none rounded-top px-4 py-3 mb-3 sticky-top" style="top: 10px; z-index: 100;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold text-dark"><span id="selected-count" class="text-primary fs-5 me-1">0</span> rows selected</span>
            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" formaction="{{ route('Admin.AdminBulkApprove') }}" class="btn btn-sm btn-success shadow-sm px-3" onclick="return confirm('Approve all selected payouts? This will finalize the transaction.');">
                    <i class="fas fa-check-circle me-1"></i> Approve Selected
                </button>
                <button type="submit" formaction="{{ route('Admin.AdminBulkReject') }}" class="btn btn-sm btn-danger shadow-sm px-3" onclick="return confirm('Reject and refund all selected payouts? The money will be returned to user wallets.');">
                    <i class="fas fa-times-circle me-1"></i> Reject & Refund
                </button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-centered table-hover table-nowrap mb-0 align-middle">
                    <thead class="thead-light text-muted small text-uppercase fw-bold">
                        <tr>
                            <th class="ps-4 border-bottom" style="width: 40px;">
                                <input type="checkbox" id="select-all" class="form-check-input shadow-none" style="cursor: pointer;">
                            </th>
                            <th class="border-bottom">User Info</th>
                            <th class="border-bottom">Bank Info</th>
                            <th class="border-bottom">Wallet Source</th>
                            <th class="border-bottom">Gross Total</th>
                            <th class="border-bottom text-danger">Fee (10%)</th>
                            <th class="border-bottom text-success">Net Payable</th>
                            <th class="border-bottom">W. Date</th>
                            <th class="pe-4 border-bottom text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($withdrawals as $withdrawal)
                            <tr>
                                <td class="ps-4">
                                    <input type="checkbox" name="withdrawal_ids[]" value="{{ $withdrawal->id }}" class="form-check-input row-checkbox shadow-none" style="cursor: pointer;">
                                </td>
                                <td>
                                    <span class="fw-bold d-block text-dark">{{ $withdrawal->user->name ?? 'Deleted User' }}</span>
                                    <span class="small text-muted">{{ $withdrawal->user->referral_code ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <span class="small d-block text-muted">Bank: <span class="fw-bold text-dark">{{ $withdrawal->user->account->bank_name ?? 'N/A' }}</span></span>
                                    <span class="small d-block text-muted">Holder: <span class="fw-bold text-dark">{{ $withdrawal->user->account->account_holder_name ?? 'N/A' }}</span></span>
                                    <span class="small d-block text-muted">A/C: <span class="fw-bold text-dark">{{ $withdrawal->user->account->account_number ?? 'N/A' }}</span></span>
                                    <span class="small d-block text-muted">IFSC: <span class="fw-bold text-dark">{{ $withdrawal->user->account->ifsc_code ?? 'N/A' }}</span></span>
                                </td>
                                <td>
                                    <div class="small">
                                        @if($withdrawal->investment_amount > 0)
                                            <span class="d-block text-dark">Cashback: <span class="fw-bold">₹{{ number_format($withdrawal->investment_amount, 2) }}</span></span>
                                        @endif
                                        @if($withdrawal->commission_amount > 0)
                                            <span class="d-block text-primary">Ref Comm : <span class="fw-bold">₹{{ number_format($withdrawal->commission_amount, 2) }}</span></span>
                                        @endif
                                        @if($withdrawal->salary_amount > 0)
                                            <span class="d-block text-primary">Monthly Salary: <span class="fw-bold">₹{{ number_format($withdrawal->salary_amount, 2) }}</span></span>
                                        @endif
                                    </div>
                                </td>
                                <td><span class="fw-normal text-dark">₹{{ number_format($withdrawal->gross_amount, 2) }}</span></td>
                                <td><span class="fw-bold text-danger">-₹{{ number_format($withdrawal->admin_fee, 2) }}</span></td>
                                <td><span class="fw-extrabold text-success fs-6">₹{{ number_format($withdrawal->net_payable, 2) }}</span></td>
                                <td class="small text-muted fw-medium">
                                   {{ $withdrawal->created_at->format('d M Y') }}
                                </td>
                                <td class="pe-4 text-end">
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="fas fa-clock me-1"></i> Pending</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="text-muted mb-3"><i class="fas fa-inbox fa-3x opacity-25"></i></div>
                                    <h5 class="fw-bold text-dark">No Pending Payouts</h5>
                                    <p class="text-muted mb-0">All withdrawals have been processed.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($withdrawals->hasPages())
            <div class="card-footer bg-white border-top py-3">
                {{ $withdrawals->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</form>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const masterCheckbox = document.getElementById('select-all');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');
        const bulkContainer = document.getElementById('bulk-actions-container');
        const selectedCountText = document.getElementById('selected-count');

        function updateBulkToolbar() {
            const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
            const count = checkedBoxes.length;

            if (count > 0) {
                bulkContainer.classList.remove('d-none');
                selectedCountText.innerText = count;
            } else {
                bulkContainer.classList.add('d-none');
                masterCheckbox.checked = false; 
            }
        }

        if (masterCheckbox) {
            masterCheckbox.addEventListener('change', function () {
                rowCheckboxes.forEach(cb => cb.checked = this.checked);
                updateBulkToolbar();
            });
        }

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                if (!this.checked) masterCheckbox.checked = false;
                
                const allChecked = document.querySelectorAll('.row-checkbox:checked').length === rowCheckboxes.length;
                if (allChecked && rowCheckboxes.length > 0) masterCheckbox.checked = true;

                updateBulkToolbar();
            });
        });

        // Generate Button Loading State
        const generateForm = document.getElementById('generate-form');
        if (generateForm) {
            generateForm.addEventListener('submit', function () {
                const btn = document.getElementById('generate-btn');
                const text = document.getElementById('btn-text');
                const icon = document.getElementById('btn-icon');

                btn.classList.add('disabled');
                btn.style.pointerEvents = 'none';
                text.innerHTML = 'Sweeping Wallets...';
                if (icon) {
                    icon.classList.remove('fa-broom');
                    icon.classList.add('fa-spinner', 'fa-spin');
                }
            });
        }
    });
</script>
@endsection