@extends('layouts.Dashboard')
@section('title')
    Kesariya - Salary Contracts
@endsection
@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0 fw-bolder">Salary Contracts</h2>
            <p class="text-muted">Track your active ranks, historical achievements, and payout ledgers.</p>
        </div>
    </div>

    @if($salaries->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <div class="icon-shape icon-shape-gray-400 rounded-circle mb-3 mx-auto" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center; background: #f3f4f6;">
                    <svg class="icon icon-lg text-muted" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" clip-rule="evenodd"></path></svg>
                </div>
                <h4 class="text-muted">No Salaries Unlocked Yet</h4>
                <p class="text-muted mb-0">Build your network volume to unlock your first monthly salary!</p>
            </div>
        </div>
    @else
        <div class="row">
            @foreach($salaries as $salary)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 {{ $salary->status === 'active' ? 'border-top border-success border-4' : '' }}">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold mb-0 text-dark">{{ $salary->salaryRank->name }}</h5>
                                
                                @if($salary->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($salary->status === 'upgraded')
                                    <span class="badge bg-info text-dark">Upgraded</span>
                                @else
                                    <span class="badge bg-secondary">Completed</span>
                                @endif
                            </div>

                            <div class="mb-3 border-bottom pb-3">
                                <h3 class="fw-bolder text-success mb-0">₹{{ number_format($salary->salaryRank->monthly_income, 0) }}<span class="fs-6 text-muted fw-normal"> /mo</span></h3>
                                <small class="text-muted">Duration: {{ $salary->months_paid }} of {{ $salary->salaryRank->payout_duration_months }} Months Paid</small>
                            </div>

                            @php
                                $progress = ($salary->months_paid / $salary->salaryRank->payout_duration_months) * 100;
                            @endphp
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar {{ $salary->status === 'active' ? 'bg-success' : 'bg-secondary' }}" role="progressbar" style="width: {{ $progress }}%;" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <div class="text-muted small fw-semibold">
                                    @if($salary->status === 'active' && $salary->next_payout_date)
                                        Next Pay: <span class="text-dark">{{ \Carbon\Carbon::parse($salary->next_payout_date)->format('d M, Y') }}</span>
                                    @else
                                        Contract Closed
                                    @endif
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary fw-bold" data-bs-toggle="modal" data-bs-target="#transactionModal-{{ $salary->id }}">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="transactionModal-{{ $salary->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-light border-0">
                                <h5 class="modal-title fw-bold">
                                    {{ $salary->salaryRank->name }} - Transaction Ledger
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                @if($salary->salaryTransactions->isEmpty())
                                    <div class="text-center py-5 text-muted">
                                        No payments have been processed for this rank yet.
                                    </div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0 text-nowrap">
                                            <thead class="table-info small text-uppercase">
                                                <tr>
                                                    <th class="ps-4">Date</th>
                                                    <th>Tnx ID</th>
                                                    <th>Description</th>
                                                    <th class="text-end pe-4">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($salary->salaryTransactions as $tnx)
                                                    <tr>
                                                        <td class="ps-4 text-muted small">
                                                            {{ $tnx->created_at->format('d M Y, h:i A') }}
                                                        </td>
                                                        <td class="fw-semibold text-primary small">
                                                            {{ $tnx->tnx_id }}
                                                        </td>
                                                        <td class="small">
                                                            {{ $tnx->description }}
                                                        </td>
                                                        <td class="text-end pe-4 fw-bold text-success">
                                                            +₹{{ number_format($tnx->amount, 2) }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                            <div class="modal-footer bg-light border-0">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection