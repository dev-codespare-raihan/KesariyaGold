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
                        <div class="d-flex align-items-center justify-content-center bg-secondary text-white rounded-circle border border-4 border-white shadow fs-1 fw-bold"
                            style="width: 100px; height: 100px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    </div>
                    <h4 class="h3 fw-bolder">{{ $user->name }}</h4>
                    <h5 class="fw-normal text-muted mb-2">{{ $user->email }}</h5>
                    <h5 class="fw-normal text-muted mb-2">{{ $user->mobile }}</h5>
                    <h5 class="fw-bold text-primary mb-3">ID: #{{ $user->referral_code }}</h5>

                    <span class="badge bg-{{ $statusColor }} text-uppercase px-3 py-2 rounded-pill shadow-sm mb-4">
                        {{ $accountStatus }}
                    </span>

                    <div class="d-grid gap-2 px-4 mt-3">
                        <form action="{{ route('Admin.AdminToggleUserBlockStatus', $user->id) }}" method="post">
                            @csrf
                            <button type="submit"
                                class="btn {{ $user->is_blocked ? 'btn-success' : 'btn-danger' }} w-100 fw-bold shadow-sm"
                                onclick="return confirm('Change access status for this user?');">
                                @if($user->is_blocked)
                                    <i class="fas fa-unlock me-2"></i> Unblock Account
                                @else
                                    <i class="fas fa-ban me-2"></i> Block Account
                                @endif
                            </button>
                        </form>
                        <a href="{{ route('Admin.NetworkTree', $user->id) }}" class="btn btn-dark w-100 fw-bold shadow-sm">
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
                    <div class="h4 fw-extrabold text-dark mb-0 text-break">
                        ₹{{ number_format($user->total_invested ?? 0, 2) }}</div>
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
                        <ul class="nav nav-tabs nav-fill flex-column flex-sm-row" id="userTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-bold py-3 w-100" data-bs-toggle="tab"
                                    data-bs-target="#wallets" type="button" role="tab">Wallets</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold py-3 w-100" data-bs-toggle="tab"
                                    data-bs-target="#investments" type="button" role="tab">Investments</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold py-3 w-100" data-bs-toggle="tab" data-bs-target="#salary"
                                    type="button" role="tab">Salary Achivement</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold py-3 w-100" data-bs-toggle="tab" data-bs-target="#income"
                                    type="button" role="tab">Referral Matrix</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold py-3 w-100 text-danger" data-bs-toggle="tab"
                                    data-bs-target="#security" type="button" role="tab">Change Password</button>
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
                                            <div class="fs-5 fw-extrabold text-dark">
                                                ₹{{ number_format($user->investment_wallet->balance ?? 0, 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="bg-gray-50 p-3 rounded border text-center">
                                            <div class="text-muted small fw-bold">Comm. Wallet</div>
                                            <div class="fs-5 fw-extrabold text-primary">
                                                ₹{{ number_format($user->commissionWallet->balance ?? 0, 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="bg-gray-50 p-3 rounded border text-center">
                                            <div class="text-muted small fw-bold">Salary Wallet</div>
                                            <div class="fs-5 fw-extrabold text-success">
                                                ₹{{ number_format($user->salaryWallet->balance ?? 0, 2) }}</div>
                                        </div>
                                    </div>
                                </div>

                                <h5 class="fw-bold mb-3 border-top pt-4">Bank & KYC Details</h5>
                                @if($user->account)
                                    <div class="table-responsive border rounded">
                                        <table class="table table-borderless table-striped mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold w-25">Bank Name</td>
                                                    <td>{{ $user->account->bank_name }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">A/C Holder</td>
                                                    <td>{{ $user->account->account_holder_name }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">A/C Number</td>
                                                    <td class="font-monospace fw-bold">{{ $user->account->account_number }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">IFSC Code</td>
                                                    <td class="font-monospace">{{ $user->account->ifsc_code }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-warning mb-0"><i class="fas fa-exclamation-triangle me-2"></i> Bank
                                        details not submitted.</div>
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
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if($user->bookings)
                                                <tr class="bg-light">
                                                    <td class="ps-4 fw-bold text-warning"><i class="fas fa-clock me-1"></i>
                                                        Booking</td>
                                                    <td class="fw-bolder">₹{{ number_format($user->bookings->amount, 2) }}</td>
                                                    <td><span
                                                            class="badge bg-warning">{{ ucfirst($user->bookings->status) }}</span>
                                                    </td>
                                                    <td class="text-muted small">
                                                        {{ $user->bookings->created_at->format('d M Y') }}</td>
                                                    <td>NaN</td>
                                                </tr>
                                            @endif

                                            @forelse($user->investments as $inv)
                                                <tr>
                                                    <td class="ps-4 fw-bold">#{{ $inv->invest_id }}</td>
                                                    <td class="text-success fw-bolder">₹{{ number_format($inv->amount, 2) }}
                                                    </td>
                                                    <td><span
                                                            class="badge bg-{{ $inv->status == 'active' ? 'success' : 'gray-400' }}">{{ ucfirst($inv->status) }}</span>
                                                    </td>
                                                    <td class="text-muted small">
                                                        {{ $inv->start_date ?? $inv->created_at->format('d M Y') }}</td>
                                                    <td>
                                                        <a href="{{ route('Admin.AdminSpecificInvestment', $inv->id) }}" class="btn btn-info">Details</a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center py-4 text-muted">No full investments
                                                        found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade p-4" id="salary" role="tabpanel">
                                @if($nextRank)
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h5 class="mb-0 text-dark">Next Target: <span
                                                class="text-primary fw-bold">{{ $nextRank->name }}</span></h5>
                                        <span class="badge bg-primary fs-6">₹{{ number_format($nextRank->monthly_income, 0) }} /
                                            mo</span>
                                    </div>

                                    <p class="text-muted small mb-4">Required valid volume:
                                        <strong>₹{{ number_format($targetVolume, 0) }}</strong></p>

                                    <div class="mb-2 d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark">60:40 Completion</span>
                                        <span class="fw-bold text-success">{{ number_format($progressPercentage, 2) }}%</span>
                                    </div>
                                    <div class="progress mb-4 rounded-pill" style="height: 12px;">
                                        <div class="progress-bar bg-success rounded-pill" role="progressbar"
                                            style="width: {{ $progressPercentage }}%;"></div>
                                    </div>

                                    <div class="row mt-4 border-top pt-4">
                                        <div
                                            class="col-12 col-md-6 text-center pb-4 pb-md-0 border-bottom border-md-bottom-0 border-md-end border-gray-200">
                                            <h6 class="fw-bold mb-1 text-dark">Power Leg (Max 60%)</h6>
                                            <div class="fs-4 fw-extrabold text-info text-break">
                                                ₹{{ number_format($validPowerLeg, 0) }}</div>
                                            <div class="small text-muted mb-3">Valid towards rank</div>

                                            <div class="text-start bg-gray-50 p-3 rounded border border-gray-100">
                                                <div class="d-flex justify-content-between small mb-2">
                                                    <span class="text-muted">Actual Volume:</span>
                                                    <strong class="text-dark">₹{{ number_format($powerLegVolume, 0) }}</strong>
                                                </div>
                                                <div class="d-flex justify-content-between small mb-0">
                                                    <span class="text-muted">Max Allowed:</span>
                                                    <strong class="text-dark">₹{{ number_format($maxPowerAllowed, 0) }}</strong>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 text-center pt-4 pt-md-0">
                                            <h6 class="fw-bold mb-1 text-dark">Weaker Legs (Min 40%)</h6>
                                            <div class="fs-4 fw-extrabold text-warning text-break">
                                                ₹{{ number_format($weakerLegsVolume, 0) }}</div>
                                            <div class="small text-muted mb-3">Valid towards rank</div>

                                            <div class="text-start bg-gray-50 p-3 rounded border border-gray-100">
                                                <div class="d-flex justify-content-between small mb-2">
                                                    <span class="text-muted">Actual Volume:</span>
                                                    <strong
                                                        class="text-dark">₹{{ number_format($weakerLegsVolume, 0) }}</strong>
                                                </div>
                                                <div class="d-flex justify-content-between small mb-0">
                                                    <span class="text-muted">Required:</span>
                                                    <strong
                                                        class="text-dark">₹{{ number_format($maxWeakerRequired, 0) }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <i class="fas fa-trophy fa-3x text-warning mb-3"></i>
                                        <h5 class="fw-bold text-dark">Maximum Rank Achieved</h5>
                                        <p class="text-muted">This user has reached the highest salary tier.</p>
                                    </div>
                                @endif
                            </div>

                            <div class="tab-pane fade p-4" id="income" role="tabpanel">
                                <div class="row mb-4">
                                    <div class="col-6">
                                        <div class="p-3 border rounded bg-gray-50 shadow-sm text-center">
                                            <div class="small fw-bold text-muted">Total ROI Earned</div>
                                            <div class="h4 text-dark fw-bold mb-0">₹{{ number_format($totalRoiEarned, 2) }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 border rounded bg-gray-50 shadow-sm text-center">
                                            <div class="small fw-bold text-muted">Total Comm. Earned</div>
                                            <div class="h4 text-primary fw-bold mb-0">
                                                ₹{{ number_format($totalCommissionEarned, 2) }}</div>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="fw-bold mb-3 border-top pt-3">Network Level Matrix</h6>
                                <div class="row gy-3">
                                    @forelse($levelIncome as $income)
                                        <div class="col-12 col-md-6">
                                            <div class="card card-body border shadow-sm py-3">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="bg-dark">Level {{ $income->level }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between text-start mt-2 border-top pt-2">
                                                    <div>
                                                        <small class="text-muted fw-bold d-block"
                                                            style="font-size: 0.7rem;">TOTAL LEVEL AMOUNT</small>
                                                        <span
                                                            class="fw-extrabold fs-6 text-dark">₹{{ number_format($income->total_level_amount, 2) }}</span>
                                                    </div>
                                                    <div class="text-end border-start ps-3">
                                                        <small class="text-muted fw-bold d-block"
                                                            style="font-size: 0.7rem;">DAILY Payout</small>
                                                        <span
                                                            class="fw-extrabold fs-6 text-success">₹{{ number_format($income->daily_payout, 2) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12 text-center py-4 text-muted">No matrix commissions generated yet.
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <div class="tab-pane fade p-4" id="security" role="tabpanel">
                                <div class="text-center mb-4">
                                    <i class="fas fa-shield-alt fa-3x text-danger mb-2"></i>
                                    <h5 class="fw-bold">Force Password Reset</h5>
                                    <p class="text-muted small">Update the login password for this user manually. They will
                                        be able to log in with the new password immediately.</p>
                                </div>

                                <form action="{{ route('Admin.AdminUpdateUserPassword', $user->id) }}" method="POST"
                                    class="border p-4 rounded bg-gray-50 shadow-sm">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12 col-md-6 mb-3">
                                            <label class="form-label fw-bold">New Password</label>
                                            <input type="text" name="new_password" class="form-control"
                                                placeholder="Enter new password" required minlength="6">
                                        </div>
                                        <div class="col-12 col-md-6 mb-3">
                                            <label class="form-label fw-bold">Confirm Password</label>
                                            <input type="text" name="new_password_confirmation" class="form-control"
                                                placeholder="Re-enter password" required minlength="6">
                                        </div>
                                    </div>
                                    <div class="text-end mt-2">
                                        <button type="submit" class="btn btn-danger fw-bold shadow-sm"
                                            onclick="return confirm('Are you sure you want to change this user\'s password?');">
                                            <i class="fas fa-key me-2"></i> Update Password
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            

        </div>
    </div>
@endsection