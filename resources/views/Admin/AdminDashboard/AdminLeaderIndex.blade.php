@extends('layouts.AdminDashboard')
@section('title', 'Leader Reports')

@section('content')
<div class="py-4">
    <h1 class="h4">Advanced Leader Analytics</h1>
    <p class="text-muted">Generate comprehensive A-Z reports for specific network leaders.</p>
</div>

<div class="row">
    <div class="col-12 col-md-8 col-xl-6">
        <div class="card border-0 shadow">
            <div class="card-body p-4">
                <form action="{{ route('Admin.AdminLeaderShow', 'PLACEHOLDER') }}" method="GET" id="leaderForm">
                    
                    <div class="mb-4">
                        <label class="fw-bold">Select Top Leader</label>
                        <select id="leaderSelect" class="form-select select2" required>
                            <option value="">-- Choose a Leader --</option>
                            @foreach($topLeaders as $leader)
                                <option value="{{ $leader->id }}">{{ $leader->name }} ({{ $leader->referral_code }}) - {{ $leader->total_directs }} Directs</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <label class="fw-bold">Start Date (Optional)</label>
                            <input type="date" name="start_date" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="fw-bold">End Date (Optional)</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>

                    <button type="button" onclick="submitForm()" class="btn btn-primary w-100">Generate A-Z Report</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function submitForm() {
        let leaderId = document.getElementById('leaderSelect').value;
        if(!leaderId) { alert('Please select a leader first.'); return; }
        
        let form = document.getElementById('leaderForm');
        form.action = form.action.replace('PLACEHOLDER', leaderId);
        form.submit();
    }
</script>
@endsection