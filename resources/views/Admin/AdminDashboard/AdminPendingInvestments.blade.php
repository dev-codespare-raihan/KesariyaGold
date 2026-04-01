@extends('layouts.AdminDashboard')

@section('title')
    Kesariys Admin - Pending Investments
@endsection
@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">Pending Investment Approvals</h2>
            <p class="mb-0">Review user payment submissions before activating their ROI contracts.</p>
        </div>
    </div>

    <div class="table-settings mb-4 pb-3 border-bottom">
        <div class="row align-items-center justify-content-between">
            <div class="col col-md-6 col-lg-4 col-xl-4">
                <form method="GET" action="{{ route('Admin.AdminPendingInvestments') }}" class="d-flex">
                    <div class="input-group me-2 me-lg-3 fmxw-400">
                        <span class="input-group-text">
                            <svg class="icon icon-xs" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Search Trx ID or User...">
                    </div>
                    @if(request()->has('search'))
                        <a href="{{ route('Admin.AdminPendingInvestments') }}" class="btn btn-outline-danger ms-2">Clear</a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <div class="card card-body border-0 shadow table-wrapper table-responsive mb-3">
        <table class="table table-hover align-items-center">
            <thead class="thead-light">
                <tr>
                    <th class="border-0 rounded-start">User Info</th>
                    <th class="border-0">Requested Package</th>
                    <th class="border-0">Transaction ID</th>
                    <th class="border-0">Submitted On</th>
                    <th class="border-0 rounded-end text-center">Admin Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingInvestments as $inv)
                    <tr>
                        <td>
                            <div class="d-block">
                                <span class="fw-bold d-block text-gray-900">{{ $inv->user->name ?? 'Deleted User' }}</span>
                                <span class="small text-muted">{{ $inv->user->referral_code ?? 'N/A' }}</span>
                            </div>
                        </td>

                        <td>
                            <span class="fw-bold text-success fs-6">₹{{ number_format($inv->amount) }}</span>
                        </td>

                        <td>
                            <span class="fw-bold font-monospace text-gray-800 d-block mb-2">{{ $inv->tnx_id }}</span>

                            <div class="d-flex flex-column gap-2 mt-1">
                                @if($inv->payment_screenshot)
                                    <button type="button"
                                        class="badge bg-gray-100 text-info border border-gray-200 d-inline-flex align-items-center p-2 text-start"
                                        style="width: fit-content; cursor: pointer;" data-bs-toggle="modal"
                                        data-bs-target="#modal-screenshot-{{ $inv->id }}">
                                        <svg class="icon icon-xxs me-1" fill="currentColor" viewBox="0 0 20 20"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd"
                                                d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        View Screenshot
                                    </button>

                                    <div class="modal fade" id="modal-screenshot-{{ $inv->id }}" tabindex="-1"
                                        aria-labelledby="modal-screenshot-label-{{ $inv->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title" id="modal-screenshot-label-{{ $inv->id }}">Payment
                                                        Screenshot - {{ $inv->transaction_id }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-center pt-3 pb-4">
                                                    <img src="{{ asset('storage/' . $inv->payment_screenshot) }}"
                                                        class="img-fluid rounded shadow-sm" alt="Payment Screenshot"
                                                        style="max-height: 70vh; object-fit: contain;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if($inv->receipt_image)
                                    <button type="button"
                                        class="badge bg-gray-100 text-tertiary border border-gray-200 d-inline-flex align-items-center p-2 text-start"
                                        style="width: fit-content; cursor: pointer;" data-bs-toggle="modal"
                                        data-bs-target="#modal-receipt-{{ $inv->id }}">
                                        <svg class="icon icon-xxs me-1" fill="currentColor" viewBox="0 0 20 20"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" clip-rule="evenodd">
                                            </path>
                                            <path fill-rule="evenodd"
                                                d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        View Receipt
                                    </button>

                                    <div class="modal fade" id="modal-receipt-{{ $inv->id }}" tabindex="-1"
                                        aria-labelledby="modal-receipt-label-{{ $inv->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title" id="modal-receipt-label-{{ $inv->id }}">Receipt Image -
                                                        {{ $inv->transaction_id }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-center pt-3 pb-4">
                                                    <img src="{{ asset('storage/' . $inv->receipt_image) }}"
                                                        class="img-fluid rounded shadow-sm" alt="Receipt Image"
                                                        style="max-height: 70vh; object-fit: contain;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if(!$inv->payment_screenshot && !$inv->receipt_image)
                                    <span class="small text-danger fst-italic">No attachments provided</span>
                                @endif
                            </div>
                        </td>

                        <td>
                            <span class="fw-normal">{{ $inv->created_at->format('d M Y') }}</span>
                            <div class="small text-muted">{{ $inv->created_at->diffForHumans() }}</div>
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <form action="{{ route('Admin.AdminPendingInvestmentApprove', $inv) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to approve this investment? The 30-month ROI timer will begin immediately.');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success d-inline-flex align-items-center">
                                        <svg class="icon icon-xs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Approve
                                    </button>
                                </form>

                                <form action="{{ route('Admin.AdminPendingInvestmentReject', $inv) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to reject and cancel this request?');">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-sm btn-outline-danger d-inline-flex align-items-center">
                                        <svg class="icon icon-xs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <svg class="icon icon-lg text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h5 class="fw-normal mt-2">No pending investments</h5>
                            <p>All user requests have been processed.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $pendingInvestments->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection