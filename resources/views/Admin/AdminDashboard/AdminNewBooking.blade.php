@extends('layouts.AdminDashboard')

@section('title')
    Kesariya Admin - Create New Booking
@endsection

@section('content')
   <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="#">
                            <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">Network Bookings</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create Custom Booking</li>
                </ol>
            </nav>
            <h2 class="h4">Create Manual Booking</h2>
            <p class="mb-0">Instantly activate a network position for cash payments or direct bank transfers.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-xl-8">
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">Booking Details</h2>
                
                <form method="POST" action="#">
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
                            <label for="amount" class="form-label fw-bold">Booking Amount (₹) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-gray-200">
                                    <svg class="icon icon-xs text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </span>
                                <input type="number" class="form-control" id="amount" name="amount" value="1000" readonly required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="tranx_id" class="form-label fw-bold">Transaction / UTR ID</label>
                            <input type="text" class="form-control @error('tranx_id') is-invalid @enderror" id="tranx_id" name="tranx_id" value="{{ old('tranx_id') }}" placeholder="e.g. CASH-PAYMENT, HAND-TO-HAND">
                            <div class="form-text text-muted">Leave blank to auto-generate a manual ID.</div>
                            @error('tranx_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label fw-bold">Internal Notes (Optional)</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="e.g. Received cash at Basirhat office on March 29th.">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-gray-800 d-inline-flex align-items-center me-2">
                            <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Activate Booking Instantly
                        </button>
                        <a href="#" class="btn btn-outline-gray-600">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-12 col-xl-4">
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-3">How Manual Bookings Work</h2>
                <ul class="list-group list-group-flush mb-0">
                    <li class="list-group-item bg-transparent px-0 border-bottom py-2">
                        <svg class="icon icon-xxs text-success me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Instantly bypasses the "Pending" state.
                    </li>
                    <li class="list-group-item bg-transparent px-0 border-bottom py-2">
                        <svg class="icon icon-xxs text-success me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Starts the 90-day expiry timer immediately.
                    </li>
                    <li class="list-group-item bg-transparent px-0 py-2">
                        <svg class="icon icon-xxs text-success me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Triggers upline referral commissions (if configured).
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