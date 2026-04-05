@extends('layouts.AdminDashboard')

@section('title')
    Kesariys Admin - Lagacy investment Creation
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">Import Legacy Investment</h2>
            <p class="text-muted">Manually backdate an investment. The system will automatically calculate the 30-month lifecycle.</p>
        </div>
    </div>

    <div class="card border-0 shadow components-section">
        <div class="card-body">
            <form action="{{ route('Admin.AdminLagacyInvestmentStore') }}" method="POST">
                @csrf
                <div class="row mb-4">
                    
                    <div class="col-lg-4 col-md-6 mb-3">
                        <label for="user_id" class="form-label fw-bold">Select User</label>
                        <select name="referral_code" id="user_id" class="form-select" required>
                            <option value=""></option> @foreach($users as $user)
                                <option value="{{ $user->referral_code }}">
                                    {{ $user->name }} ({{ $user->referral_code }})
                                </option>
                            @endforeach
                        </select>
                        @error('referral_code') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-lg-4 col-md-6 mb-3">
                        <label for="amount" class="form-label fw-bold">Investment Amount (₹)</label>
                        <div class="input-group">
                            <span class="input-group-text text-success fw-bold">₹</span>
                            <input type="number" step="0.01" name="amount" id="amount" class="form-control" placeholder="10000" required>
                        </div>
                        @error('amount') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-lg-4 col-md-6 mb-3">
                        <label for="investment_date" class="form-label fw-bold">Original Start Date</label>
                        <input type="date" name="investment_date" id="investment_date" class="form-control" max="{{ now()->toDateString() }}" required>
                        <small class="text-muted mt-1 d-block" id="datePreview">End Date: <span class="fw-bold text-primary">Awaiting date...</span></small>
                        @error('investment_date') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary d-inline-flex align-items-center">
                        <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Import Investment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize Select2 on the user dropdown
            $('#user_id').select2({
                theme: 'bootstrap-5', // Matches Volt UI styling perfectly
                placeholder: 'Search by Name, Email, or KSG ID...',
                width: '100%',
                allowClear: true
            });

            // Auto-calculate the 30 months on the screen for the Admin
            const dateInput = document.getElementById('investment_date');
            const previewSpan = document.querySelector('#datePreview span');

            dateInput.addEventListener('change', function() {
                if(this.value) {
                    let startDate = new Date(this.value);
                    
                    // Add exactly 30 months
                    startDate.setMonth(startDate.getMonth() + 30);
                    
                    const options = { year: 'numeric', month: 'short', day: 'numeric' };
                    previewSpan.textContent = startDate.toLocaleDateString('en-IN', options);
                    
                    if(startDate < new Date()) {
                        previewSpan.classList.remove('text-primary');
                        previewSpan.classList.add('text-danger');
                        previewSpan.textContent += ' (Already Matured)';
                    } else {
                        previewSpan.classList.remove('text-danger');
                        previewSpan.classList.add('text-primary');
                    }
                } else {
                    previewSpan.textContent = 'Awaiting date...';
                }
            });
        });
    </script>
@endsection