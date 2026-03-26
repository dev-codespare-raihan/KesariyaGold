@extends('layouts.Dashboard')
@section('title')
    Kesariya - Referral Overview
@endsection
@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">Referral Overview</h2>
        <p class="mb-0">Track your network growth and commission earnings.</p>
    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <h5 class="fs-6 fw-bold mb-3">Your Unique Referral Link</h5>
        <div class="d-flex">
            <div class="input-group me-3">
                <span class="input-group-text">
                    <svg class="icon icon-xs text-gray-600" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z" clip-rule="evenodd"></path></svg>
                </span>
                <input type="text" class="form-control" id="referral-link" value="{{ route('display_register_page', ['ref' => auth()->user()->referral_code]) }}" readonly>
            </div>
            <button class="btn btn-dark mb-0" id="copy-btn" onclick="copyReferralLink()">
                Copy Link
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-sm-6 col-xl-3 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-success rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.311c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.311c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path></svg>
                        </div>
                        <div class="d-sm-none">
                            <h2 class="h5">Total Commission</h2>
                            <h3 class="fw-extrabold mb-1">
                                {{ \Illuminate\Support\Number::currency($totalCommission, 'INR') }}
                            </h3>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h6 text-gray-400 mb-0">Total Commission</h2>
                            <h3 class="fw-extrabold mb-2">
                                {{ \Illuminate\Support\Number::currency($totalCommission, 'INR') }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-info rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                        </div>
                        <div class="d-sm-none">
                            <h2 class="h5">Total Network</h2>
                            <h3 class="fw-extrabold mb-1">
                                {{ number_format($totalNetwork) }}
                            </h3>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h6 text-gray-400 mb-0">Total Network</h2>
                            <h3 class="fw-extrabold mb-2">
                                {{ number_format($totalNetwork) }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-primary rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"></path></svg>
                        </div>
                        <div class="d-sm-none">
                            <h2 class="h5">Directs (Lvl 1)</h2>
                            <h3 class="fw-extrabold mb-1">
                                {{ number_format($directs) }}
                            </h3>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h6 text-gray-400 mb-0">Directs (Lvl 1)</h2>
                            <h3 class="fw-extrabold mb-2">
                                {{ number_format($directs) }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-warning rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.381z" clip-rule="evenodd"></path></svg>
                        </div>
                        <div class="d-sm-none">
                            <h2 class="h5">Active Investors</h2>
                            <h3 class="fw-extrabold mb-1">
                                {{ number_format($activeInvestors) }}
                            </h3>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h6 text-gray-400 mb-0">Active Investors</h2>
                            <h3 class="fw-extrabold mb-2">
                                {{ number_format($activeInvestors) }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-xl-8 mb-4">
        <div class="card border-0 shadow">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <h2 class="fs-5 fw-bold mb-0">Commission History (Last 7 Days)</h2>
            </div>
            <div class="card-body">
                <div id="commission-chart"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-header border-bottom">
                <h2 class="fs-5 fw-bold mb-0">Income by Level</h2>
            </div>
            <div class="card-body">
                @forelse ($incomeByLevel as $level)
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <span class="h6 mb-0 fw-bold">Level {{ $level->level }} {{ $level->level == 1 ? '(Directs)' : '' }}</span>
                            <div class="small fw-bold text-gray-500">{{ $level->percentage }}% Commission</div>
                        </div>
                        <div class="text-end">
                            <span class="fw-bold text-success">{{ \Illuminate\Support\Number::currency($level->total_earned, 'INR') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center mt-4">No commissions earned yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
        <h2 class="fs-5 fw-bold mb-0">Recent Signups in Network</h2>
    </div>
    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead class="thead-light">
                <tr>
                    <th class="border-bottom" scope="col">Member Name</th>
                    <th class="border-bottom" scope="col">Joined Date</th>
                    <th class="border-bottom" scope="col">Level</th>
                    <th class="border-bottom" scope="col">Status</th>
                    <th class="border-bottom" scope="col">Comm. Earned</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentSignups as $networkLink)
                    @php
                        $child = $networkLink->descendant;
                        $earned = $earnedFromRecent[$child->id] ?? 0;
                    @endphp
                    <tr>
                        <td class="fw-bold text-gray-900">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($child->name) }}&background=random" class="avatar rounded-circle me-3" alt="Avatar">
                                {{ $child->name }}
                            </div>
                        </td>
                        <td><span class="fw-normal">{{ $child->created_at->format('M d, Y') }}</span></td>
                        <td><span class="fw-bold {{ $networkLink->level == 1 ? 'text-info' : '' }}">Level {{ $networkLink->level }}</span></td>
                        <td>
                            @if ($child->is_active_investor)
                                <span class="badge bg-success">Active Investor</span>
                            @else
                                <span class="badge bg-warning">Registered Only</span>
                            @endif
                        </td>
                        <td>
                            @if ($earned > 0)
                                <span class="fw-bold text-success">+{{ \Illuminate\Support\Number::currency($earned, 'INR') }}</span>
                            @else
                                <span class="fw-bold text-gray-500">0.00</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No referrals found in your network.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    function copyReferralLink() {
        var copyText = document.getElementById("referral-link");
        var btn = document.getElementById("copy-btn");
        copyText.select();
        copyText.setSelectionRange(0, 99999); 
        navigator.clipboard.writeText(copyText.value);
        
        btn.innerText = "Copied!";
        btn.classList.replace("btn-dark", "btn-success");
        setTimeout(() => {
            btn.innerText = "Copy Link";
            btn.classList.replace("btn-success", "btn-dark");
        }, 2000);
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Inject dynamic JSON data from the controller directly into Javascript
        var chartLabels = {!! $chartLabels !!};
        var chartSeries = {!! $chartSeries !!};

        var options = {
            series: [{
                name: 'Commission (INR)',
                data: chartSeries
            }],
            chart: {
                type: 'area',
                height: 300,
                fontFamily: 'Inter, sans-serif',
                toolbar: { show: false }
            },
            colors: ['#1f2937'],
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.1, stops: [0, 90, 100] }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            xaxis: {
                categories: chartLabels,
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: { formatter: function (val) { return "" + val; } }
            },
            grid: {
                borderColor: '#f3f4f6', strokeDashArray: 4,
                yaxis: { lines: { show: true } }
            }
        };

        var chart = new ApexCharts(document.querySelector("#commission-chart"), options);
        chart.render();
    });
</script>
@endsection