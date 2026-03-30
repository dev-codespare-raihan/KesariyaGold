@extends('layouts.AuthLayout')
@section('title')
    Kesariya - Register
@endsection
@section('main')
    <main>
        <!-- Section -->
        <section class="min-vh-100 d-flex align-items-center justify-content-center py-4"
            style="background: linear-gradient(135deg, #FFAB4C 0%, #FFF8E1 100%);">
            <div class="container">
                <p class="text-center">
                    <a href="#" class="d-flex align-items-center justify-content-center">
                        <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                        Back to homepage
                    </a>
                </p>
                <div class="row justify-content-center form-bg-image" data-background-lg="">
                    <div class="col-12 d-flex align-items-center justify-content-center">
                        <div class="bg-white shadow border-0 rounded border-light p-4 p-lg-5 w-100 fmxw-500">
                            <div class="text-center mb-4">
                                <span class="sidebar-icon">
                                    <img src="{{ asset('app/assets/img/brand/dark.png') }}" height="60" width="60   "
                                        alt="Volt Logo">
                                </span>
                                <h3 class="mt-1 ms-1 sidebar-text momo-signature-regular">Kesariya Gold</h3>
                            </div>
                            <div class="text-center text-md-center mb-4 mt-md-0">
                                <h3 class="mb-0 h5">Become a Member</h3>
                            </div>
                            @if ($errors->any())
                                <div>
                                    <ul class="text-danger">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <form action="{{ route('store_user') }}" class="mt-4" method="post">
                                @csrf
                                <!-- Form -->
                                <div class="form-group mb-4">
                                    <label for="name">Full Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="basic-addon1">
                                            <svg class="icon icon-xs text-gray-600" fill="currentColor" viewBox="0 0 20 20"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path clip-rule="evenodd" fill-rule="evenodd"
                                                    d="M11.89 4.111a5.5 5.5 0 1 0 0 7.778.75.75 0 1 1 1.06 1.061A7 7 0 1 1 15 8a2.5 2.5 0 0 1-4.083 1.935A3.5 3.5 0 1 1 11.5 8a1 1 0 0 0 2 0 5.48 5.48 0 0 0-1.61-3.889ZM10 8a2 2 0 1 0-4 0 2 2 0 0 0 4 0Z">
                                                </path>
                                            </svg>
                                        </span>
                                        <input type="text" class="form-control" placeholder="John Doe" name="name" id="name"
                                            autofocus>
                                    </div>
                                </div>
                                <!-- End of Form -->
                                <!-- Form -->
                                <div class="form-group mb-4">
                                    <label for="email">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="basic-addon1">
                                            <svg class="icon icon-xs text-gray-600" fill="currentColor" viewBox="0 0 20 20"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z">
                                                </path>
                                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                            </svg>
                                        </span>
                                        <input type="email" class="form-control" name="email"
                                            placeholder="example@company.com" id="email">
                                    </div>
                                </div>
                                <!-- End of Form -->
                                <!-- Form -->
                                <div class="form-group mb-4">
                                    <label for="mobile">Mobile Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="basic-addon1">
                                            <svg class="icon icon-xs text-gray-600" fill="currentColor" viewBox="0 0 20 20"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M8 16.25a.75.75 0 0 1 .75-.75h2.5a.75.75 0 0 1 0 1.5h-2.5a.75.75 0 0 1-.75-.75Z">
                                                </path>
                                                <path clip-rule="evenodd" fill-rule="evenodd"
                                                    d="M4 4a3 3 0 0 1 3-3h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V4Zm4-1.5v.75c0 .414.336.75.75.75h2.5a.75.75 0 0 0 .75-.75V2.5h1A1.5 1.5 0 0 1 14.5 4v12a1.5 1.5 0 0 1-1.5 1.5H7A1.5 1.5 0 0 1 5.5 16V4A1.5 1.5 0 0 1 7 2.5h1Z">
                                                </path>
                                            </svg>
                                        </span>
                                        <input type="mobile" class="form-control" name="mobile" placeholder="123-456-7890"
                                            id="mobile">
                                    </div>
                                </div>
                                <!-- End of Form -->
                                <!-- Form -->
                                <div class="form-group mb-4">
                                    <label for="password">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="basic-addon2">
                                            <svg class="icon icon-xs text-gray-600" fill="currentColor" viewBox="0 0 20 20"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd"
                                                    d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </span>
                                        <input type="password" placeholder="Password" name="password" class="form-control"
                                            id="password">
                                    </div>
                                </div>
                                <!-- End of Form -->
                                <!-- Form -->
                                @if ($sponsor)
                                    <div class="form-group mb-4">
                                        <label for="ref_code">Referral Code - <span class="text-danger">Sponsor By
                                                {{ $sponsor->name }}</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text" id="basic-addon1">
                                                <svg class="icon icon-xs text-gray-600" fill="currentColor" viewBox="0 0 20 20"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                                        d="M11.89 4.111a5.5 5.5 0 1 0 0 7.778.75.75 0 1 1 1.06 1.061A7 7 0 1 1 15 8a2.5 2.5 0 0 1-4.083 1.935A3.5 3.5 0 1 1 11.5 8a1 1 0 0 0 2 0 5.48 5.48 0 0 0-1.61-3.889ZM10 8a2 2 0 1 0-4 0 2 2 0 0 0 4 0Z">
                                                    </path>
                                                </svg>
                                            </span>
                                            <input type="text" class="form-control" name="ref_code" id="ref_code"
                                                value="{{ $sponsor->referral_code }}" readonly>
                                        </div>
                                    </div>
                                    <!-- End of Form -->
                                @else
                                    <div class="form-group mb-4">
                                        <label for="ref_code">Referral Code </label>
                                        <div class="input-group">
                                            <span class="input-group-text" id="basic-addon1">
                                                <svg class="icon icon-xs text-gray-600" fill="currentColor" viewBox="0 0 20 20"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                                        d="M11.89 4.111a5.5 5.5 0 1 0 0 7.778.75.75 0 1 1 1.06 1.061A7 7 0 1 1 15 8a2.5 2.5 0 0 1-4.083 1.935A3.5 3.5 0 1 1 11.5 8a1 1 0 0 0 2 0 5.48 5.48 0 0 0-1.61-3.889ZM10 8a2 2 0 1 0-4 0 2 2 0 0 0 4 0Z">
                                                    </path>
                                                </svg>
                                            </span>
                                            <input type="text" class="form-control" name="ref_code" id="ref_code">
                                        </div>
                                    </div>
                                @endif

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-info">Sign up</button>
                                </div>
                            </form>
                            <div class="d-flex justify-content-center align-items-center mt-4">
                                <span class="fw-normal">
                                    Already have an account?
                                    <a href="{{ route('display_login_page') }}" class="fw-bold">Login here</a>
                                </span>
                            </div>
                            <span class="badge bg-gray-200 text-gray-800 border d-inline-flex align-items-center px-2 py-1 shadow-sm mt-3">
                                <svg class="icon icon-xxs me-1 text-success" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                Version {{ $appVersion }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Notification code --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const notyf = new Notyf({
                position: { x: 'right', y: 'top' },
                types: [
                    {
                        type: 'info',
                        background: '#0948B3',
                        icon: { className: 'fas fa-info-circle', tagName: 'span', color: '#fff' }
                    },
                    {
                        type: 'warning',
                        background: '#e67e22',
                        icon: { className: 'fas fa-exclamation-triangle', tagName: 'span', color: '#fff' }
                    }
                ]
            });

            @if (session('notify'))
                const notifyData = @json(session('notify'));

                // Dynamically call notyf.success(), notyf.error(), etc.
                notyf.open({
                    type: notifyData.type,
                    message: notifyData.message
                });
            @endif
            });
    </script>
@endsection