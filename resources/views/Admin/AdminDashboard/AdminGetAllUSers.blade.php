@extends('layouts.AdminDashboard')

@section('title')
    Admin - Master User Directory
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4 fw-bolder text-dark mb-0">Master User Directory</h2>
        <p class="text-muted small mb-0">Search, filter, and manage all registered platform associates.</p>
    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body p-4">
        <form action="{{ route('Admin.AdminGetAllUSers') }}" method="GET" class="row g-3 align-items-end">
            
            <div class="col-12 col-md-4">
                <label class="form-label small fw-bold text-muted mb-1">Search User</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Name, Email, or ID" value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">Account Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active Investment</option>
                    <option value="booking" {{ request('status') == 'booking' ? 'selected' : '' }}>Booking Only</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive (0 Inv.)</option>
                    <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Blocked Accounts</option>
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">Sort By</label>
                <select name="sort" class="form-select">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Newest Joined</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest Joined</option>
                    <option value="highest_investment" {{ request('sort') == 'highest_investment' ? 'selected' : '' }}>Highest Investment</option>
                </select>
            </div>

            <div class="col-12 col-md-2">
                <div class="d-flex gap-2 w-100">
                    <button type="submit" class="btn btn-dark fw-bold w-100 shadow-sm"><i class="fas fa-filter me-1"></i> Filter</button>
                    @if(request()->hasAny(['search', 'status', 'sort']) && request('sort') !== 'latest')
                        <a href="{{ route('Admin.AdminGetAllUSers') }}" class="btn btn-outline-gray-600 fw-bold w-100">Clear</a>
                    @endif
                </div>
            </div>
            
        </form>
    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-centered table-hover table-nowrap mb-0 align-middle">
                <thead class="thead-light text-muted small text-uppercase fw-bold">
                    <tr>
                        <th class="border-bottom ps-4">User Details</th>
                        <th class="border-bottom">Status</th>
                        <th class="border-bottom">Self Investment</th>
                        <th class="border-bottom">Joined Date</th>
                        <th class="border-bottom pe-4 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar d-flex align-items-center justify-content-center fw-bold rounded-circle bg-secondary text-white me-3 shadow-sm" style="width: 40px; height: 40px;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="d-block h6 fw-bolder text-dark mb-0">{{ $user->name }}</span>
                                        <span class="d-block small text-muted">{{ $user->email }} • ID: <span class="text-primary fw-bold">#{{ $user->referral_code }}</span></span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if($user->is_blocked)
                                    <span class="badge bg-danger shadow-sm"><i class="fas fa-ban me-1"></i> Blocked</span>
                                @elseif($user->has_active_investment)
                                    <span class="badge bg-success shadow-sm"><i class="fas fa-check-circle me-1"></i> Active</span>
                                @elseif($user->has_booking)
                                    <span class="badge bg-warning text-dark shadow-sm"><i class="fas fa-clock me-1"></i> Booking</span>
                                @else
                                    <span class="badge bg-gray-400 shadow-sm"><i class="fas fa-minus-circle me-1"></i> Inactive</span>
                                @endif
                            </td>

                            <td>
                                @if($user->total_invested > 0)
                                    <span class="fw-bolder text-success">₹{{ number_format($user->total_invested, 2) }}</span>
                                @else
                                    <span class="fw-bold text-muted">₹0.00</span>
                                @endif
                            </td>

                            <td>
                                <span class="fw-bold text-dark d-block">{{ $user->created_at->format('d M Y') }}</span>
                                <span class="small text-muted">{{ $user->created_at->format('h:i A') }}</span>
                            </td>

                            <td class="pe-4 text-end">
                                <a href="{{ route('Admin.AdminSingleUserOverview', $user->id) }}" class="btn btn-sm btn-info text-dark fw-bold shadow-sm">
                                    <i class="fas fa-eye me-1"></i> Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted mb-3"><i class="fas fa-users-slash fa-3x opacity-25"></i></div>
                                <h5 class="fw-bold text-dark">No Users Found</h5>
                                <p class="text-muted mb-0">Adjust your search or filter parameters to find results.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($users->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection