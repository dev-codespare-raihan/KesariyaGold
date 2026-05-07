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
                            <div class="icon-shape icon-shape-secondary rounded me-4 me-sm-0">
                                <svg class="icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM6 5.75A.75.75 0 0 1 6.75 5h6.5a.75.75 0 0 1 0 1.5h-2.127c.4.5.683 1.096.807 1.75h1.32a.75.75 0 0 1 0 1.5h-1.32a4.003 4.003 0 0 1-3.404 3.216l1.754 1.754a.75.75 0 0 1-1.06 1.06l-3-3a.75.75 0 0 1 .53-1.28H8c1.12 0 2.067-.736 2.386-1.75H6.75a.75.75 0 0 1 0-1.5h3.636A2.501 2.501 0 0 0 8 6.5H6.75A.75.75 0 0 1 6 5.75Z">
                                    </path>
                                </svg>
                            </div>
                            <div class="d-sm-none">
                                <h2 class="h5">Total Active Investment</h2>
                                <h3 class="fw-extrabold mb-1">
                                    {{ \Illuminate\Support\Number::currency($totalAllInvestment, 'INR') }}</h3>
                            </div>
                        </div>
                        <div class="col-12 col-xl-7 px-xl-0">
                            <div class="d-none d-sm-block">
                                <h2 class="h6 text-gray-400 mb-0">Total Active Investment</h2>
                                <h3 class="fw-extrabold mb-2">
                                    {{ \Illuminate\Support\Number::currency($totalAllInvestment, 'INR') }}</h3>
                            </div>
                            <small class="d-flex align-items-center text-gray-500">
                                From {{ auth()->user()->created_at->format('d M, Y') }} to {{ now()->format('d M, Y') }}
                            </small>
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
                            <div class="icon-shape icon-shape-success rounded me-4 me-sm-0">
                                <svg class="icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd" d="M15.312 11.424a5.5 5.5 0 0 1-9.201 2.466l-.312-.311h2.433a.75.75 0 0 0 0-1.5H3.989a.75.75 0 0 0-.75.75v4.242a.75.75 0 0 0 1.5 0v-2.43l.31.31a7 7 0 0 0 11.712-3.138.75.75 0 0 0-1.449-.39Zm1.23-3.723a.75.75 0 0 0 .219-.53V2.929a.75.75 0 0 0-1.5 0V5.36l-.31-.31A7 7 0 0 0 3.239 8.188a.75.75 0 1 0 1.448.389A5.5 5.5 0 0 1 13.89 6.11l.311.31h-2.432a.75.75 0 0 0 0 1.5h4.243a.75.75 0 0 0 .53-.219Z"></path>
                                </svg>
                            </div>
                            <div class="d-sm-none">
                                <h2 class="h5">Total Cashback Gained</h2>
                                <h3 class="fw-extrabold mb-1">
                                    {{ \Illuminate\Support\Number::currency($totalInvestmentWalletIncome, 'INR') }}</h3>
                            </div>
                        </div>
                        <div class="col-12 col-xl-7 px-xl-0">
                            <div class="d-none d-sm-block">
                                <h2 class="h6 text-gray-400 mb-0">Total Cashback Gained</h2>
                                <h3 class="fw-extrabold mb-2">
                                    {{ \Illuminate\Support\Number::currency($totalInvestmentWalletIncome, 'INR') }}</h3>
                            </div>
                            <small class="d-flex align-items-center text-gray-500">
                                Till now -  {{ now()->format('d M, Y') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-between w-100 flex-wrap mb-3">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4">Investments Overview</h1>
            <p class="mb-0">Dozens of reusable components built to provide buttons, alerts, popovers, and more.</p>
        </div>
    </div>
    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-centered table-nowrap mb-0 rounded">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 rounded-start">Investment ID</th>
                            <th class="border-0">Amount</th>
                            <th class="border-0">Start Date</th>
                            <th class="border-0">End Date</th>
                            <th class="border-0">Monthly %</th>
                            <th class="border-0">Status</th>
                            <th class="border-0">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($allInvestments)
                            @foreach ($allInvestments as $investment)
                                <tr>
                                    <td>{{ $investment->invest_id }}</td>
                                    <td>{{ \Illuminate\Support\Number::currency($investment->amount, 'INR') }}</td>
                                    <td>{{ $investment->start_date }}</td>
                                    <td>{{ $investment->end_date }}</td>
                                    <td>{{ $investment->monthly_rate }}</td>
                                    <td>
                                        @if($investment->status === 'active')
                                            <span class="text-success">Active</span>
                                        @elseif($investment->status === 'pending')
                                            <span class="text-warning">Pending</span>
                                        @elseif($investment->status === 'completed')
                                            <span class="text-info">Completed</span>
                                        @elseif($investment->status === 'reject')
                                            <span class="text-danger">Reject</span>
                                        @else
                                            <span class="text-danger">Stopped</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($investment->status === 'active' or $investment->status === 'completed')
                                        <form action="{{ route('SingleInvesetmentOverview') }}" method="post">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $investment->id }}">
                                            <button type="submit" class="btn btn-info btn-sm d-inline-flex align-items-center">
                                                Details
                                                <svg class="icon icon-xxs ms-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                    fill="currentColor">
                                                    <path clip-rule="evenodd" fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z"></path>
                                                </svg>
                                            </button>
                                        </form>
                                        @else
                                            
                                        @endif
                                        
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card-footer border-0 d-flex flex-column flex-lg-row align-items-center justify-content-between">
        <nav aria-label="Page navigation" class="volt-pagination">
            {{ $allInvestments->links() }}
        </nav>
    </div>

@endsection