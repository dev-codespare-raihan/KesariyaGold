@extends('layouts.Dashboard')
@section('title')
    Kesariya - Create Investment
@endsection
@section('content')
    <div class="d-flex justify-content-between w-100 flex-wrap mb-3">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4">Create New Investments</h1>
            <p class="mb-0">Dozens of reusable components built to provide buttons, alerts, popovers, and more.</p>
        </div>
    </div>
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow components-section">
                <div class="card-body">
                    <form action="{{ route('StoreInvestment') }}" method="post">
                        @csrf
                        <div class="row">
                            @if ($errors->any())
                                <div>
                                    <ul class="text-danger">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="col-lg-6 col-sm-6">
                                <!-- Form -->
                                <div class="mb-4">
                                    <label for="amount">Amount</label>
                                    <input type="number" class="form-control" id="amount" name="amount" step="0.01" min="0"
                                        aria-describedby="amount">
                                    <small id="amount" class="form-text text-muted">Enter the amount you want to invest in
                                        Kesariya Gold.</small>
                                </div>
                                <!-- End of Form -->
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <!-- Form -->
                                <div class="mb-4">
                                    <label for="tranx_id">Transaction ID </label>
                                    <input type="text" class="form-control" id="tranx_id" name="tranx_id" aria-describedby="tranx_id">
                                    <small id="tranx_id" class="form-text text-muted">Please share the transction ID to
                                        Validate your Transction.</small>
                                </div>
                                <!-- End of Form -->
                            </div>
                        </div>
                        <div class="">
                            <button type="submit" class="btn btn-gray-800">Create New Investment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection