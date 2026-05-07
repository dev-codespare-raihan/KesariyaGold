@extends('layouts.Dashboard')
@section('title')
    Kesariya - Investment Overview
@endsection
@section('content')
    <div class="row">
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <div
                            class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                            <div class="icon-shape icon-shape-success rounded me-4 me-sm-0">
                                <svg class="icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM6 5.75A.75.75 0 0 1 6.75 5h6.5a.75.75 0 0 1 0 1.5h-2.127c.4.5.683 1.096.807 1.75h1.32a.75.75 0 0 1 0 1.5h-1.32a4.003 4.003 0 0 1-3.404 3.216l1.754 1.754a.75.75 0 0 1-1.06 1.06l-3-3a.75.75 0 0 1 .53-1.28H8c1.12 0 2.067-.736 2.386-1.75H6.75a.75.75 0 0 1 0-1.5h3.636A2.501 2.501 0 0 0 8 6.5H6.75A.75.75 0 0 1 6 5.75Z">
                                    </path>
                                </svg>
                            </div>
                            <div class="d-sm-none">
                                <h2 class="h5">Investment Amount</h2>
                                <h3 class="fw-extrabold mb-1">
                                    {{ \Illuminate\Support\Number::currency($investment->amount, 'INR') }}
                                </h3>
                            </div>
                        </div>
                        <div class="col-12 col-xl-7 px-xl-0">
                            <div class="d-none d-sm-block">
                                <h2 class="h6 text-gray-400 mb-0">Investment Amount</h2>
                                <h3 class="fw-extrabold mb-2">
                                    {{ \Illuminate\Support\Number::currency($investment->amount, 'INR') }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <div
                            class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                            <div class="icon-shape icon-shape-warning rounded me-4 me-sm-0">
                                <svg class="icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M15.312 11.424a5.5 5.5 0 0 1-9.201 2.466l-.312-.311h2.433a.75.75 0 0 0 0-1.5H3.989a.75.75 0 0 0-.75.75v4.242a.75.75 0 0 0 1.5 0v-2.43l.31.31a7 7 0 0 0 11.712-3.138.75.75 0 0 0-1.449-.39Zm1.23-3.723a.75.75 0 0 0 .219-.53V2.929a.75.75 0 0 0-1.5 0V5.36l-.31-.31A7 7 0 0 0 3.239 8.188a.75.75 0 1 0 1.448.389A5.5 5.5 0 0 1 13.89 6.11l.311.31h-2.432a.75.75 0 0 0 0 1.5h4.243a.75.75 0 0 0 .53-.219Z">
                                    </path>
                                </svg>
                            </div>
                            <div class="d-sm-none">
                                <h2 class="h5">Expected Cashback</h2>
                                <h3 class="fw-extrabold mb-1">
                                    {{ \Illuminate\Support\Number::currency($expectedTotalRoi, 'INR') }}
                                </h3>
                            </div>
                        </div>
                        <div class="col-12 col-xl-7 px-xl-0">
                            <div class="d-none d-sm-block">
                                <h2 class="h6 text-gray-400 mb-0">Expected Cashback</h2>
                                <h3 class="fw-extrabold mb-2">
                                    {{ \Illuminate\Support\Number::currency($expectedTotalRoi, 'INR') }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <div
                            class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                            <div class="icon-shape icon-shape-danger rounded me-4 me-sm-0">
                                <svg class="icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M15.312 11.424a5.5 5.5 0 0 1-9.201 2.466l-.312-.311h2.433a.75.75 0 0 0 0-1.5H3.989a.75.75 0 0 0-.75.75v4.242a.75.75 0 0 0 1.5 0v-2.43l.31.31a7 7 0 0 0 11.712-3.138.75.75 0 0 0-1.449-.39Zm1.23-3.723a.75.75 0 0 0 .219-.53V2.929a.75.75 0 0 0-1.5 0V5.36l-.31-.31A7 7 0 0 0 3.239 8.188a.75.75 0 1 0 1.448.389A5.5 5.5 0 0 1 13.89 6.11l.311.31h-2.432a.75.75 0 0 0 0 1.5h4.243a.75.75 0 0 0 .53-.219Z">
                                    </path>
                                </svg>
                            </div>
                            <div class="d-sm-none">
                                <h2 class="h5">Recived Cashback</h2>
                                <h3 class="fw-extrabold mb-1">
                                    {{ \Illuminate\Support\Number::currency($generatedRoi, 'INR') }}
                                </h3>
                            </div>
                        </div>
                        <div class="col-12 col-xl-7 px-xl-0">
                            <div class="d-none d-sm-block">
                                <h2 class="h6 text-gray-400 mb-0">Recived Cashback</h2>
                                <h3 class="fw-extrabold mb-2">
                                    {{ \Illuminate\Support\Number::currency($generatedRoi, 'INR') }}
                                </h3>
                                <span class="d-flex align-items-center text-gray-500">
                                    Remaining Amount - {{ \Illuminate\Support\Number::currency($remainingRoi, 'INR') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-between w-100 flex-wrap mb-3">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4">Investment Payouts ({{ $investment->invest_id }})</h1>
            <p class="mb-0">Dozens of reusable components built to provide buttons, alerts, popovers, and more.</p>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 col-sm-12 mb-3">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="table-responsive shadow-sm rounded border border-gray-200"
                        style="max-height: 350px; overflow-y: auto;">
                        <table class="table table-centered table-hover table-nowrap mb-0 align-middle">
                            <thead class="thead-light position-sticky top-0 bg-white shadow-sm" style="z-index: 1;">
                                <tr>
                                    <th class="border-bottom ps-4">Investment ID</th>
                                    <th class="border-bottom">Amount</th>
                                    <th class="border-bottom">Date Processed</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($payouts as $payout)
                                    <tr>
                                        <td class="ps-4">
                                            <span class="fw-bold text-dark">#{{ $payout->investment->invest_id }}</span>
                                        </td>
                                        <td>
                                            <span class="text-success fw-bolder">₹{{ number_format($payout->amount, 2) }}</span>
                                        </td>
                                        <td>
                                            <span class="text-muted small fw-medium">
                                                {{ \Carbon\Carbon::parse($payout->date)->format('d M Y') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-5 text-muted">
                                            <i class="fas fa-receipt fa-2x mb-3 opacity-25"></i>
                                            <h6 class="fw-normal mb-0">No payouts generated yet.</h6>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-sm-12 mb-4">
            <div class="card border-0 shadow h-100">
                <div class="card-header border-bottom py-3">
                    <h2 class="fs-5 fw-bold mb-0 text-dark">Investment Timeline</h2>
                </div>
                <div class="card-body d-flex flex-column justify-content-between p-4">

                    <div class="d-flex justify-content-center w-100">
                        <div id="timelineGaugeChart" style="min-height: 250px;"></div>
                    </div>

                    <div class="row text-center mt-4 border-top pt-4">

                        <div class="col-4 border-end border-gray-200">
                            <div class="text-muted small fw-bold mb-1">Total Duration</div>
                            <div class="fw-extrabold fs-5 text-dark">{{ $totalDays }} <span
                                    class="fs-6 fw-normal text-muted">Days</span></div>
                        </div>

                        <div class="col-4 border-end border-gray-200">
                            <div class="text-muted small fw-bold mb-1">Days Passed</div>
                            <div class="fw-extrabold fs-5 text-success">{{ round($daysPassed) }} <span
                                    class="fs-6 fw-normal text-muted">Days</span></div>
                        </div>

                        <div class="col-4">
                            <div class="text-muted small fw-bold mb-1">Days Left</div>
                            <div class="fw-extrabold fs-5 text-danger">{{ round($daysLeft) }} <span
                                    class="fs-6 fw-normal text-muted">Days</span></div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // Pass Laravel variables directly into Javascript
            var generatedRoi = {{ $generatedRoi }};
            var remainingRoi = {{ $remainingRoi }};

            var options = {
                series: [generatedRoi, remainingRoi],
                labels: ['Generated ROI ($)', 'Remaining ROI ($)'],
                chart: {
                    type: 'donut',
                    height: 300,
                    fontFamily: 'Inter, sans-serif',
                },
                colors: ['#10b981', '#e5e7eb'], // Volt Success Green & Gray
                plotOptions: {
                    pie: {
                        donut: {
                            size: '75%',
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    color: '#6b7280',
                                },
                                value: {
                                    show: true,
                                    color: '#111827',
                                    fontSize: '24px',
                                    fontWeight: 700,
                                    formatter: function (val) {
                                        return "$" + parseFloat(val).toFixed(2);
                                    }
                                },
                                total: {
                                    show: true,
                                    label: 'Total Expected',
                                    color: '#6b7280',
                                    formatter: function (w) {
                                        var total = w.globals.seriesTotals.reduce((a, b) => { return a + b }, 0);
                                        return "$" + total.toFixed(2);
                                    }
                                }
                            }
                        }
                    }
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    show: false // We built a custom legend below the chart in HTML
                },
                stroke: {
                    show: false
                }
            };

            var chart = new ApexCharts(document.querySelector("#roi-donut-chart"), options);
            chart.render();
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var progressValue = {{ $progressPercentage > 100 ? 100 : $progressPercentage }};

            var options = {
                series: [progressValue],
                chart: {
                    height: 280,
                    type: 'radialBar',
                    sparkline: {
                        enabled: true
                    }
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -135,
                        endAngle: 135,
                        hollow: {
                            margin: 15,
                            size: '65%',
                            background: 'transparent',
                        },
                        track: {
                            background: '#e5e7eb', // Soft gray track
                            strokeWidth: '100%',
                            margin: 0,
                            dropShadow: {
                                enabled: true,
                                top: 0,
                                left: 0,
                                blur: 3,
                                opacity: 0.1
                            }
                        },
                        dataLabels: {
                            show: true,
                            name: {
                                offsetY: 20,
                                show: true,
                                color: '#6b7280',
                                fontSize: '14px',
                                fontWeight: 600,
                            },
                            value: {
                                offsetY: -10,
                                color: '#111827',
                                fontSize: '28px',
                                fontWeight: 800,
                                show: true,
                                formatter: function (val) {
                                    return val + "%";
                                }
                            }
                        }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        type: 'horizontal',
                        shadeIntensity: 0.5,
                        gradientToColors: ['#FFD700'], // Bright Pure Gold
                        inverseColors: true,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [0, 100]
                    }
                },
                stroke: {
                    lineCap: 'round'
                },
                colors: ['#D4AF37'], // Rich Metallic Gold base
                labels: ['Time Elapsed'],
            };

            var chart = new ApexCharts(document.querySelector("#timelineGaugeChart"), options);
            chart.render();
        });
    </script>
@endsection