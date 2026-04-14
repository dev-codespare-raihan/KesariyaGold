@extends('layouts.AdminDashboard')

@section('title')
    Kesariys Admin - Investments
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">Investment Contracts</h2>
            <p class="mb-0">Manage all active and completed 30-month Gold ROI contracts.</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card border-0 shadow h-100">
                <div class="card-body d-flex align-items-center">

                    <div class="icon-shape icon-shape-primary rounded me-3">
                        <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                            <path fill-rule="evenodd"
                                d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>

                    <div>
                        <h2 class="h6 text-gray-400 mb-1">Total Investment Contracts</h2>
                        <h3 class="fw-extrabold mb-0">{{ number_format($stats['active_contracts']) }}</h3>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card border-0 shadow h-100">
                <div class="card-body d-flex align-items-center">

                    <div class="icon-shape icon-shape-primary rounded me-3">
                        <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                            <path fill-rule="evenodd"
                                d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>

                    <div>
                        <h2 class="h6 text-gray-400 mb-1">Total Active Portfolio</h2>
                        <h3 class="fw-extrabold mb-0">₹{{ number_format($stats['total_active_amount']) }}</h3>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card border-0 shadow h-100">
                <div class="card-body d-flex align-items-center">

                    <div class="icon-shape icon-shape-primary rounded me-3">
                        <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                            <path fill-rule="evenodd"
                                d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>

                    <div>
                        <h2 class="h6 text-gray-400 mb-1">Total ROI Generated</h2>
                        <h3 class="fw-extrabold mb-0">₹{{ number_format($stats['total_roi_generated']) }}</h3>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="table-settings mb-4 pb-3 border-bottom">
        <div class="row align-items-center justify-content-between">
            <div class="col col-md-8 col-lg-6 col-xl-5">
                <form method="GET" action="" class="d-flex">
                    <div class="input-group me-2 me-lg-3 fmxw-400">
                        <span class="input-group-text">
                            <svg class="icon icon-xs" x-description="Heroicon name: solid/search"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Search User, ID or Trx...">
                    </div>
                    <select class="form-select fmxw-200" name="status" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="stop" {{ request('status') == 'stop' ? 'selected' : '' }}>Stop</option>
                    </select>
                    @if(request()->has('search') || request()->has('status'))
                        <a href="{{ route('Admin.AdminAllInvestments') }}" class="btn btn-outline-danger ms-2">Clear</a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <div class="card card-body border-0 shadow table-wrapper table-responsive mb-3">
        <table class="table table-hover">
            <thead class="thead-light">
                <tr>
                    <th class="border-0 rounded-start">User Info</th>
                    <th class="border-0">Investment ID</th>
                    <th class="border-0">Amount</th>
                    <th class="border-0">ROI Earned</th>
                    <th class="border-0">Start Date</th>
                    <th class="border-0">End Date</th>
                    <th class="border-0">Status</th>
                    <th class="border-0 rounded-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($investments as $inv)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="d-block">
                                    <span class="fw-bold d-block">{{ $inv->user->name ?? 'Deleted User' }}</span>
                                    <span class="small text-muted">{{ $inv->user->referral_code ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </td>
                        <td><span class="fw-normal">{{ $inv->invest_id }}</span></td>
                        <td><span class="fw-bold text-success">₹{{ number_format($inv->amount) }}</span></td>
                        <td><span class="fw-normal">₹{{ number_format($inv->earnings->sum('amount')) }}</span></td>
                        <td><span class="fw-normal">{{ $inv->start_date ? $inv->start_date : 'N/A' }}</span></td>
                        <td><span class="fw-normal">{{ $inv->end_date ? $inv->end_date : 'N/A' }}</span></td>
                        <td>
                            @if($inv->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif($inv->status === 'completed')
                                <span class="badge bg-info">Completed</span>
                            @elseif($inv->status === 'stop')
                                <span class="badge bg-danger">Stoped</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('Admin.AdminSpecificInvestment', $inv) }}"
                                class="btn btn-sm btn-info d-inline-flex align-items-center">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No investments found matching your criteria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $investments->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection