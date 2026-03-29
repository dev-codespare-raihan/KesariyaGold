@extends('layouts.AdminDashboard')

@section('title')
    Kesariya Admin - All Bookings
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('Admin.AdminDashboard') }}">
                            <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">Network Bookings</a></li>
                    <li class="breadcrumb-item active" aria-current="page">All Bookings</li>
                </ol>
            </nav>
            <h2 class="h4">All Network Bookings</h2>
            <p class="mb-0">Complete history of all ₹1,000 network position bookings.</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="#" class="btn btn-sm btn-gray-800 d-inline-flex align-items-center">
                <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                Create Manual Booking
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm border-0 d-flex align-items-center mb-4" role="alert">
            <div class="text-white">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger shadow-sm border-0 d-flex align-items-center mb-4" role="alert">
            <div class="text-white">{{ session('error') }}</div>
        </div>
    @endif

    <div class="card card-body border-0 shadow table-wrapper table-responsive mb-3">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th class="border-gray-200">ID</th>
                    <th class="border-gray-200">User Details</th>
                    <th class="border-gray-200">Amount</th>
                    <th class="border-gray-200">Status</th>
                    <th class="border-gray-200">Transaction ID</th>
                    <th class="border-gray-200">Date & Time</th>
                    <th class="border-gray-200">Up. Invest ID</th>
                    <th class="border-gray-200">Proof</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>
                            <span class="fw-bold">#{{ $booking->user->referral_code }}</span>
                        </td>

                        <td>
                            <span class="fw-normal d-block fw-bold text-gray-900">{{ $booking->user->name }}</span>
                            <span class="small text-muted">{{ $booking->user->email }}</span>
                        </td>

                        <td>
                            <span class="fw-bold text-success">₹{{ number_format($booking->amount, 0) }}</span>
                        </td>

                        <td>
                            @if($booking->status === 'active')
                                <span class="badge bg-success">Active</span>
                                @if($booking->expires_at)
                                    <div class="small text-muted mt-1">
                                        Exp: {{ \Carbon\Carbon::parse($booking->expires_at)->format('d M, y') }}
                                    </div>
                                @endif
                            @elseif($booking->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($booking->status === 'expired')
                                <span class="badge bg-danger">Expired</span>
                            @else
                                <span class="badge bg-success text-white">{{ ucfirst($booking->status) }}</span>
                            @endif
                        </td>

                        <td>
                            <span class="fw-normal">
                                {{ $booking->trnx_id ?? 'N/A' }}
                                @if(str_starts_with($booking->trnx_id, 'ADMIN-MANUAL'))
                                    <span class="badge bg-gray-200 text-dark ms-1" title="Created manually by Admin">Manual</span>
                                @endif
                            </span>
                        </td>

                        <td>
                            <span class="fw-normal">{{ $booking->created_at->format('d M Y') }}</span><br>
                            <span class="small text-muted">{{ $booking->created_at->format('h:i A') }}</span>
                        </td>
                        
                        <td>
                            <span class="fw-normal">
                                {{ $booking->upgraded_investment_id ?? 'N/A' }}
                            </span>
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <p class="mb-0">No network bookings found in the system yet.</p>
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
                    <img src="" id="proofModalImage" class="img-fluid rounded shadow-sm border" alt="Transaction Proof"
                        style="max-height: 75vh; object-fit: contain;">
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
        
        // Listen for the modal to open
        proofModal.addEventListener('show.bs.modal', function (event) {
            // Button that triggered the modal
            var button = event.relatedTarget;
            
            // Extract info from data-* attributes
            var imageUrl = button.getAttribute('data-image');
            var modalTitle = button.getAttribute('data-title');
            
            // Update the modal's content
            var modalImageElement = proofModal.querySelector('#proofModalImage');
            var modalTitleElement = proofModal.querySelector('#proofModalLabel');
            
            modalImageElement.src = imageUrl;
            modalTitleElement.textContent = modalTitle;
        });

        // Clear the image when modal closes so the old image doesn't flash next time
        proofModal.addEventListener('hidden.bs.modal', function () {
            var modalImageElement = proofModal.querySelector('#proofModalImage');
            modalImageElement.src = '';
        });
    });
</script>
@endsection