@extends('layouts.AdminDashboard')

@section('title')
    Network Tree: {{ $user->name }}
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div>
        <h2 class="h4 fw-bolder text-dark mb-0">Network Tree</h2>
        <p class="text-muted small">Viewing the downline organization for <strong>{{ $user->name }}</strong>.</p>
    </div>
    <div>
        <a href="{{ route('Admin.AdminSingleUserOverview', $user->id) }}" class="btn btn-outline-dark fw-bold shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Back to Profile
        </a>
    </div>
</div>

<div class="row justify-content-center mb-4">
    <div class="col-12 col-md-6 text-center">
        <div class="card border-primary shadow-sm">
            <div class="card-body py-3">
                <div class="d-flex align-items-center justify-content-center">
                    <div class="avatar d-flex align-items-center justify-content-center fw-bold rounded-circle bg-primary text-white me-3" style="width: 50px; height: 50px; font-size: 1.2rem;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="text-start">
                        <h5 class="mb-0 fw-bolder">{{ $user->name }}</h5>
                        <div class="small text-muted">ID: #{{ $user->referral_code }} • Total Network: {{ $totalNetworkSize }} Members</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center text-primary mt-2">
            <i class="fas fa-arrow-down fa-2x"></i>
        </div>
    </div>
</div>

<div class="card border-0 shadow components-section mb-4">
    <div class="card-header border-bottom bg-white">
        <h5 class="mb-0 fw-bold">Direct Referrals (Level 1)</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-items-center mb-0">
            <thead class="thead-light">
                <tr>
                    <th class="ps-4">Member Info</th>
                    <th>Status</th>
                    <th>Self Investment</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($directs as $direct)
                    <tr>
                        <td class="ps-4">
                            <span class="d-block fw-bold text-dark">{{ $direct->name }}</span>
                            <span class="small text-muted">#{{ $direct->referral_code }}</span>
                        </td>
                        <td>
                            @if($direct->is_blocked)
                                <span class="badge bg-danger">Blocked</span>
                            @elseif($direct->has_active_investment)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-gray-400">Inactive</span>
                            @endif
                        </td>
                        <td class="fw-bolder text-dark">
                            ₹{{ number_format($direct->total_invested ?? 0, 2) }}
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('Admin.AdminShowNetworkTree', $direct->id) }}" class="btn btn-sm btn-info text-dark shadow-sm">
                                Drill Down <i class="fas fa-chevron-right ms-1"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            This user has not recruited any direct members yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection