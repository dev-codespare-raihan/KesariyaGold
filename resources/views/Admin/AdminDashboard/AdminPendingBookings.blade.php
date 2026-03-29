@extends('layouts.AdminDashboard')

@section('title')
    Kesariys Admin - Pending Bookings
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('Admin.AdminDashboard') }}">
                            <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="">Network Bookings</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pending Approvals</li>
                </ol>
            </nav>
            <h2 class="h4">Pending Verification Queue</h2>
            <p class="mb-0">Review payment proofs and activate network positions.</p>
        </div>
    </div>

    <div class="card card-body border-0 shadow table-wrapper table-responsive mb-3">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th class="border-gray-200">User Details</th>
                    <th class="border-gray-200">Amount</th>
                    <th class="border-gray-200">Transaction ID</th>
                    <th class="border-gray-200">Submitted On</th>
                    <th class="border-gray-200">Document Proof</th>
                    <th class="border-gray-200 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>
                            <span class="fw-normal d-block fw-bold text-gray-900">{{ $booking->user->name }}</span>
                            <span class="small text-muted">{{ $booking->user->email }}</span>
                        </td>
                        
                        <td>
                            <span class="fw-bold text-success">₹{{ number_format($booking->amount, 0) }}</span>
                        </td>
                        
                        <td>
                            <span class="fw-normal text-monospace font-monospace bg-gray-100 px-2 py-1 rounded">
                                {{ $booking->trnx_id ?? 'N/A' }}
                            </span>
                        </td>
                        
                        <td>
                            <span class="fw-normal">{{ $booking->created_at->format('d M Y') }}</span><br>
                            <span class="small text-muted">{{ $booking->created_at->diffForHumans() }}</span>
                        </td>

                        <td>
                            @if($booking->receipt_image || $booking->payment_screenshot)
                                <div class="d-flex flex-column gap-2">
                                    @if($booking->receipt_image)
                                        <button type="button"
                                            class="btn btn-link text-info fw-bold small p-0 m-0 text-start text-decoration-none"
                                            data-bs-toggle="modal" data-bs-target="#proofModal"
                                            data-image="{{ Storage::url($booking->receipt_image) }}"
                                            data-title="Gold Receipt - Booking #{{ $booking->id }}">
                                            <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                </path>
                                            </svg>
                                            View Receipt
                                        </button>
                                    @endif
                                    @if($booking->payment_screenshot)
                                        <button type="button"
                                            class="btn btn-link text-info fw-bold small p-0 m-0 text-start text-decoration-none"
                                            data-bs-toggle="modal" data-bs-target="#proofModal"
                                            data-image="{{ Storage::url($booking->payment_screenshot) }}"
                                            data-title="Payment Screenshot - Booking #{{ $booking->id }}">
                                            <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                </path>
                                            </svg>
                                            View Payment
                                        </button>
                                    @endif
                                </div>
                            @else
                                <span class="small text-muted fst-italic">Manual Entry</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <form action="{{ route('Admin.PendingBookingApprove', $booking->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success d-inline-flex align-items-center" onclick="return confirm('Are you sure you want to APPROVE this booking? This will activate their network position and start the 90-day timer.')">
                                        <svg class="icon icon-xs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Approve
                                    </button>
                                </form>

                                <form action="{{ route('Admin.PendingBookingReject', $booking->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger d-inline-flex align-items-center" onclick="return confirm('Are you sure you want to REJECT this booking? This action cannot be undone easily.')">
                                        <svg class="icon icon-xs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Reject & Remove
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <svg class="icon icon-lg mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            <p class="mb-0 fs-5">All caught up!</p>
                            <p class="small">There are no pending bookings awaiting verification.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="card-footer px-3 border-0 d-flex flex-column flex-lg-row align-items-center justify-content-between">
            {{ $bookings->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <div class="modal fade" id="proofModal" tabindex="-1" aria-labelledby="proofModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title h5 fw-bold" id="proofModalLabel">Document Proof</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pt-2">
                    <img src="" id="proofModalImage" class="img-fluid rounded shadow-sm border" alt="Transaction Proof" style="max-height: 75vh; object-fit: contain;">
                </div>
                <div class="modal-footer border-top-0 pt-0 justify-content-center">
                    <button type="button" class="btn btn-gray-800" data-bs-dismiss="modal">Close Viewer</button>
                </div>
            </div>
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var proofModal = document.getElementById('proofModal');
        
        if(proofModal) {
            proofModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var imageUrl = button.getAttribute('data-image');
                var modalTitle = button.getAttribute('data-title');
                
                var modalImageElement = proofModal.querySelector('#proofModalImage');
                var modalTitleElement = proofModal.querySelector('#proofModalLabel');
                
                modalImageElement.src = imageUrl;
                modalTitleElement.textContent = modalTitle;
            });

            proofModal.addEventListener('hidden.bs.modal', function () {
                var modalImageElement = proofModal.querySelector('#proofModalImage');
                modalImageElement.src = '';
            });
        }
    });
</script>
@endsection