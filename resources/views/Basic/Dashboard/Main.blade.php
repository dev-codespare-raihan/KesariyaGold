@extends('layouts.Dashboard')

@section('title')
    Kesariya - Dashboard
@endsection

@section('content')
    <div class="d-flex justify-content-between w-100 flex-wrap mb-3">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4">Welcome back, {{ $user->name }}!</h1>
            <p class="mb-0">Here is your network overview and financial summary.</p>
        </div>
    </div>

    @if(!$hasActivePackage)
        <div class="alert alert-danger shadow-sm border-0 d-flex align-items-center mb-4" role="alert">
            <svg class="icon icon-xl me-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                    clip-rule="evenodd"></path>
            </svg>
            <div>
                <h4 class="alert-heading h5 fw-bolder mb-1">Account Inactive - Earnings Disabled</h4>
                <p class="mb-0 fw-bold">You currently have no active investment or booking. You will NOT receive any Referral
                    Commissions, daily ROI, or Salary payouts from your downline. <a href="{{ route('CreateInvestment') }}"
                        class="text-underline text-danger fw-bolder">Activate a package now</a> to unlock your earnings.</p>
            </div>
        </div>
    @elseif($activeBooking && !$hasActiveInvestment)
        <div class="alert alert-warning shadow-sm border-0 d-flex align-items-center mb-4" role="alert">
            <svg class="icon icon-xl me-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                    clip-rule="evenodd"></path>
            </svg>
            <div class="w-100">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="alert-heading h5 fw-bolder mb-1 text-dark">Network Booking Expiring Soon!</h4>
                    <span class="badge bg-danger text-white fs-6 border">{{ $bookingDaysRemaining }} Days Left</span>
                </div>
                <p class="mb-0 text-dark">You are currently holding a ₹1,000 Network Position. This secures your referrals, but
                    generates no ROI. It will expire on
                    <b>{{ \Carbon\Carbon::parse($activeBooking->expires_at)->format('d M Y') }}</b>. If you do not upgrade to a
                    full investment by then, your account will be blocked and your downline will be lost.
                </p>
                <a href="{{ route('BookingManage') }}" class="btn btn-sm btn-dark mt-2">Upgrade to Full Package Now</a>
            </div>
        </div>
    @endif

    @if($missingAccount)
        <div class="alert alert-info shadow-sm border-0 d-flex align-items-center mb-4" role="alert">
            <svg class="icon icon-xl me-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                <path fill-rule="evenodd"
                    d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"
                    clip-rule="evenodd"></path>
            </svg>
            <div>
                <h4 class="alert-heading h5 fw-bolder mb-1">Missing Payout Destination</h4>
                <p class="mb-0">You have not added your Bank Account or USDT Wallet details. Automated withdrawals cannot be
                    processed until you provide a payout destination. <a href="{{ route('SettingsManage') }}"
                        class="fw-bolder">Update your settings here.</a></p>
            </div>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-12 col-sm-6 col-xl-4 mb-4 mb-xl-0">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="icon-shape icon-shape-success rounded">
                                <svg class="icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M1 4.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 2H3.25A2.25 2.25 0 0 0 1 4.25ZM1 7.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 5H3.25A2.25 2.25 0 0 0 1 7.25ZM7 8a1 1 0 0 1 1 1 2 2 0 1 0 4 0 1 1 0 0 1 1-1h3.75A2.25 2.25 0 0 1 19 10.25v5.5A2.25 2.25 0 0 1 16.75 18H3.25A2.25 2.25 0 0 1 1 15.75v-5.5A2.25 2.25 0 0 1 3.25 8H7Z">
                                    </path>

                                </svg>
                            </div>
                        </div>
                        <div>
                            <h2 class="h6 text-gray-400 mb-0">ROI Wallet (Lifetime)</h2>
                            <h3 class="fw-extrabold mb-1">₹{{ number_format($roiWallet->locked_balance, 2) }}</h3>
                            <div class="small text-muted">Auto-Withdrawal:
                                {{ $roiWallet->next_payment_date ? \Carbon\Carbon::parse($roiWallet->next_payment_date)->format('d M') : 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4 mb-4 mb-xl-0">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="icon-shape icon-shape-success rounded">
                                <svg class="icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M1 4.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 2H3.25A2.25 2.25 0 0 0 1 4.25ZM1 7.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 5H3.25A2.25 2.25 0 0 0 1 7.25ZM7 8a1 1 0 0 1 1 1 2 2 0 1 0 4 0 1 1 0 0 1 1-1h3.75A2.25 2.25 0 0 1 19 10.25v5.5A2.25 2.25 0 0 1 16.75 18H3.25A2.25 2.25 0 0 1 1 15.75v-5.5A2.25 2.25 0 0 1 3.25 8H7Z">
                                    </path>

                                </svg>
                            </div>
                        </div>
                        <div>
                            <h2 class="h6 text-gray-400 mb-0">Commissions Wallet (Lifetime)</h2>
                            <h3 class="fw-extrabold mb-1">₹{{ number_format($commissionWallet->locked_balance, 2) }}</h3>
                            <div class="small text-muted">Auto-Withdrawal:
                                {{ $commissionWallet->next_payment_date ? \Carbon\Carbon::parse($commissionWallet->next_payment_date)->format('d M') : 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="icon-shape icon-shape-success rounded">
                                <svg class="icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M1 4.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 2H3.25A2.25 2.25 0 0 0 1 4.25ZM1 7.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 5H3.25A2.25 2.25 0 0 0 1 7.25ZM7 8a1 1 0 0 1 1 1 2 2 0 1 0 4 0 1 1 0 0 1 1-1h3.75A2.25 2.25 0 0 1 19 10.25v5.5A2.25 2.25 0 0 1 16.75 18H3.25A2.25 2.25 0 0 1 1 15.75v-5.5A2.25 2.25 0 0 1 3.25 8H7Z">
                                    </path>

                                </svg>
                            </div>
                        </div>
                        <div>
                            <h2 class="h6 text-gray-400 mb-0">Total Active Investments</h2>
                            <h3 class="fw-extrabold mb-1">₹{{ number_format($totalInvestments, 2) }}</h3>
                            <div class="small text-muted">Auto-Withdrawal:
                                {{ $salaryWallet->next_payment_date ? \Carbon\Carbon::parse($salaryWallet->next_payment_date)->format('d M') : 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-12 col-sm-6 col-xl-4 mb-4 mb-xl-0">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="icon-shape icon-shape-success   rounded">
                                <svg class="icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M1 4.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 2H3.25A2.25 2.25 0 0 0 1 4.25ZM1 7.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 5H3.25A2.25 2.25 0 0 0 1 7.25ZM7 8a1 1 0 0 1 1 1 2 2 0 1 0 4 0 1 1 0 0 1 1-1h3.75A2.25 2.25 0 0 1 19 10.25v5.5A2.25 2.25 0 0 1 16.75 18H3.25A2.25 2.25 0 0 1 1 15.75v-5.5A2.25 2.25 0 0 1 3.25 8H7Z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h2 class="h6 text-gray-400 mb-0">ROI Wallet</h2>
                            <h3 class="fw-extrabold mb-1">₹{{ number_format($roiWallet->balance, 2) }}</h3>
                            <div class="small text-muted">Auto-Withdrawal:
                                {{ $roiWallet->next_payment_date ? \Carbon\Carbon::parse($roiWallet->next_payment_date)->format('d M') : 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4 mb-4 mb-xl-0">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="icon-shape icon-shape-success rounded">
                                <svg class="icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M1 4.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 2H3.25A2.25 2.25 0 0 0 1 4.25ZM1 7.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 5H3.25A2.25 2.25 0 0 0 1 7.25ZM7 8a1 1 0 0 1 1 1 2 2 0 1 0 4 0 1 1 0 0 1 1-1h3.75A2.25 2.25 0 0 1 19 10.25v5.5A2.25 2.25 0 0 1 16.75 18H3.25A2.25 2.25 0 0 1 1 15.75v-5.5A2.25 2.25 0 0 1 3.25 8H7Z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h2 class="h6 text-gray-400 mb-0">Commissions Wallet</h2>
                            <h3 class="fw-extrabold mb-1">₹{{ number_format($commissionWallet->balance, 2) }}</h3>
                            <div class="small text-muted">Auto-Withdrawal:
                                {{ $commissionWallet->next_payment_date ? \Carbon\Carbon::parse($commissionWallet->next_payment_date)->format('d M') : 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="icon-shape icon-shape-success rounded">
                                <svg class="icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M1 4.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 2H3.25A2.25 2.25 0 0 0 1 4.25ZM1 7.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 5H3.25A2.25 2.25 0 0 0 1 7.25ZM7 8a1 1 0 0 1 1 1 2 2 0 1 0 4 0 1 1 0 0 1 1-1h3.75A2.25 2.25 0 0 1 19 10.25v5.5A2.25 2.25 0 0 1 16.75 18H3.25A2.25 2.25 0 0 1 1 15.75v-5.5A2.25 2.25 0 0 1 3.25 8H7Z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h2 class="h6 text-gray-400 mb-0">Estimated Salary</h2>
                            <h3 class="fw-extrabold mb-1">₹{{ number_format($salaryWallet->balance, 2) }}</h3>
                            <div class="small text-muted">Auto-Withdrawal:
                                {{ $salaryWallet->next_payment_date ? \Carbon\Carbon::parse($salaryWallet->next_payment_date)->format('d M') : 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-xl-8 mb-4">
            <div class="card border-0 shadow components-section h-100">
                <div class="card-header border-bottom">
                    <h2 class="fs-5 fw-bold mb-0">Network Growth & Achievements</h2>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-4">
                        <div class="col-4 border-end">
                            <div class="h6 text-muted mb-1">Direct Referrals</div>
                            <div class="h3 fw-bold">{{ $totalDirects }}</div>
                        </div>
                        <div class="col-4 border-end">
                            <div class="h6 text-muted mb-1">Total Team BV</div>
                            <div class="h3 fw-bold text-success">₹{{ number_format($totalTeamBusiness, 0) }}</div>
                        </div>
                        <div class="col-4">
                            <div class="h6 text-muted mb-1">Total Withdrawn</div>
                            {{-- <div class="h3 fw-bold text-primary">₹{{ number_format($lifetimeWithdrawn, 0) }}</div> --}}
                        </div>
                    </div>

                    <div class="bg-gray-50 p-3 rounded border">
                        <h3 class="h6 mb-2">Current Leadership Rank</h3>

                        @if($user->salaries && $user->salaries->status === 'active')
                            <div class="d-flex align-items-center">
                                <div class="icon-shape icon-shape-success rounded-circle me-3">
                                    <svg class="icon icon-xs" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="h5 mb-0 fw-bold">{{ $user->salaries->salaryRank->name }}</h4>
                                    <span
                                        class="small text-success">₹{{ number_format($user->salaries->salaryRank->monthly_income, 0) }}
                                        / Month Unlocked!</span><br>
                                    <span class="small text-info">
                                        Upcoming Salary - {{ auth()->user()->activeSalary ? \Carbon\Carbon::parse(auth()->user()->activeSalary->next_payout_date)->format('d M, Y') : 'Not Qualified Yet' }}
                                    </span>
                                </div>
                            </div>
                        @else
                            <div class="d-flex align-items-center opacity-75">
                                <div class="icon-shape icon-shape-gray-400 rounded-circle me-3">
                                    <svg class="icon icon-xs" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="h6 mb-0 text-muted">No Rank Achieved Yet</h4>
                                    <span class="small text-muted">Build your 60:40 leg volume to unlock the Field Associate
                                        salary.</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4 mb-4">
            <div class="card border-0 shadow h-100">
                <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                    <h2 class="fs-5 fw-bold mb-0">System Updates</h2>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($announcements as $alert)
                            <li class="list-group-item d-flex align-items-center py-3 border-bottom">
                                <div class="icon-shape icon-shape-{{ $alert->type }} rounded-circle me-3 icon-sm">
                                    <svg class="icon icon-xs" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="h6 mb-0">{{ $alert->title }}</h4>
                                    <span class="small text-muted">{{ $alert->date }}</span>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-center py-4 text-muted">
                                No new announcements.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div> 
    </div>
@endsection