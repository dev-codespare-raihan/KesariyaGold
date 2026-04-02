@extends('layouts.AdminDashboard')
@section('title')
    Kesariya Admin - Withdrawal Process
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">Pending Payouts</h2>
            <p class="mb-0">Generate, filter, and bulk-process pending bank transfers.</p>
            <a href="{{ route('Admin.AdminGenerateWithdrawalPDF') }}" id="generate-btn" class="btn btn-sm btn-danger d-inline-flex align-items-center shadow-sm m-2">
                <svg class="icon icon-xs me-2" id="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 3.5A1.5 1.5 0 0 1 4.5 2h6.879a1.5 1.5 0 0 1 1.06.44l4.122 4.12A1.5 1.5 0 0 1 17 7.622V16.5a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 3 16.5v-13Z"></path>
                </svg>
                <span id="btn-text">Generate PDF Report</span>
            </a>
        </div>

        <div class="btn-toolbar mb-2 mb-md-0 gap-2">
            @if($alreadyRunToday)
                <div class="d-flex align-items-center bg-success text-white px-3 py-2 rounded shadow-sm">
                    <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="fw-bold fs-6">Settled for Today</span>
                </div>
            @else
                <form id="generate-form" action="{{ route('Admin.AdminGenerateWithdraw') }}" method="POST">
                    @csrf
                    <button type="submit" id="generate-btn"
                        class="btn btn-sm btn-danger d-inline-flex align-items-center shadow-sm"
                        onclick="return confirm('WARNING: This will sweep all wallets. Proceed?');">
                        <svg class="icon icon-xs me-2" id="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span id="btn-text">Settle All Accounts</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="card card-body border-0 shadow mb-4">
        <form action="{{ url()->current() }}" method="GET">
            <div class="row align-items-end">
                <div class="col-12 col-md-4 mb-3 mb-md-0">
                    <label class="form-label small fw-bold">Search User</label>
                    <div class="input-group">
                        <span class="input-group-text"><svg class="icon icon-xs" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg></span>
                        <input type="text" name="search" class="form-control" placeholder="Name, Email, or Referral ID"
                            value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-12 col-md-3 mb-3 mb-md-0">
                    <label class="form-label small fw-bold">From Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-12 col-md-3 mb-3 mb-md-0">
                    <label class="form-label small fw-bold">To Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-info">Filter</button>
                    @if(request()->hasAny(['search', 'start_date', 'end_date']))
                        <a href="{{ url()->current() }}" class="btn btn-outline-gray-400">Clear</a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <form id="bulk-action-form" method="POST">
        @csrf

        <div id="bulk-actions-container"
            class="card card-body bg-gray-50 border-gray-200 border border-bottom-0 shadow-sm d-none rounded-top px-3 py-2 my-2"
            style="margin-bottom: -1px; z-index: 10; position: relative;">
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark"><span id="selected-count" class="text-primary fs-5">0</span> rows
                    selected</span>
                <div class="d-flex gap-2">
                    <button type="submit" formaction="{{ route('Admin.AdminBulkApprove') }}" class="btn btn-sm btn-success shadow-sm"
                        onclick="return confirm('Approve all selected payouts?');">
                        <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Approve Selected
                    </button>
                    <button type="submit" formaction="{{ route('Admin.AdminBulkReject') }}" class="btn btn-sm btn-danger shadow-sm"
                        onclick="return confirm('Reject and refund all selected payouts?');">
                        <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                        Reject Selected
                    </button>
                </div>
            </div>
        </div>

        <div class="card card-body border-0 shadow table-wrapper table-responsive rounded-bottom mb-4">
            <table class="table table-hover align-items-center">
                <thead class="thead-light">
                    <tr>
                        <th class="border-0 rounded-start" style="width: 40px;">
                            <input type="checkbox" id="select-all" class="form-check-input" style="cursor: pointer;">
                        </th>
                        <th class="border-0">User Info</th>
                        <th class="border-0">Bank Info</th>
                        <th class="border-0">Wallet Source</th>
                        <th class="border-0">Gross Total</th>
                        <th class="border-0 text-danger">Fee (10%)</th>
                        <th class="border-0 text-success">Net Payable</th>
                        <th class="border-0">W. Date</th>
                        <th class="border-0 rounded-end text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($withdrawals as $withdrawal)
                        <tr>
                            <td>
                                <input type="checkbox" name="withdrawal_ids[]" value="{{ $withdrawal->id }}"
                                    class="form-check-input row-checkbox" style="cursor: pointer;">
                            </td>
                            <td>
                                <div class="d-block">
                                    <span
                                        class="fw-bold d-block text-gray-900">{{ $withdrawal->user->name ?? 'Deleted User' }}</span>
                                    <span class="small text-muted">{{ $withdrawal->user->referral_code ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-block">
                                    <span class="small d-block fw-bold">Bank Name : {{ $withdrawal->user->account->bank_name ?? 'N/A' }}</span>
                                    <span class="small d-block fw-bold">Account No. : {{ $withdrawal->user->account->account_number ?? 'N/A' }}</span>
                                    <span class="small d-block fw-bold">IFSC Code : {{ $withdrawal->user->account->ifsc_code ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    @if($withdrawal->investment_amount > 0)
                                        <span class="d-block text-dark">ROI:
                                            ₹{{ number_format($withdrawal->investment_amount, 2) }}</span>
                                    @endif
                                    @if($withdrawal->commission_amount > 0)
                                        <span class="d-block text-tertiary">Com:
                                            ₹{{ number_format($withdrawal->commission_amount, 2) }}</span>
                                    @endif
                                </div>
                            </td>
                            <td><span class="fw-normal">₹{{ number_format($withdrawal->gross_amount, 2) }}</span></td>
                            <td><span class="fw-bold text-danger">-₹{{ number_format($withdrawal->admin_fee, 2) }}</span></td>
                            <td><span
                                    class="fw-extrabold text-success fs-6">₹{{ number_format($withdrawal->net_payable, 2) }}</span>
                            </td>
                            <td>
                               {{ \Carbon\Carbon::parse($withdrawal->created_at)->format('d-m-Y') }}
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning text-dark px-2 py-1">Pending</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <h5 class="fw-normal mt-2">No pending withdrawals found</h5>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $withdrawals->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </form>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // --- 1. BULLETPROOF BULK CHECKBOX LOGIC ---
            const masterCheckbox = document.getElementById('select-all');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');
            const bulkContainer = document.getElementById('bulk-actions-container');
            const selectedCountText = document.getElementById('selected-count');

            // Function to update UI based on selected checkboxes
            function updateBulkToolbar() {
                const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
                const count = checkedBoxes.length;

                if (count > 0) {
                    bulkContainer.classList.remove('d-none');
                    selectedCountText.innerText = count;
                } else {
                    bulkContainer.classList.add('d-none');
                    masterCheckbox.checked = false; // Failsafe
                }
            }

            // Master Checkbox Click
            if (masterCheckbox) {
                masterCheckbox.addEventListener('change', function () {
                    rowCheckboxes.forEach(cb => cb.checked = this.checked);
                    updateBulkToolbar();
                });
            }

            // Individual Row Checkbox Click
            rowCheckboxes.forEach(cb => {
                cb.addEventListener('change', function () {
                    // If a child is unchecked, uncheck the master
                    if (!this.checked) {
                        masterCheckbox.checked = false;
                    }

                    // If all children are checked, check the master
                    const allChecked = document.querySelectorAll('.row-checkbox:checked').length === rowCheckboxes.length;
                    if (allChecked && rowCheckboxes.length > 0) {
                        masterCheckbox.checked = true;
                    }

                    updateBulkToolbar();
                });
            });

            // --- 2. GENERATE BUTTON LOADING STATE ---
            const generateForm = document.getElementById('generate-form');
            if (generateForm) {
                generateForm.addEventListener('submit', function () {
                    const btn = document.getElementById('generate-btn');
                    const text = document.getElementById('btn-text');
                    const icon = document.getElementById('btn-icon');

                    btn.classList.add('disabled');
                    btn.style.pointerEvents = 'none';
                    text.innerHTML = 'Sweeping Wallets...';
                    if (icon) icon.style.display = 'none';
                });
            }
        });
    </script>
@endsection