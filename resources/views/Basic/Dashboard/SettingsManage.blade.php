@extends('layouts.Dashboard')

@section('title')
    Kesariya - Account Settings
@endsection

@section('content')
    <div class="d-flex justify-content-between w-100 flex-wrap mb-4">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4">Account Settings</h1>
            <p class="mb-0">Manage your profile information, security credentials, and payout destinations.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-xl-6">
            
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">General Information</h2>
                
                @if(session('success_profile'))
                    <div class="alert alert-success fw-bold text-white">{{ session('success_profile') }}</div>
                @endif

                <form action="{{ route('ManageProfile') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name">Full Name</label>
                        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="email">Email Address</label>
                        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mt-3">
                        <button class="btn btn-gray-800 mt-2 animate-up-2" type="submit">Save Profile</button>
                    </div>
                </form>
            </div>

            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">Change Password</h2>

                @if(session('success_password'))
                    <div class="alert alert-success fw-bold text-white">{{ session('success_password') }}</div>
                @endif

                <form action="{{ route('ManagePassword') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="current_password">Current Password</label>
                        <input class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" type="password" required>
                        @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="password">New Password</label>
                        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" required placeholder="Minimum 6 characters">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation">Confirm New Password</label>
                        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required>
                    </div>

                    <div class="mt-3">
                        <button class="btn btn-primary mt-2 animate-up-2" type="submit">Update Password</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4 d-flex align-items-center">
                    <svg class="icon icon-xs me-2 text-success" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path><path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"></path></svg>
                    Payout Destination
                </h2>
                <p class="small text-muted mb-4">Provide your Bank or Crypto Wallet details to receive automated withdrawals.</p>

                @if(session('success_account'))
                    <div class="alert alert-success fw-bold text-white">{{ session('success_account') }}</div>
                @endif

                <form action="{{ route('ManageAccount') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <h3 class="h6 border-bottom pb-2 mb-3">Bank Details (INR)</h3>
                    
                    <div class="mb-3">
                        <label for="bank_name">Bank Name</label>
                        <input type="text" class="form-control @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name" value="{{ old('bank_name', $user->account->bank_name ?? '') }}">
                        @error('bank_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="account_holder_name">Account Holder Name</label>
                        <input type="text" class="form-control @error('account_holder_name') is-invalid @enderror" id="account_holder_name" name="account_holder_name" value="{{ old('account_holder_name', $user->account->account_holder_name ?? '') }}">
                        @error('account_holder_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label for="account_number">Account Number</label>
                            <input type="text" class="form-control @error('account_number') is-invalid @enderror" id="account_number" name="account_number" value="{{ old('account_number', $user->account->account_number ?? '') }}">
                            @error('account_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="ifsc_code">IFSC Code</label>
                            <input type="text" class="form-control text-uppercase @error('ifsc_code') is-invalid @enderror" id="ifsc_code" name="ifsc_code" value="{{ old('ifsc_code', $user->account->ifsc_code ?? '') }}">
                            @error('ifsc_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <h3 class="h6 border-bottom pb-2 mt-4 mb-3">Crypto Wallet (Optional)</h3>
                    
                    <div class="mb-3">
                        <label for="crypto_wallet_address">USDT (BEP20) Address</label>
                        <input type="text" class="form-control @error('crypto_wallet_address') is-invalid @enderror" id="crypto_wallet_address" name="crypto_wallet_address" value="{{ old('crypto_wallet_address', $user->account->crypto_wallet_address ?? '') }}" placeholder="0x...">
                        @error('crypto_wallet_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mt-4">
                        <button class="btn btn-success mt-2 animate-up-2 w-100" type="submit">Securely Save Payout Details</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection