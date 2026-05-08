@extends('layouts.AdminDashboard')
@section('title', 'Admin Dashboard')

@section('content')
<div class="py-4">
    <div class="d-flex justify-content-between w-100 flex-wrap">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4">System Overview</h1>
            <p class="mb-0">Welcome back! Here is the live financial pulse of Kesariya.</p>
        </div>
        <div>
            <span class="badge bg-gray-800 text-white p-2">
                <i class="fas fa-clock me-1"></i> Data as of {{ now()->format('d M Y, h:i A') }}
            </span>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12 col-sm-6 col-xl-4 mb-4 mb-xl-0">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-primary rounded me-4 me-sm-0">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <h2 class="h6 text-gray-400 mb-0">Total Business</h2>
                        <h3 class="fw-extrabold mb-2">₹{{ number_format($totalBusinessVolume) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-4 mb-4 mb-xl-0">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-success rounded me-4 me-sm-0">
                            <i class="fas fa-money-check-alt fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <h2 class="h6 text-gray-400 mb-0">Total Withdrawals Paid</h2>
                        <h3 class="fw-extrabold mb-2">₹{{ number_format($totalWithdrawnPaid) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-4 mb-4 mb-xl-0">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-warning rounded me-4 me-sm-0">
                            <i class="fas fa-hourglass-half fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <h2 class="h6 text-gray-400 mb-0">Pending Withdrawals</h2>
                        <h3 class="fw-extrabold mb-2">₹{{ number_format($pendingWithdrawalAmount) }}</h3>
                        <small class="text-danger fw-bold">{{ $pendingWithdrawalCount }} Requests</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-info rounded me-4 me-sm-0">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <h2 class="h6 text-gray-400 mb-0">Total Network</h2>
                        <h3 class="fw-extrabold mb-2">{{ number_format($totalUsers) }}</h3>
                        <small class="text-success fw-bold">+{{ $newUsersToday }} Today</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    
    <div class="col-12 col-xl-8 mb-4 mb-xl-0">
        <div class="card border-0 shadow">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <h2 class="fs-5 fw-bold mb-0">7-Day Cash Flow Trend</h2>
            </div>
            <div class="card-body">
                <div id="cashFlowChart" style="min-height: 350px;"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="card border-0 shadow mb-4">
            <div class="card-header border-bottom">
                <h2 class="fs-5 fw-bold mb-0">Today's Pulse</h2>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex align-items-center justify-content-between px-4 py-3">
                        <div>
                            <h6 class="mb-0">New Business (Capital In)</h6>
                            <small class="text-muted">Investments + Bookings</small>
                        </div>
                        <span class="fw-bold text-success">+₹{{ number_format($todayNewBusiness) }}</span>
                    </li>
                    <li class="list-group-item d-flex align-items-center justify-content-between px-4 py-3">
                        <div>
                            <h6 class="mb-0">Cashback Generated</h6>
                            <small class="text-muted">Daily System Payouts</small>
                        </div>
                        <span class="fw-bold text-danger">-₹{{ number_format($todayRoiGenerated) }}</span>
                    </li>
                    <li class="list-group-item d-flex align-items-center justify-content-between px-4 py-3">
                        <div>
                            <h6 class="mb-0">Commissions Generated</h6>
                            <small class="text-muted">Network Rewards</small>
                        </div>
                        <span class="fw-bold text-danger">-₹{{ number_format($todayCommissions) }}</span>
                    </li>
                    <li class="list-group-item d-flex align-items-center justify-content-between px-4 py-3">
                        <div>
                            <h6 class="mb-0">Withdrawals Cleared</h6>
                            <small class="text-muted">Actual Capital Outflow</small>
                        </div>
                        <span class="fw-bold text-gray-800">₹{{ number_format($todayWithdrawalsPaid) }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card border-0 shadow bg-gray-800 text-white">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-gray-400 mb-1">Total Admin Fees Collected</h6>
                    <h3 class="fw-extrabold mb-0 text-success">₹{{ number_format($totalAdminFeesCollected) }}</h3>
                </div>
                <div class="icon-shape icon-shape-success rounded">
                    <i class="fas fa-wallet fa-2x"></i>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var options = {
            series: [{
                name: 'New Business In',
                data: @json($chartBusiness)
            }, {
                name: 'Cashback & Comm Payouts',
                data: @json($chartPayouts)
            }, {
                name: 'Withdrawals Cleared',
                data: @json($chartWithdrawals)
            }],
            chart: {
                type: 'area',
                height: 350,
                toolbar: { show: false },
                fontFamily: 'Inter, sans-serif'
            },
            colors: ['#10B981', '#F59E0B', '#EF4444'], // Green, Yellow, Red
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.4,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2 },
            xaxis: {
                categories: @json($chartDates),
                tooltip: { enabled: false }
            },
            yaxis: {
                labels: {
                    formatter: function (value) {
                        return "₹" + value.toLocaleString();
                    }
                }
            },
            legend: { position: 'top', horizontalAlign: 'right' },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "₹" + val.toLocaleString()
                    }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#cashFlowChart"), options);
        chart.render();
    });
</script>
@endsection