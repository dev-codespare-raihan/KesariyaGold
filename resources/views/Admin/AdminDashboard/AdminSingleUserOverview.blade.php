@extends('layouts.AdminDashboard')

@section('title')
    Overview: {{ $user->name }}
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <h2 class="h4 fw-bolder text-dark mb-0">Single User Overview</h2>
</div>

<div class="row">
    <div class="col-12 col-xl-4 mb-4">
        <div class="card shadow border-0 text-center p-0 h-100">
            <div class="profile-cover rounded-top" style="background-color: #1f2937; height: 100px;"></div>
            <div class="card-body pb-5">
                <div class="avatar-xl mx-auto mb-4" style="margin-top: -4rem;">
                    <div class="d-flex align-items-center justify-content-center bg-secondary text-white rounded-circle border border-4 border-white shadow fs-1 fw-bold" style="width: 100px; height: 100px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>
                <h4 class="h3 fw-bolder">{{ $user->name }}</h4>
                <h5 class="fw-normal text-muted mb-2">{{ $user->email }}</h5>
                <h5 class="fw-bold text-primary mb-3">ID: #{{ $user->referral_code }}</h5>
                
                <span class="badge bg-{{ $statusColor }} text-uppercase px-3 py-2 rounded-pill shadow-sm mb-4">
                    {{ $accountStatus }}
                </span>

                <div class="d-grid gap-2 px-4 mt-3">
                    {{-- {{ route('Admin.Users.ToggleBlock', $user->id) }} --}}
                    <form action="#" method="GET">
                        @csrf
                        <button type="submit" class="btn {{ $user->is_blocked ? 'btn-success' : 'btn-danger' }} w-100 fw-bold shadow-sm" onclick="return confirm('Change access status for this user?');">
                            @if($user->is_blocked)
                                <i class="fas fa-unlock me-2"></i> Unblock Account
                            @else
                                <i class="fas fa-ban me-2"></i> Block Account
                            @endif
                        </button>
                    </form>
                    {{-- {{ route('Admin.Users.NetworkTree', $user->id) }} --}}
                    <a href="#" class="btn btn-dark w-100 fw-bold shadow-sm">
                        <i class="fas fa-sitemap me-2"></i> View Network Tree
                    </a>
                </div>
            </div>
            
            <div class="card-footer bg-gray-50 border-top py-3 text-start px-4">
                <div class="small fw-bold text-muted mb-1">Sponsor Details:</div>
                @if($user->referrer)
                    <div class="d-flex align-items-center">
                        <div class="fw-bold text-dark">{{ $user->referrer->name }}</div>
                        <span class="ms-auto text-primary">#{{ $user->referrer->referral_code }}</span>
                    </div>
                @else
                    <div class="text-danger fw-bold">No Sponsor (Root Node)</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-8">
        
        <div class="row text-center mb-4 align-items-center bg-white shadow-sm rounded border border-gray-100 p-3 mx-0">
            <div class="col-12 col-md-4 py-2 border-bottom border-md-bottom-0 border-md-end border-gray-200">
                <div class="small text-muted fw-bold mb-1">Self Investment</div>
                <div class="h4 fw-extrabold text-dark mb-0 text-break">₹{{ number_format($user->total_invested ?? 0, 2) }}</div>
            </div>
            <div class="col-12 col-md-4 py-2 border-bottom border-md-bottom-0 border-md-end border-gray-200">
                <div class="small text-muted fw-bold mb-1">Total Team BV</div>
                <div class="h4 fw-extrabold text-success mb-0 text-break">₹{{ number_format($totalTeamBV, 2) }}</div>
            </div>
            <div class="col-12 col-md-4 py-2">
                <div class="small text-muted fw-bold mb-1">Total Directs</div>
                <div class="h4 fw-extrabold text-primary mb-0 text-break">{{ $user->total_directs }}</div>
            </div>
        </div>

        <div class="card border-0 shadow mb-4">
            <div class="card-header border-bottom p-0">
                <ul class="nav nav-tabs nav-fill" id="userTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold py-3" data-bs-toggle="tab" data-bs-target="#wallets" type="button" role="tab">Wallets & Bank</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-3" data-bs-toggle="tab" data-bs-target="#investments" type="button" role="tab">Investments</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-3" data-bs-toggle="tab" data-bs-target="#income" type="button" role="tab">Income Breakdown</button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body p-0">
                <div class="tab-content" id="userTabsContent">
                    
                    <div class="tab-pane fade show active p-4" id="wallets" role="tabpanel">
                        <div class="row mb-4 gy-3">
                            <div class="col-12 col-md-4">
                                <div class="bg-gray-50 p-3 rounded border text-center">
                                    <div class="text-muted small fw-bold">ROI Wallet</div>
                                    <div class="fs-5 fw-extrabold text-dark">₹{{ number_format($user->investment_wallet->balance ?? 0, 2) }}</div>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="bg-gray-50 p-3 rounded border text-center">
                                    <div class="text-muted small fw-bold">Comm. Wallet</div>
                                    <div class="fs-5 fw-extrabold text-primary">₹{{ number_format($user->commissionWallet->balance ?? 0, 2) }}</div>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="bg-gray-50 p-3 rounded border text-center">
                                    <div class="text-muted small fw-bold">Salary Wallet</div>
                                    <div class="fs-5 fw-extrabold text-success">₹{{ number_format($user->salaryWallet->balance ?? 0, 2) }}</div>
                                </div>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3 border-top pt-4">Bank & KYC Details</h5>
                        @if($user->account)
                            <div class="table-responsive border rounded">
                                <table class="table table-borderless table-striped mb-0">
                                    <tbody>
                                        <tr><td class="fw-bold w-25">Bank Name</td><td>{{ $user->account->bank_name }}</td></tr>
                                        <tr><td class="fw-bold">A/C Holder</td><td>{{ $user->account->account_holder_name }}</td></tr>
                                        <tr><td class="fw-bold">A/C Number</td><td class="font-monospace fw-bold">{{ $user->account->account_number }}</td></tr>
                                        <tr><td class="fw-bold">IFSC Code</td><td class="font-monospace">{{ $user->account->ifsc_code }}</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-warning mb-0"><i class="fas fa-exclamation-triangle me-2"></i> Bank details not submitted.</div>
                        @endif
                    </div>

                    <div class="tab-pane fade" id="investments" role="tabpanel">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-hover table-nowrap align-middle mb-0">
                                <thead class="thead-light position-sticky top-0 shadow-sm">
                                    <tr>
                                        <th class="ps-4">Type</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($user->bookings)
                                        <tr class="bg-light">
                                            <td class="ps-4 fw-bold text-warning"><i class="fas fa-clock me-1"></i> Booking</td>
                                            <td class="fw-bolder">₹{{ number_format($user->bookings->amount, 2) }}</td>
                                            <td><span class="badge bg-warning">{{ ucfirst($user->bookings->status) }}</span></td>
                                            <td class="text-muted small">{{ $user->bookings->created_at->format('d M Y') }}</td>
                                        </tr>
                                    @endif

                                    @forelse($user->investments as $inv)
                                        <tr>
                                            <td class="ps-4 fw-bold">#{{ $inv->invest_id }}</td>
                                            <td class="text-success fw-bolder">₹{{ number_format($inv->amount, 2) }}</td>
                                            <td><span class="badge bg-{{ $inv->status == 'active' ? 'success' : 'gray-400' }}">{{ ucfirst($inv->status) }}</span></td>
                                            <td class="text-muted small">{{ $inv->start_date ?? $inv->created_at->format('d M Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center py-4 text-muted">No full investments found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade p-4" id="income" role="tabpanel">
                        <div class="row mb-4">
                            <div class="col-6">
                                <div class="p-3 border rounded shadow-sm text-center">
                                    <div class="small fw-bold text-muted">Total ROI Earned</div>
                                    <div class="h4 text-dark fw-bold mb-0">₹{{ number_format($totalRoiEarned, 2) }}</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 border rounded shadow-sm text-center">
                                    <div class="small fw-bold text-muted">Total Comm. Earned</div>
                                    <div class="h4 text-primary fw-bold mb-0">₹{{ number_format($totalCommissionEarned, 2) }}</div>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-3 border-top pt-3">Level Referral Income Matrix</h6>
                        <div class="row gy-3">
                            @forelse($levelIncome as $income)
                                <div class="col-6 col-md-4">
                                    <div class="card card-body bg-gray-50 border shadow-sm text-center py-3">
                                        <div class="small fw-bold text-muted mb-1">Level {{ $income->level }}</div>
                                        <div class="fs-5 fw-extrabold text-success text-break">₹{{ number_format($income->total_earned, 2) }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-4 text-muted">No level commissions generated yet.</div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection