@extends('layouts.Dashboard')

@section('title')
    Kesariya - Network Booking
@endsection

@section('content')
    <div class="d-flex justify-content-between w-100 flex-wrap mb-3">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4">Secure Network Position (Booking)</h1>
            <p class="mb-0">Reserve your spot in the network and start earning commissions immediately. You will have 90
                days to upgrade.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow components-section">
                <div class="card-body">
                    {{-- Only show the form if they DON'T have an active booking --}}
                    @if(!auth()->user()->booking || auth()->user()->booking->status !== 'active')
                        <form action="{{ route('StoreBooking') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                @if ($errors->any())
                                    <div class="col-12">
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @endif

                                <div class="col-lg-6 col-sm-6">
                                    <div class="mb-4">
                                        <label for="amount">Booking Amount (Fixed)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">₹</span>
                                            <input type="number" class="form-control" id="amount" name="amount" value="1000"
                                                readonly>
                                        </div>
                                        <small class="form-text text-muted">The network holding fee is strictly ₹1,000.</small>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-sm-6">
                                    <div class="mb-4">
                                        <label for="tranx_id">Transaction ID</label>
                                        <input type="text" class="form-control" id="tranx_id" name="tranx_id" required
                                            placeholder="e.g., UPI-1234567890">
                                        <small class="form-text text-muted">Please share the transaction ID to validate your
                                            payment.</small>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 mb-4">
                                    <label for="payment_screenshot" class="form-label">Payment Screenshot</label>
                                    <input class="form-control" type="file" id="payment_screenshot" name="payment_screenshot"
                                        accept="image/png, image/jpeg, image/jpg"
                                        onchange="previewImage(event, 'screenshot_preview')">

                                    <div class="mt-2 text-center bg-gray-100 border rounded p-2 d-none position-relative"
                                        id="screenshot_preview_container">
                                        <button type="button"
                                            class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-2 shadow"
                                            title="Remove image"
                                            onclick="removeImagePreview('payment_screenshot', 'screenshot_preview')">
                                            <i class="bi bi-x">x</i>
                                        </button>
                                        <img id="screenshot_preview" src="" alt="Screenshot Preview"
                                            class="img-fluid rounded shadow-sm" style="max-height: 200px; object-fit: contain;">
                                    </div>
                                </div>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-gray-800">Confirm Booking</button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-info mb-0" role="alert">
                            <h4 class="alert-heading h5">You already have an active booking!</h4>
                            <p class="mb-0">You have successfully secured your position in the network. Please upgrade your
                                account to a full investment to unlock passive ROI.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between w-100 flex-wrap mb-3 mt-4">
        <div class="mb-3 mb-lg-0">
            <h2 class="h5">Your Booking Status</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow">
                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th class="border-bottom" scope="col">Date Reserved</th>
                                <th class="border-bottom" scope="col">Amount</th>
                                <th class="border-bottom" scope="col">Status</th>
                                <th class="border-bottom" scope="col">Deadline</th>
                                <th class="border-bottom" scope="col">Up. Investment ID</th>
                                <th class="border-bottom" scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(auth()->user()->bookings)
                                @php
                                    $booking = auth()->user()->bookings;
                                    $daysLeft = now()->diffInDays($booking->expires_at, false);
                                @endphp
                                <tr>
                                    <td class="text-gray-900 fw-bold">
                                        {{ $booking->created_at->format('d M Y') }}
                                    </td>
                                    <td class="fw-bold text-success">
                                        ₹{{ number_format($booking->amount, 2) }}
                                    </td>
                                    <td>
                                        @if($booking->status === 'active')
                                            <span class="badge bg-warning text-dark">Pending Upgrade</span>
                                            @elseif($booking->status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                             @elseif($booking->status === 'reject')
                                            <span class="badge bg-danger">Rejected</span>
                                        @elseif($booking->status === 'upgraded')
                                            <span class="badge bg-success">Upgraded</span>
                                        @elseif($booking->status === 'expired')
                                            <span class="badge bg-danger">Expired</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($booking->status === 'active')
                                            @if($daysLeft > 0)
                                                <span class="fw-bold {{ $daysLeft <= 10 ? 'text-danger' : 'text-info' }}">
                                                    {{ ceil($daysLeft) }} Days Left
                                                </span>
                                            @else
                                                <span class="fw-bold text-danger">Expires Today!</span>
                                            @endif
                                            <div class="small text-muted">{{ $booking->expires_at}}</div>
                                        @else
                                            <span class="text-muted">--</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($booking->upgraded_investment_id != null)
                                            {{ $booking->upgraded_investment_id  }}
                                        @else
                                            <span class="text-muted">--</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($booking->status === 'active' || $booking->status === 'expired')
                                            <button type="button" class="btn btn-sm btn-success d-inline-flex align-items-center"
                                                data-bs-toggle="modal" data-bs-target="#upgradeModal">
                                                <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                                </svg>
                                                Upgrade Now
                                            </button>
                                        @else
                                            <button class="btn btn-sm btn-gray-200" disabled>Unavailable</button>
                                        @endif
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        You do not have any active or past bookings.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->bookings && auth()->user()->bookings->status === 'active')
        <div class="modal fade" id="upgradeModal" tabindex="-1" aria-labelledby="upgradeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="upgradeModalLabel">Upgrade to Full Investment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('UpgradeBookingToInvestment') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="alert alert-info">
                                You must pay a minimum of <strong>₹9,000</strong> to activate your ROI and secure your network
                                rank permanently.
                            </div>
                            <div class="mb-3">
                                <label for="payment_amount" class="form-label">Upgrade Amount</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" class="form-control" id="payment_amount" name="payment_amount"
                                        min="9000" step="100" required placeholder="9000">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="upgrade_tranx_id" class="form-label">Transaction ID</label>
                                <input type="text" class="form-control" id="upgrade_tranx_id" name="tranx_id" required
                                    placeholder="Enter Transaction ID">
                            </div>
                            <div class="mb-3">
                                <label for="receipt_image" class="form-label">Kesariya Gold Purchase Receipt</label>
                                <input class="form-control" type="file" id="receipt_image" name="receipt_image"
                                    accept="image/png, image/jpeg, image/jpg" onchange="previewImage(event, 'receipt_preview')">

                                <div class="mt-2 text-center bg-gray-100 border rounded p-2 d-none position-relative"
                                    id="receipt_preview_container">
                                    <button type="button"
                                        class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-2 shadow"
                                        title="Remove image" onclick="removeImagePreview('receipt_image', 'receipt_preview')">
                                        <i class="bi bi-x">x</i>
                                    </button>
                                    <img id="receipt_preview" src="" alt="Receipt Preview" class="img-fluid rounded shadow-sm"
                                        style="max-height: 200px; object-fit: contain;">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="p_screenshot" class="form-label">Payment Screenshot</label>
                                <input class="form-control" type="file" id="p_screenshot" name="p_screenshot"
                                    accept="image/png, image/jpeg, image/jpg"
                                    onchange="previewImage(event, 'p_screenshot_preview')">

                                <div class="mt-2 text-center bg-gray-100 border rounded p-2 d-none position-relative"
                                    id="p_screenshot_preview_container">
                                    <button type="button"
                                        class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-2 shadow"
                                        title="Remove image"
                                        onclick="removeImagePreview('p_screenshot', 'p_screenshot_preview')">
                                        <i class="bi bi-x">x</i>
                                    </button>
                                    <img id="p_screenshot_preview" src="" alt="Screenshot Preview"
                                        class="img-fluid rounded shadow-sm" style="max-height: 200px; object-fit: contain;">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-link text-gray-600" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Submit Upgrade</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <script>
        function previewImage(event, previewId) {
            const input = event.target;
            const previewImg = document.getElementById(previewId);
            const container = document.getElementById(previewId + '_container');

            // Update placeholder to show unique rename applied
            const baseName = previewId.split('_')[0]; // "receipt" or "screenshot"
            const uniqueUniqueNameSpan = document.getElementById(baseName + '_unique_name');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                    container.classList.remove('d-none'); // Reveal the container
                    uniqueUniqueNameSpan.innerHTML = baseName + '_XXXXXXX.webp (Applied)'; // Feedback
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        // 🛑 NEW Function to clear both the preview AND the input itself
        function removeImagePreview(inputId, previewId) {
            // 1. Reset the actual file input field (CRITICAL!)
            document.getElementById(inputId).value = '';

            // 2. Clear and hide the visual preview
            const previewImg = document.getElementById(previewId);
            const container = document.getElementById(previewId + '_container');
            previewImg.src = '';
            container.classList.add('d-none');
        }
    </script>
@endsection