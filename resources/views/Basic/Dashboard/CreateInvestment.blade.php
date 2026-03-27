@extends('layouts.Dashboard')
@section('title')
    Kesariya - Create Investment
@endsection
@section('content')
    <div class="d-flex justify-content-between w-100 flex-wrap mb-3">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4">Create New Investments</h1>
            <p class="mb-0">Dozens of reusable components built to provide buttons, alerts, popovers, and more.</p>
        </div>
    </div>
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow components-section">
                <div class="card-body">
                    <form action="{{ route('StoreInvestment') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            @if ($errors->any())
                                <div>
                                    <ul class="text-danger">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="col-lg-6 col-sm-6">
                                <!-- Form -->
                                <div class="mb-4">
                                    <label for="amount">Amount</label>
                                    <input type="number" class="form-control" id="amount" name="amount" step="0.01" min="0"
                                        aria-describedby="amount">
                                    <small id="amount" class="form-text text-muted">Enter the amount you want to invest in
                                        Kesariya Gold.</small>
                                </div>
                                <!-- End of Form -->
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <!-- Form -->
                                <div class="mb-4">
                                    <label for="tranx_id">Transaction ID </label>
                                    <input type="text" class="form-control" id="tranx_id" name="tranx_id"
                                        aria-describedby="tranx_id">
                                    <small id="tranx_id" class="form-text text-muted">Please share the transction ID to
                                        Validate your Transction.</small>
                                </div>
                                <!-- End of Form -->
                            </div>
                            <div class="col-lg-6 col-md-6 mb-4">
                                <label for="receipt_image" class="form-label">Kesariya Gold Purchase Receipt</label>
                                <input class="form-control" type="file" id="receipt_image" name="receipt_image"
                                    accept="image/png, image/jpeg, image/jpg"
                                    onchange="previewImage(event, 'receipt_preview')">

                                <div class="mt-2 text-center bg-gray-100 border rounded p-2 d-none position-relative"
                                    id="receipt_preview_container">
                                    <button type="button"
                                        class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-2 shadow"
                                        title="Remove image"
                                        onclick="removeImagePreview('receipt_image', 'receipt_preview')">
                                        <i class="bi bi-x">x</i>
                                    </button>
                                    <img id="receipt_preview" src="" alt="Receipt Preview"
                                        class="img-fluid rounded shadow-sm" style="max-height: 200px; object-fit: contain;">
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
                        <div class="">
                            <button type="submit" class="btn btn-gray-800">Create New Investment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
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