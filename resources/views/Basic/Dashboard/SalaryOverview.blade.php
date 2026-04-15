@extends('layouts.Dashboard')
@section('title')
    Kesariya - Salary Overview
@endsection
@section('content')
<div class="py-4">
    <h2 class="h4">Salary & Rank Progress</h2>
    <p class="text-gray-500">Track your 60:40 business volume and unlock your next monthly salary.</p>
</div>

<div class="row">
    <div class="col-12 col-xl-4 mb-4">
        <div class="card border-0 shadow h-100 bg-gray-800 text-white">
            <div class="card-body">
                <h5 class="text-gray-400 mb-1">Current Rank</h5>
                <h2 class="fw-extrabold mb-3 text-white">
                    {{ $currentRank ? $currentRank->name : 'No Rank Yet' }}
                </h2>
                
                <h5 class="text-gray-400 mb-1 mt-4">Monthly Salary</h5>
                <h3 class="fw-extrabold text-success mb-0">
                    {{ $currentRank ? \Illuminate\Support\Number::currency($currentRank->monthly_income, 'INR') : '₹0.00' }} / mo
                </h3>
                <p class="small text-gray-400 mt-2">Paid for 12 months</p>
                <p>Next Salary Settlement Date - {{ auth()->user()->activeSalary ? \Carbon\Carbon::parse(auth()->user()->activeSalary->next_payout_date)->format('d M, Y') : 'Not Qualified Yet' }}</p>
            </div>
        </div>
    </div>

    @if($nextRank)
    <div class="col-12 col-xl-8 mb-4">
    <div class="card border-0 shadow h-100">
        <div class="card-body p-4">
            
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="mb-0 text-dark">Next Goal: <span class="text-primary fw-bold">{{ $nextRank->name }}</span></h5>
                <span class="badge bg-primary fs-6">{{ \Illuminate\Support\Number::currency($nextRank->monthly_income, 'INR') }} / mo</span>
            </div>
            
            <p class="text-muted small mb-4">You need <strong class="text-dark">{{ \Illuminate\Support\Number::currency($targetVolume, 'INR') }}</strong> in total valid volume using the 60:40 rule.</p>

            <div class="mb-2 d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark">Total Valid Volume</span>
                <span class="fw-bold text-success">{{ number_format($progressPercentage, 2) }}%</span>
            </div>
            <div class="progress mb-4 rounded-pill" style="height: 12px;">
                <div class="progress-bar bg-success rounded-pill" role="progressbar" style="width: {{ $progressPercentage }}%;"></div>
            </div>

            <div class="row mt-4 border-top pt-4">
                
                <div class="col-12 col-md-6 text-center pb-4 pb-md-0 border-bottom border-md-bottom-0 border-md-end border-gray-200">
                    <h6 class="fw-bold mb-1 text-dark">Power Leg (Max 60%)</h6>
                    
                    <div class="fs-4 fw-extrabold text-info text-break">{{ \Illuminate\Support\Number::currency($validPowerLeg, 'INR') }}</div>
                    <div class="small text-muted mb-3">Valid towards rank</div>
                    
                    <div class="text-start bg-gray-50 p-3 rounded border border-gray-100">
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Actual Volume:</span>
                            <strong class="text-dark">{{ \Illuminate\Support\Number::currency($powerLegVolume, 'INR') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between small mb-0">
                            <span class="text-muted">Max Allowed:</span>
                            <strong class="text-dark">{{ \Illuminate\Support\Number::currency($maxPowerAllowed, 'INR') }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 text-center pt-4 pt-md-0">
                    <h6 class="fw-bold mb-1 text-dark">Weaker Legs (Min 40%)</h6>
                    
                    <div class="fs-4 fw-extrabold text-warning text-break">{{ \Illuminate\Support\Number::currency($validWeakerLegs, 'INR') }}</div>
                    <div class="small text-muted mb-3">Valid towards rank</div>
                    
                    <div class="text-start bg-gray-50 p-3 rounded border border-gray-100">
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Actual Volume:</span>
                            <strong class="text-dark">{{ \Illuminate\Support\Number::currency($weakerLegsVolume, 'INR') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between small mb-0">
                            <span class="text-muted">Required:</span>
                            <strong class="text-dark">{{ \Illuminate\Support\Number::currency($maxWeakerRequired, 'INR') }}</strong>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
    {{-- <div class="col-12 col-xl-8 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="mb-0">Next Goal: <span class="text-primary fw-bold">{{ $nextRank->name }}</span></h5>
                    <span class="badge bg-primary fs-6">{{ \Illuminate\Support\Number::currency($nextRank->monthly_income, 'INR') }} / mo</span>
                </div>
                
                <p class="text-muted small mb-4">You need <strong>{{ \Illuminate\Support\Number::currency($targetVolume, 'INR') }}</strong> in total valid volume using the 60:40 rule.</p>

                <div class="mb-2 d-flex justify-content-between">
                    <span class="fw-bold">Total Valid Volume</span>
                    <span class="fw-bold">{{ number_format($progressPercentage, 2) }}%</span>
                </div>
                <div class="progress mb-4" style="height: 15px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progressPercentage }}%;"></div>
                </div>

                <div class="row text-center mt-4 border-top pt-4">
                    <div class="col-6 border-end">
                        <h6 class="fw-bold mb-1">Power Leg (Max 60%)</h6>
                        <div class="fs-4 fw-extrabold text-info">{{ \Illuminate\Support\Number::currency($validPowerLeg, 'INR') }}</div>
                        <div class="small text-muted mb-2">Valid towards rank</div>
                        
                        <div class="text-start mt-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Actual Volume:</span>
                                <strong>{{ \Illuminate\Support\Number::currency($powerLegVolume, 'INR') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Max Allowed:</span>
                                <strong>{{ \Illuminate\Support\Number::currency($maxPowerAllowed, 'INR') }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <h6 class="fw-bold mb-1">Weaker Legs (Min 40%)</h6>
                        <div class="fs-4 fw-extrabold text-warning">{{ \Illuminate\Support\Number::currency($validWeakerLegs, 'INR') }}</div>
                        <div class="small text-muted mb-2">Valid towards rank</div>
                        
                        <div class="text-start mt-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Actual Volume:</span>
                                <strong>{{ \Illuminate\Support\Number::currency($weakerLegsVolume, 'INR') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Required:</span>
                                <strong>{{ \Illuminate\Support\Number::currency($maxWeakerRequired, 'INR') }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div> --}}
    @else
    <div class="col-12 col-xl-8 mb-4">
        <div class="card border-0 shadow h-100 d-flex justify-content-center align-items-center">
            <h4 class="text-success fw-bold">🎉 Congratulations!</h4>
            <p class="text-muted">You have achieved the highest possible rank!</p>
        </div>
    </div>
    @endif
</div>

<div class="card border-0 shadow bg-gray-50 border-gray-200 mb-3">
    <div class="card-body p-4">
        <h6 class="fw-bold"><svg class="icon icon-xs me-2 text-info" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg> How the 60:40 Rule Works</h6>
        <p class="small text-muted mb-0">
            To achieve a new salary rank, your business volume is calculated across all your direct teams. Your strongest team (the Power Leg) can contribute a maximum of <strong>60%</strong> of the required target. The remaining <strong>40%</strong> must come from the combined total of all your other teams (the Weaker Legs). This ensures balanced leadership across your entire network!
        </p>
    </div>
</div>
@endsection