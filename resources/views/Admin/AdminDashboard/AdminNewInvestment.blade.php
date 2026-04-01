@extends('layouts.AdminDashboard')

@section('title')
    Kesariya Admin - Create New Investment
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item"><a href="{{ route('Admin.AdminAllInvestments') }}">Investments</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create New</li>
                </ol>
            </nav>
            <h2 class="h4">Manually Create Investment</h2>
            <p class="mb-0">Assign a new 30-month Gold ROI contract directly to a user's account.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-xl-8">
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">Investment Details</h2>

                <form action="{{ route('Admin.AdminNewInvestmentStore') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="user_id" class="form-label fw-bold">Select Investor <span
                                class="text-danger">*</span></label>
                        <select name="user_id" id="user_id" class="form-select select2-user" required>
                            <option value=""></option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }} (ID: {{ $user->referral_code ?? 'N/A' }}) - {{ $user->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="amount" class="form-label fw-bold">Principal Amount (₹) <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="amount" id="amount" class="form-control" placeholder="1000"
                                    min="1000" required>
                            </div>
                            @error('amount') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="transaction_id" class="form-label fw-bold">Transaction ID <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="transaction_id" id="transaction_id" class="form-control"
                                placeholder="e.g. UPI123456789" required>
                            <small class="text-muted">Must be unique to prevent duplicates.</small>
                            @error('transaction_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-bold">Initial Status <span
                                class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="active">Active (Starts 30-month ROI timer immediately)</option>
                            <option value="pending">Pending (Requires manual approval later)</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="{{ route('Admin.AdminAllInvestments') }}" class="btn btn-gray-200 text-gray-800">Cancel</a>
                        <button type="submit" class="btn btn-dark">Create Investment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>

        document.addEventListener("DOMContentLoaded", function () {
            if (jQuery().select2) {
                $('.select2-user').select2({
                    placeholder: "Search by Name, Email, or Kesariya ID...",
                    allowClear: true,
                    width: '100%',
                    theme: 'bootstrap-5' // Assumes you have the Select2 Bootstrap 5 theme loaded
                });
            } else {
                console.warn("Select2 is not loaded. The dropdown will function as a standard select box.");
            }
        });
    </script>
@endsection