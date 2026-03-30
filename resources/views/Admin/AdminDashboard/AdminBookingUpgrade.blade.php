@extends('layouts.AdminDashboard')

@section('title')
    Kesariys Admin - Upgrade Booking
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="#">Network Bookings</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Upgrade Booking</li>
                </ol>
            </nav>
            <h2 class="h4">Manual Booking Upgrade</h2>
            <p class="mb-0">Convert a user's active network position into a full Gold Investment package.</p>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger shadow-sm border-0 d-flex align-items-center mb-4" role="alert">
            <div class="text-white">{{ session('error') }}</div>
        </div>
    @endif

    <div class="row">
        <div class="col-12 col-xl-8">
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">Investment Package Details</h2>
                
                <form method="POST" action="{{ route('Admin.AdminBookingUpgradeProcess') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="user_id" class="form-label fw-bold">Select User <span class="text-danger">*</span></label>
                        <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                            <option value="">Search by Name, Email, or Referral Code...</option>
                            @foreach($eligibleUsers as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} - [ {{ $user->referral_code }}]
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text text-muted">Only users without an active booking or investment are shown here.</div>
                        @error('user_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="amount" class="form-label fw-bold">Upgrade Amount (₹) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-gray-200">₹</span>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" placeholder="e.g. 50000" min="1000" required>
                            </div>
                            <div class="form-text text-muted">Enter the full investment package value.</div>
                            @error('amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="tranx_id" class="form-label fw-bold">Transaction / UTR ID</label>
                            <input type="text" class="form-control @error('tranx_id') is-invalid @enderror" id="tranx_id" name="tranx_id" value="{{ old('tranx_id') }}" placeholder="e.g. CASH-UPGRADE">
                            <div class="form-text text-muted">Leave blank to auto-generate an ID.</div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-success d-inline-flex align-items-center me-2" onclick="return confirm('Confirm manual upgrade? This will activate their ROI and generate network commissions immediately.')">
                            <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11l3-3m0 0l3 3m-3-3v8m0-13a9 9 0 110 18 9 9 0 010-18z"></path></svg>
                            Process Upgrade & Activate
                        </button>
                        <a href="#" class="btn btn-outline-gray-600">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-12 col-xl-4">
            <div class="card card-body border-0 shadow mb-4 bg-gray-50">
                <h2 class="h5 mb-3 text-gray-800">What happens on Upgrade?</h2>
                <ul class="list-group list-group-flush mb-0">
                    <li class="list-group-item bg-transparent px-0 border-bottom py-2 text-sm">
                        <span class="fw-bold text-danger">Timer Stopped:</span> The user's 90-day expiry guillotine is immediately cancelled.
                    </li>
                    <li class="list-group-item bg-transparent px-0 border-bottom py-2 text-sm">
                        <span class="fw-bold text-success">ROI Started:</span> The new investment is marked active, and their 30-month contract begins today.
                    </li>
                    <li class="list-group-item bg-transparent px-0 py-2 text-sm">
                        <span class="fw-bold text-primary">Network Triggered:</span> Referral commissions and 60:40 leg volumes are instantly calculated for their uplines.
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize Select2 on the user dropdown
            $('#user_id').select2({
                theme: 'bootstrap-5', // Makes it match Volt UI styling
                placeholder: 'Search by Name, Email, or Referral Code...',
                width: '100%',
                allowClear: true
            });
        });
    </script>
@endsection