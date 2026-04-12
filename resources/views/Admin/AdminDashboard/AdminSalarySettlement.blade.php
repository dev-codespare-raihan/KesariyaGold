@extends('layouts.AdminDashboard')

@section('title')
    Kesariya Admin - Salary Settlements
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4 gap-3">
        <div>
            <h2 class="fw-bolder mb-0 text-dark">Salary Settlements</h2>
            <p class="text-muted small mb-0">Process pending salary sweeps and approve payouts.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('Admin.AdminSalarySettlementHistory') ?? '#' }}" class="btn btn-outline-dark fw-bold shadow-sm d-flex align-items-center">
                <i class="fas fa-history me-2"></i> History
            </a>
            <form action="{{ route('Admin.AdminSalarySettlementSweep') }}" method="POST" onsubmit="return confirm('Sweep eligible wallet balances into pending settlements?');">
                @csrf
                <button type="submit" class="btn btn-warning text-dark fw-bolder px-4 shadow-sm d-flex align-items-center">
                    <i class="fas fa-broom me-2"></i> Sweep Wallets
                </button>
            </form>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12 col-sm-6 col-xl-4 mb-4 mb-xl-0">
            <div class="card border-0 shadow h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-shape icon-shape-success rounded me-3">
                        <svg class="icon icon-md" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 14h-5v3h5v-3Zm2-10H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2Zm-7 13.5v-4.5h5v4.5h-5Zm5.5-5.5h-8V6.5h8v6.5Z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="h6 text-gray-400 mb-1">Ready to Sweep</h2>
                        <h3 class="fw-extrabold mb-0 text-dark">₹{{ number_format($overview['ready_to_sweep'], 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4 mb-4 mb-xl-0">
            <div class="card border-0 shadow h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-shape icon-shape-warning rounded me-3">
                        <svg class="icon icon-md" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 2h12v6l-4 4 4 4v6H6v-6l4-4-4-4V2Zm10 14.5v3.5H8v-3.5l4-4 4 4Zm-4-5l-4-4V4h8v3.5l-4 4Z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="h6 text-gray-400 mb-1">Total Pending</h2>
                        <h3 class="fw-extrabold mb-0 text-dark">₹{{ number_format($overview['total_pending'], 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4 mb-4 mb-xl-0">
            <div class="card border-0 shadow h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-shape icon-shape-primary rounded me-3">
                        <svg class="icon icon-md" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4Zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4Zm8.41-.95c-.88-.23-1.89-.35-2.91-.35-.74 0-1.46.06-2.14.16.89.54 1.62 1.31 2.14 2.14h3.91l-1-2Zm0-1c.21 0 .4-.02.58-.05.81-.15 1.5-.42 2.01-.8.15-.12.3-.25.43-.39-.42-.62-.97-1.12-1.61-1.46-1.12.98-1.76 2.08-1.76 3.08l.1 2-.1-2Zm-1.82 2.95c.74.33 1.31.84 1.67 1.46l-1.67 2h1.67l-1-2Zm0 0c-.22-.1-.47-.19-.73-.28-1.12 1.9-2.07 3.32-3.87 3.32h-4c-1.8 0-2.75-1.42-3.87-3.32-.26.09-.51.18-.73.28 1.12 2.9 2.07 3.32 3.87 3.32h4c1.8 0 2.75-.42 3.87-3.32l-1-2Zm1.82-1c.36-.1.68-.24.96-.41.51-.31.86-.71 1.05-1.19.19-.48.24-1.02.13-1.57-.04-.21-.1-.43-.17-.63-1.12.98-1.76 2.08-1.76 3.08l.1 2-.1-2Z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="h6 text-gray-400 mb-1">Pending Requests</h2>
                        <h3 class="fw-extrabold mb-0 text-dark">{{ $overview['pending_count'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="bulkForm" action="{{ route('Admin.AdminSalarySettlementBulk') }}" method="POST">
        @csrf
        <input type="hidden" name="action_type" id="action_type" value="">

        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="mb-0 fw-bold text-dark">Recent Requests</h6>

                <div id="bulkActions" class="d-none d-flex align-items-center gap-2 flex-wrap">
                    <span class="text-muted small fw-bold px-2"><span id="selectedCount">0</span> Selected</span>
                    <button type="button" class="btn btn-sm btn-success fw-bold px-3 shadow-sm d-flex align-items-center" onclick="submitBulk('approve')">
                        <i class="fas fa-check me-1"></i> Approve
                    </button>
                    <button type="button" class="btn btn-sm btn-danger fw-bold px-3 shadow-sm d-flex align-items-center" onclick="submitBulk('reject')">
                        <i class="fas fa-times me-1"></i> Reject & Refund
                    </button>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-nowrap mb-0 align-middle">
                        <thead class="bg-light text-muted small text-uppercase fw-semibold">
                            <tr>
                                <th class="ps-4" style="width: 40px;">
                                    <input class="form-check-input shadow-none" type="checkbox" id="selectAll">
                                </th>
                                <th>Date</th>
                                <th>User</th>
                                <th>Bank Details</th>
                                <th>Amount</th>
                                <th class="pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($settlements as $row)
                                <tr>
                                    <td class="ps-4">
                                        @if($row->status === 'pending')
                                            <input class="form-check-input row-checkbox shadow-none" type="checkbox" name="ids[]" value="{{ $row->id }}">
                                        @else
                                            <input class="form-check-input" type="checkbox" disabled>
                                        @endif
                                    </td>
                                    <td class="small text-muted fw-medium">{{ $row->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $row->user->name }}</div>
                                        <div class="small text-muted">{{ $row->user->email }}</div>
                                        <div class="small text-muted">{{ $row->user->referral_code }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $row->user->account->bank_name ?? 'N/A' }}</div>
                                        <div class="small text-muted">{{ $row->user->account->account_holder_name ?? 'N/A' }}</div>
                                        <div class="small text-muted">A/C: <span class="fw-medium text-dark">{{ $row->user->account->account_number ?? 'N/A' }}</span></div>
                                        <div class="small text-muted">IFSC: <span class="fw-medium text-dark">{{ $row->user->account->ifsc_code ?? 'N/A' }}</span></div>
                                    </td>
                                    <td class="fw-bolder text-dark fs-6">₹{{ number_format($row->amount, 2) }}</td>
                                    <td class="pe-4">
                                        @if($row->status === 'pending')
                                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending</span>
                                        @elseif($row->status === 'approved')
                                            <span class="badge bg-success px-3 py-2 rounded-pill">Approved</span>
                                        @else
                                            <span class="badge bg-danger px-3 py-2 rounded-pill">Rejected</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted mb-3"><i class="fas fa-check-circle fa-3x opacity-25"></i></div>
                                        <h5 class="fw-bold text-dark">All Caught Up!</h5>
                                        <p class="text-muted mb-0">No pending settlements found.</p>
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
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.row-checkbox');
        const bulkActions = document.getElementById('bulkActions');
        const selectedCount = document.getElementById('selectedCount');

        function updateUI() {
            const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
            selectedCount.innerText = checkedCount;

            if (checkedCount > 0) {
                bulkActions.classList.remove('d-none');
            } else {
                bulkActions.classList.add('d-none');
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
                updateUI();
            });
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                if (!this.checked) selectAll.checked = false;
                if (document.querySelectorAll('.row-checkbox:checked').length === checkboxes.length) {
                    selectAll.checked = true;
                }
                updateUI();
            });
        });
    });

    function submitBulk(actionType) {
        const confirmMessage = actionType === 'approve'
            ? 'Are you sure you want to APPROVE the selected requests?'
            : 'Are you sure you want to REJECT the selected requests and refund the wallets?';

        if (confirm(confirmMessage)) {
            document.getElementById('action_type').value = actionType;
            document.getElementById('bulkForm').submit();
        }
    }
</script>
@endsection