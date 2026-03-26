@extends('layouts.Dashboard')
@section('title')
    Kesariya - Dashboard
@endsection
@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">Welcome back, {{ auth()->user()->name ?? 'Investor' }}! 👋</h2>
        <p class="mb-0">Here is a summary of your portfolio and network earnings.</p>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="#" class="btn btn-sm btn-dark d-inline-flex align-items-center">
            <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            New Investment
        </a>
        <a href="#" class="btn btn-sm btn-outline-dark ms-2">Withdraw</a>
    </div>
</div>

<div class="card border-0 shadow mb-4 bg-yellow-100 border-yellow-300">
    <div class="card-body d-flex align-items-center p-3">
        <div class="icon-shape icon-shape-warning rounded-circle me-3">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 3a1 1 0 00-1.447-.894L8.763 6H5a3 3 0 000 6h.28l1.771 5.316A1 1 0 008 18h1a1 1 0 001-1v-4.382l6.553 3.276A1 1 0 0018 15V3z" clip-rule="evenodd"></path></svg>
        </div>
        <div>
            <h5 class="fs-6 fw-bold text-dark mb-1">System Update & Weekend Processing</h5>
            <p class="text-dark mb-0 fs-6">ROI generation will be paused during the weekend (Saturday & Sunday) as per market hours. Normal distributions will resume on Monday morning at 00:01 AM.</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-sm-6 col-xl-3 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-tertiary rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                        </div>
                        <div class="d-sm-none">
                            <h2 class="h5">Wallet Balance</h2>
                            <h3 class="fw-extrabold mb-1">₹45,200.00</h3>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h6 text-gray-400 mb-0">Wallet Balance</h2>
                            <h3 class="fw-extrabold mb-2">₹45,200.00</h3>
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
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path></svg>
                        </div>
                        <div class="d-sm-none">
                            <h2 class="h5">Active Investment</h2>
                            <h3 class="fw-extrabold mb-1">₹150,000.00</h3>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h6 text-gray-400 mb-0">Active Investment</h2>
                            <h3 class="fw-extrabold mb-2">₹150,000.00</h3>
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
                        <div class="icon-shape icon-shape-success rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path clip-rule="evenodd" fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM6 5.75A.75.75 0 0 1 6.75 5h6.5a.75.75 0 0 1 0 1.5h-2.127c.4.5.683 1.096.807 1.75h1.32a.75.75 0 0 1 0 1.5h-1.32a4.003 4.003 0 0 1-3.404 3.216l1.754 1.754a.75.75 0 0 1-1.06 1.06l-3-3a.75.75 0 0 1 .53-1.28H8c1.12 0 2.067-.736 2.386-1.75H6.75a.75.75 0 0 1 0-1.5h3.636A2.501 2.501 0 0 0 8 6.5H6.75A.75.75 0 0 1 6 5.75Z"></path></svg>
                        </div>
                        <div class="d-sm-none">
                            <h2 class="h5">Total ROI Earned</h2>
                            <h3 class="fw-extrabold mb-1">₹12,450.00</h3>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h6 text-gray-400 mb-0">Total ROI Earned</h2>
                            <h3 class="fw-extrabold mb-2">₹12,450.00</h3>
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
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                        </div>
                        <div class="d-sm-none">
                            <h2 class="h5">Referral Income</h2>
                            <h3 class="fw-extrabold mb-1">₹8,900.00</h3>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h6 text-gray-400 mb-0">Referral Income</h2>
                            <h3 class="fw-extrabold mb-2">₹8,900.00</h3>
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
                <h2 class="fs-5 fw-bold mb-0">Earnings Growth (Last 7 Days)</h2>
            </div>
            <div class="card-body">
                <div id="dashboard-chart"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-header border-bottom">
                <h2 class="fs-5 fw-bold mb-0">Quick Details</h2>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <span class="h6 mb-0 fw-bold">Account Status</span>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-success fs-6">Verified</span>
                    </div>
                </div>
                
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <span class="h6 mb-0 fw-bold">Network Rank</span>
                        <div class="small fw-bold text-gray-500">Unlocks deeper levels</div>
                    </div>
                    <div class="text-end">
                        <span class="fw-bold text-info">Gold Achiever</span>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <span class="h6 mb-0 fw-bold">Next ROI Payout</span>
                        <div class="small fw-bold text-gray-500">Scheduled automatically</div>
                    </div>
                    <div class="text-end">
                        <span class="fw-bold text-gray-800">14 Hours</span>
                    </div>
                </div>
                
                <hr>
                
                <div class="mt-3">
                    <label class="small fw-bold text-gray-500 mb-1">Your Referral Link</label>
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm" id="ref-link" value="https://codespare.in/register?ref=USER123" readonly>
                        <button class="btn btn-sm btn-dark" onclick="copyDashLink()" id="dash-copy-btn">Copy</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
        <h2 class="fs-5 fw-bold mb-0">Recent Transactions</h2>
        <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead class="thead-light">
                <tr>
                    <th class="border-bottom" scope="col">Transaction ID</th>
                    <th class="border-bottom" scope="col">Date</th>
                    <th class="border-bottom" scope="col">Type</th>
                    <th class="border-bottom" scope="col">Amount</th>
                    <th class="border-bottom" scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-bold text-gray-900">#TRX-948271</td>
                    <td><span class="fw-normal">Mar 23, 2026</span></td>
                    <td><span class="badge bg-success">Daily ROI</span></td>
                    <td><span class="fw-bold text-success">+₹250.00</span></td>
                    <td><span class="fw-bold text-success">Completed</span></td>
                </tr>
                <tr>
                    <td class="fw-bold text-gray-900">#TRX-948245</td>
                    <td><span class="fw-normal">Mar 22, 2026</span></td>
                    <td><span class="badge bg-info">Level 1 Commission</span></td>
                    <td><span class="fw-bold text-success">+₹1,500.00</span></td>
                    <td><span class="fw-bold text-success">Completed</span></td>
                </tr>
                <tr>
                    <td class="fw-bold text-gray-900">#TRX-948190</td>
                    <td><span class="fw-normal">Mar 20, 2026</span></td>
                    <td><span class="badge bg-primary">New Investment</span></td>
                    <td><span class="fw-bold text-danger">-₹50,000.00</span></td>
                    <td><span class="fw-bold text-success">Active</span></td>
                </tr>
                <tr>
                    <td class="fw-bold text-gray-900">#TRX-948112</td>
                    <td><span class="fw-normal">Mar 18, 2026</span></td>
                    <td><span class="badge bg-dark">Fund Withdrawal</span></td>
                    <td><span class="fw-bold text-danger">-₹10,000.00</span></td>
                    <td><span class="fw-bold text-warning">Pending</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    // Copy Link Functionality
    function copyDashLink() {
        var copyText = document.getElementById("ref-link");
        var btn = document.getElementById("dash-copy-btn");
        copyText.select();
        navigator.clipboard.writeText(copyText.value);
        
        btn.innerText = "Copied!";
        btn.classList.replace("btn-dark", "btn-success");
        setTimeout(() => {
            btn.innerText = "Copy";
            btn.classList.replace("btn-success", "btn-dark");
        }, 2000);
    }

    // Main Dashboard Chart (Area Chart)
    document.addEventListener("DOMContentLoaded", function() {
        var options = {
            series: [
                { name: 'ROI Earned (₹)', data: [150, 150, 250, 250, 250, 400, 400] },
                { name: 'Referral (₹)', data: [0, 1500, 0, 500, 0, 1200, 0] }
            ],
            chart: {
                type: 'area',
                height: 320,
                fontFamily: 'Inter, sans-serif',
                toolbar: { show: false }
            },
            colors: ['#10b981', '#3b82f6'], // Volt Success Green & Info Blue
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.5, opacityTo: 0.1, stops: [0, 90, 100] }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            xaxis: {
                categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: { formatter: function (val) { return "₹" + val; } }
            },
            grid: {
                borderColor: '#f3f4f6', strokeDashArray: 4,
                yaxis: { lines: { show: true } }
            },
            legend: { show: true, position: 'top' }
        };

        var chart = new ApexCharts(document.querySelector("#dashboard-chart"), options);
        chart.render();
    });
</script>
@endsection