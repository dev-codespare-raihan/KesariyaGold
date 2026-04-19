@extends('layouts.AuthLayout')
@section('title')
    Kesariya - Forgot Password
@endsection
@section('main')
    <main>
        <section class="vh-lg-100 mt-5 mt-lg-0 bg-soft d-flex align-items-center">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 d-flex align-items-center justify-content-center">
                        <div class="signin-inner my-3 my-lg-0 bg-white shadow border-0 rounded p-4 p-lg-5 w-100 fmxw-500">
                            <div class="text-center mb-4">
                                <span class="sidebar-icon">
                                    <img src="{{ asset('app/assets/img/brand/dark.png') }}" height="60" width="60   "
                                        alt="Volt Logo">
                                </span>
                                <h3 class="mt-1 ms-1 sidebar-text momo-signature-regular">Kesariya Gold</h3>
                            </div>
                            <div class="text-center text-md-center mb-4 mt-md-0">
                                <h1 class="mb-0 h3">Forgot your password?</h1>
                                <p class="text-muted mb-0">No problem. Just let us know your email address and we will email
                                    you a password reset link.</p>
                            </div>

                            <form method="POST" action="{{ route('PasswordResetMail') }}">
                                @csrf

                                <div class="form-group mb-4">
                                    <label for="userid" class="fw-bold">Kesariya ID / Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="basic-addon1">
                                            <i class="fas fa-user text-muted"></i>
                                        </span>
                                        <input type="text" class="form-control @error('userid') is-invalid @enderror"
                                            id="userid" name="userid" value="{{ old('userid') }}"
                                            placeholder="KG123456 or john@example.com" required autofocus>
                                    </div>
                                    @error('userid')
                                        <div class="text-danger small mt-1 fw-bold">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-info fw-bolder shadow-sm">
                                        <i class="fas fa-paper-plane me-2"></i> Email Password Reset Link
                                    </button>
                                </div>
                            </form>

                            <div class="d-flex justify-content-center align-items-center mt-4 border-top pt-3">
                                <span class="fw-normal">
                                    Remembered it?
                                    <a href="{{ route('display_login_page') }}" class="fw-bold text-primary">Back to login</a>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const notyf = new Notyf({
                duration: 5000,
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