@extends('layouts.Dashboard')

@section('title')
    Kesariya - My Downline Network
@endsection

@section('content')
    <div class="d-flex justify-content-between w-100 flex-wrap mb-4">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4">My Downline Network</h1>
            <p class="mb-0">Track your team members, their network levels, and their total active business volume (BV).</p>
        </div>
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            <form action="{{ route('DownlineMember') }}" method="GET">
                <div class="row align-items-end">
                    <div class="col-lg-4 col-md-6 mb-3">
                        <label for="search">Search Member</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <svg class="icon icon-xs" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </span>
                            <input type="text" class="form-control" id="search" name="search"
                                value="{{ request('search') }}" placeholder="Name, Email, or ID">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <label for="level">Network Level</label>
                        <select class="form-select" id="level" name="level">
                            <option value="">All Levels (1-24)</option>
                            @for($i = 1; $i <= 24; $i++)
                                <option value="{{ $i }}" {{ request('level') == $i ? 'selected' : '' }}>
                                    Level {{ $i }} {{ $i == 1 ? '(Direct)' : '' }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <label for="status">Account Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active (Genuine
                                Investment)</option>
                            <option value="booking" {{ request('status') === 'booking' ? 'selected' : '' }}>Booking Phase Only
                            </option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive (0
                                Investment)</option>
                            <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Blocked /
                                Suspended</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-12 mb-3 d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-gray-800 w-100">Filter</button>
                        <a href="{{ route('DownlineMember') }}" class="btn btn-outline-gray-300 w-100">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow components-section mb-3">
        <div class="table-responsive">
            <table class="table align-items-center table-flush">
                <thead class="thead-light">
                    <tr>
                        <th class="border-bottom" scope="col">Member Details</th>
                        <th class="border-bottom text-center" scope="col">Level</th>
                        <th class="border-bottom" scope="col">Business Volume (BV)</th>
                        <th class="border-bottom" scope="col">Status</th>
                        <th class="border-bottom" scope="col">Joined Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($downlines as $member)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar d-flex align-items-center justify-content-center fw-bold rounded bg-secondary text-white me-3"
                                        style="width: 40px; height: 40px;">
                                        {{ strtoupper(substr($member->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="d-block h6 mb-0">{{ $member->name }}</span>
                                        <span class="d-block small text-muted">{{ $member->email }} • ID:
                                            #{{ $member->referral_code }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                @if($member->level == 1)
                                    <span class="badge bg-success">Direct (Lvl 1)</span>
                                @else
                                    <span class="badge bg-primary text-dark">Level {{ $member->level }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="mb-1">
                                    <span class="small text-muted fw-bold me-1">Team:</span>
                                    <span
                                        class="text-success fw-bolder">₹{{ number_format($member->team_business ?? 0, 2) }}</span>
                                </div>

                                <div>
                                    <span class="small text-muted fw-bold me-1">Self:</span>
                                    <span class="text-dark fw-bold"
                                        style="font-size: 0.85rem;">₹{{ number_format($member->personal_business ?? 0, 2) }}</span>
                                </div>
                            </td>
                            <td>
                                @if($member->is_blocked)
                                    <span class="text-danger fw-bold d-flex align-items-center">
                                        <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                            </path>
                                        </svg>
                                        Blocked
                                    </span>
                                @elseif($member->has_genuine_investment)
                                    <span class="text-success fw-bold d-flex align-items-center">
                                        <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Active
                                    </span>
                                @elseif($member->has_booking)
                                    <span class="text-warning text-dark fw-bold d-flex align-items-center">
                                        <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Booking
                                    </span>
                                @else
                                    <span class="text-danger fw-bold d-flex align-items-center">
                                        <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4">
                                            </path>
                                        </svg>
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="small">{{ $member->created_at->format('d M Y, h:i A') }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <svg class="icon icon-xl mb-3 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                        </path>
                                    </svg>
                                    <h4 class="h5">No downline members found</h4>
                                    <p>Adjust your filters or share your referral link to build your network!</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($downlines->hasPages())
            <div class="card-footer px-3 border-0 d-flex flex-column flex-lg-row align-items-center justify-content-between">
                {{ $downlines->links('pagination::bootstrap-5') }}
                <div class="fw-normal small mt-4 mt-lg-0">
                    Showing <b>{{ $downlines->firstItem() }}</b> to <b>{{ $downlines->lastItem() }}</b> out of
                    <b>{{ $downlines->total() }}</b> entries
                </div>
            </div>
        @endif
    </div>
@endsection