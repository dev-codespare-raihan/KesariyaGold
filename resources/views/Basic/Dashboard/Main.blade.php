@extends('layouts.Dashboard')

@section('title')
    Kesariya - Dashboard
@endsection

@section('content')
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
                    Commissions, daily Cashback, or Salary payouts from your downline. <a href="{{ route('CreateInvestment') }}"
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
                    generates no Cashback. It will expire on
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
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card card-luminous-v2 shadow-lg">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-label-gold mb-1">Cashback Wallet (Lifetime)</p>

                            <h2 class="fw-bold amount-display mb-3">
                                ₹{{ number_format($roiWallet->locked_balance, 2) }}
                            </h2>
                        </div>

                        <div class="icon-shape icon-shape-sm bg-navy border border-gold rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px; border-color: rgba(212, 175, 55, 0.4) !important;">
                            <i class="fas fa-chart-line text-gold"></i>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top border-dark d-flex align-items-center justify-content-between">
                        <span class="small text-muted"
                            style="color: rgba(255,255,255,0.5) !important;">Auto-Withdrawal</span>
                        <span class="status-badge-gold">N/A</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card card-luminous-v2 shadow-lg">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-label-gold mb-1">Commissions Wallet (Lifetime)</p>

                            <h2 class="fw-bold amount-display mb-3">
                                ₹{{ number_format($commissionWallet->locked_balance, 2) }}
                            </h2>
                        </div>

                        <div class="icon-shape icon-shape-sm bg-navy border border-gold rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px; border-color: rgba(212, 175, 55, 0.4) !important;">
                            <i class="fas fa-chart-line text-gold"></i>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top border-dark d-flex align-items-center justify-content-between">
                        <span class="small text-muted"
                            style="color: rgba(255,255,255,0.5) !important;">Auto-Withdrawal</span>
                        <span class="status-badge-gold">N/A</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card card-luminous-v2 shadow-lg">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-label-gold mb-1">Total Active Investments</p>

                            <h2 class="fw-bold amount-display mb-3">
                                ₹{{ number_format($totalInvestments, 2) }}
                            </h2>
                        </div>

                        <div class="icon-shape icon-shape-sm bg-navy border border-gold rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px; border-color: rgba(212, 175, 55, 0.4) !important;">
                            <i class="fas fa-chart-line text-gold"></i>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top border-dark d-flex align-items-center justify-content-between">
                        <span class="small text-muted"
                            style="color: rgba(255,255,255,0.5) !important;">Auto-Withdrawal</span>
                        <span class="status-badge-gold">N/A</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card card-luminous-v2 shadow-lg">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-label-gold mb-1">Cashback Wallet</p>

                            <h2 class="fw-bold amount-display mb-3">
                                ₹{{ number_format($roiWallet->balance, 2) }}
                            </h2>
                        </div>

                        <div class="icon-shape icon-shape-sm bg-navy border border-gold rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px; border-color: rgba(212, 175, 55, 0.4) !important;">
                            <i class="fas fa-chart-line text-gold"></i>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top border-dark d-flex align-items-center justify-content-between">
                        <span class="small text-muted"
                            style="color: rgba(255,255,255,0.5) !important;">Auto-Withdrawal</span>
                        <span class="status-badge-gold">N/A</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card card-luminous-v2 shadow-lg">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-label-gold mb-1">Commissions Wallet</p>

                            <h2 class="fw-bold amount-display mb-3">
                                ₹{{ number_format($commissionWallet->balance, 2) }}
                            </h2>
                        </div>

                        <div class="icon-shape icon-shape-sm bg-navy border border-gold rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px; border-color: rgba(212, 175, 55, 0.4) !important;">
                            <i class="fas fa-chart-line text-gold"></i>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top border-dark d-flex align-items-center justify-content-between">
                        <span class="small text-muted"
                            style="color: rgba(255,255,255,0.5) !important;">Auto-Withdrawal</span>
                        <span class="status-badge-gold">N/A</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card card-luminous-v2 shadow-lg">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-label-gold mb-1">Salary Achhived (Lifetime)</p>

                            <h2 class="fw-bold amount-display mb-3">
                                ₹{{ number_format($salaryWallet->total_earned, 2) }}
                            </h2>
                        </div>

                        <div class="icon-shape icon-shape-sm bg-navy border border-gold rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px; border-color: rgba(212, 175, 55, 0.4) !important;">
                            <i class="fas fa-chart-line text-gold"></i>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top border-dark d-flex align-items-center justify-content-between">
                        <span class="small text-muted"
                            style="color: rgba(255,255,255,0.5) !important;">Auto-Withdrawal</span>
                        <span class="status-badge-gold">N/A</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-12 col-xl-8 mb-4">
            <div class="card border-0 shadow components-section h-100">

                <div class="card-header border-bottom py-3">
                    <h2 class="fs-5 fw-bold mb-0 text-dark">Network Growth & Achievements</h2>
                </div>

                <div class="card-body p-4">

                    <div class="row mb-4 align-items-center">

                        <div class="col-12 col-md-4 py-3 border-bottom border-md-bottom-0 border-md-end border-gray-200">
                            <div class="h6 text-muted fw-bold mb-1">Direct Referrals</div>
                            <div class="h3 fw-extrabold text-dark mb-0 text-center">{{ $totalDirects }}</div>
                        </div>

                        <div class="col-12 col-md-4 py-3 border-bottom border-md-bottom-0 border-md-end border-gray-200">
                            <div class="h6 text-muted fw-bold mb-1">Total Team BV</div>
                            <div class="h3 fw-extrabold text-success mb-0 text-center">
                                ₹{{ number_format($totalTeamBusiness, 0) }}</div>
                        </div>

                        <div class="col-12 col-md-4 py-3 border-bottom border-md-bottom-0 border-md-end border-gray-200">
                            <div class="h6 text-muted fw-bold mb-1">Total Withdrawn</div>
                            <div class="h3 fw-extrabold text-success mb-0 text-center">
                                ₹{{ number_format($lifetimeWithdrawn, 2) }}</div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded border border-gray-200 shadow-sm">
                        <h3 class="h6 fw-bold text-dark mb-3">Current Leadership Rank</h3>

                        @if($user->activeSalary)
                            <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                                <div class="icon-shape icon-shape-success rounded-circle shadow-sm">
                                    <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="h5 mb-1 fw-bolder text-dark">{{ $user->activeSalary->salaryRank->name }}</h4>
                                    <span class="small fw-bold text-success d-block mb-1">
                                        <i class="fas fa-unlock-alt me-1"></i>
                                        ₹{{ number_format($user->activeSalary->salaryRank->monthly_income, 0) }} / Month
                                        Unlocked!
                                    </span>
                                    <span class="small fw-medium text-info d-block">
                                        <i class="fas fa-calendar-day me-1"></i> Upcoming Salary:
                                        {{ \Carbon\Carbon::parse($user->activeSalary->next_payout_date)->format('d M, Y') }}
                                    </span>
                                </div>
                            </div>
                        @else
                            <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 opacity-75">
                                <div class="icon-shape icon-shape-gray-400 rounded-circle shadow-sm">
                                    <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="h6 mb-1 fw-bold text-muted">No Rank Achieved Yet</h4>
                                    <span class="small fw-medium text-muted d-block">Build your 60:40 leg volume to unlock the
                                        Field Associate salary.</span>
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

    @if(isset($activeNotices) && $activeNotices->isNotEmpty())
    <div class="modal fade" id="autoNoticeModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg">
                
                <div class="modal-header bg-navy text-white border-0">
                    <h5 class="modal-title text-gold fw-bold">
                        <i class="fas fa-bell me-2"></i> Important Announcements
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4 bg-light">
                    @foreach($activeNotices as $notice)
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                <h4 class="h5 fw-bold text-dark mb-1">{{ $notice->title }}</h4>
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt me-1"></i> {{ $notice->created_at->format('d M, Y') }}
                                </small>
                            </div>
                            <div class="card-body" style="font-size: 1.05rem; line-height: 1.6;">
                                {!! $notice->content !!}
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="modal-footer border-top-0 bg-white d-flex justify-content-center">
                    <button type="button" class="btn btn-warning px-5 fw-bold" data-bs-dismiss="modal">
                        I Understand, Close Window
                    </button>
                </div>
                
            </div>
        </div>
    </div>
    @endif

    @if(isset($activeNotices) && $activeNotices->isNotEmpty())
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Check if the notice has already been seen in this session
                if (!sessionStorage.getItem('notices_seen')) {
                    
                    // Initialize and show the Bootstrap modal
                    var noticeModal = new bootstrap.Modal(document.getElementById('autoNoticeModal'));
                    noticeModal.show();

                    // Listen for when the user manually closes the modal
                    document.getElementById('autoNoticeModal').addEventListener('hidden.bs.modal', function () {
                        // Save a flag in session storage so it doesn't pop up again on page refresh
                        sessionStorage.setItem('notices_seen', 'true');
                    });
                }
            });
        </script>
    @endif
@endsection