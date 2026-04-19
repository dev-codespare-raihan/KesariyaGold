@extends('layouts.AuthLayout')
@section('title')
    Kesariya - Forgot Password
@endsection
@section('main')
    <main>
    <section class="vh-lg-100 mt-5 mt-lg-0 bg-soft d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center form-bg-image">
                <div class="col-12 d-flex align-items-center justify-content-center">
                    <div class="bg-white shadow border-0 rounded p-4 p-lg-5 w-100 fmxw-500">
                        <div class="text-center mb-4">
                                <span class="sidebar-icon">
                                    <img src="{{ asset('app/assets/img/brand/dark.png') }}" height="60" width="60   "
                                        alt="Volt Logo">
                                </span>
                                <h3 class="mt-1 ms-1 sidebar-text momo-signature-regular">Kesariya Gold</h3>
                            </div>
                        <div class="text-center text-md-center mb-4 mt-md-0">
                            <h1 class="mb-0 h3">Create New Password</h1>
                            <p class="text-muted">Your new password must be different from previous used passwords.</p>
                        </div>
                        
                        <form method="POST" action="{{ route('reset') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">

                            <div class="form-group mb-4">
                                <label for="email" class="fw-bold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ $email ?? old('email') }}" required readonly>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label for="password" class="fw-bold">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Min. 6 characters" required>
                                </div>
                                @error('password')
                                    <div class="text-danger small mt-1 fw-bold">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="password_confirmation" class="fw-bold">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm your new password" required>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-info fw-bolder shadow-sm">
                                    <i class="fas fa-check-circle me-2"></i> Reset Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection