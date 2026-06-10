<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <!-- Primary Meta Tags -->
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link type="text/css" href="{{ asset('app/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <link type="text/css" href="{{ asset('app/vendor/notyf/notyf.min.css') }}" rel="stylesheet">
    <link type="text/css" href="{{ asset('app/css/volt.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Momo+Signature&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    @yield('style')
    <style>
        .momo-signature-regular {
            font-family: "Momo Signature", cursive;
            font-weight: 400;
            font-style: normal;
        }

        /* Separate the page items */
        .volt-pagination .page-item {
            margin: 0 4px;
            /* Adjust this value for more/less separation */
        }

        /* Style the links into rounded squares/circles */
        .volt-pagination .page-link {
            border-radius: 6px !important;
            border: 1px solid #e2e8f0;
            color: #4a5568;
            padding: 8px 14px;
            transition: all 0.2s ease;
        }

        /* Active state (Volt primary color) */
        .volt-pagination .page-item.active .page-link {
            background-color: #1F2937;
            /* Volt dark theme primary */
            border-color: #1F2937;
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Hover effect */
        .volt-pagination .page-link:hover {
            background-color: #f8f9fa;
            color: #1F2937;
        }



        /* Premium Solid Gold Button */
        .btn-premium-gold {
            background-color: #D28C00;
            color: #2A1600 !important;
            /* Deep espresso text */
            border: 1px solid rgba(255, 255, 255, 0.3);
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(210, 140, 0, 0.35);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-premium-gold:hover,
        .btn-premium-gold:focus {
            background-color: #BF7E00;
            /* Slightly deeper on hover */
            color: #1A0D00 !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(210, 140, 0, 0.55);
            border-color: rgba(255, 255, 255, 0.4);
        }

        .btn-premium-gold:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(210, 140, 0, 0.3);
        }

        /* Optional: Adds the same metallic shine sweep on hover to the button */
        .btn-premium-gold::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.3) 50%, rgba(255, 255, 255, 0) 100%);
            transform: skewX(-20deg);
            transition: all 0.5s;
        }

        .btn-premium-gold:hover::after {
            animation: btn-shine 1.5s ease-out;
        }

        @keyframes btn-shine {
            0% {
                left: -100%;
            }

            100% {
                left: 200%;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-dark navbar-theme-primary px-4 col-12 d-lg-none">
        <a class="navbar-brand me-lg-5" href="#">
            <img class="navbar-brand-dark" src="{{ asset('app/assets/img/brand/light.png') }}" alt="Volt logo" />
            <img class="navbar-brand-light" src="{{ asset('app/assets/img/brand/dark.png') }}" alt="Volt logo" />
        </a>
        <div class="d-flex align-items-center">
            <button class="navbar-toggler d-lg-none collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <nav id="sidebarMenu" class="sidebar d-lg-block bg-gray-800 text-white collapse" data-simplebar>
        <div class="sidebar-inner px-4 pt-3">
            <div
                class="user-card d-flex d-md-none align-items-center justify-content-between justify-content-md-center pb-4">
                <div class="d-flex align-items-center">
                    <div class="avatar-lg me-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random"
                            class="card-img-top rounded-circle border-white" alt="{{ auth()->user()->name }}">
                    </div>
                    <div class="d-block">
                        <h2 class="h5 mb-3">Hi, {{ auth()->user()->name }}</h2>
                        <a href="{{ route('logout') }}"
                            class="btn btn-secondary btn-sm d-inline-flex align-items-center">
                            <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            Sign Out
                        </a>
                    </div>
                </div>
                <div class="collapse-close d-md-none">
                    <a href="#sidebarMenu" data-bs-toggle="collapse" data-bs-target="#sidebarMenu"
                        aria-controls="sidebarMenu" aria-expanded="true" aria-label="Toggle navigation">
                        <svg class="icon icon-xs" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </a>
                </div>
            </div>
            <ul class="nav flex-column pt-3 pt-md-0">
                <li class="nav-item">
                    <a href="#" class="nav-link d-flex align-items-center">
                        <span class="sidebar-icon">
                            <img src="{{ asset('app/assets/img/brand/dark.png') }}" height="40" width="40"
                                alt="Volt Logo">
                        </span>
                        <span class="mt-1 ms-1 sidebar-text momo-signature-regular">Kesariya Gold</span>
                    </a>
                </li>
                <li role="separator" class="dropdown-divider mt-4 mb-3 border-gray-700"></li>
                <li class="nav-item {{ request()->routeIs('Admin.AdminDashboard') ? 'active' : '' }}">
                    <a href="{{ route('Admin.AdminDashboard') }}" class="nav-link">
                        <span class="">
                            <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                                <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
                            </svg>
                        </span>
                        <span class="">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <span class="nav-link  collapsed  d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#submenu-bookings">
                        <span>
                            <span class="sidebar-icon">
                                <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M18 5.25a2.25 2.25 0 0 0-2.012-2.238A2.25 2.25 0 0 0 13.75 1h-1.5a2.25 2.25 0 0 0-2.238 2.012c-.875.092-1.6.686-1.884 1.488H11A2.5 2.5 0 0 1 13.5 7v7h2.25A2.25 2.25 0 0 0 18 11.75v-6.5ZM12.25 2.5a.75.75 0 0 0-.75.75v.25h3v-.25a.75.75 0 0 0-.75-.75h-1.5Z">
                                    </path>
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M3 6a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H3Zm6.874 4.166a.75.75 0 1 0-1.248-.832l-2.493 3.739-.853-.853a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.154-.114l3-4.5Z">
                                    </path>
                                </svg>
                            </span>
                            <span class="sidebar-text">Gold Bookings</span>
                        </span>
                        <span class="link-arrow">
                            <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </span>
                    </span>
                    <div class="multi-level collapse " role="list" id="submenu-bookings" aria-expanded="false">
                        <ul class="flex-column nav">
                            <li
                                class="nav-item {{ request()->routeIs('Admin.AdminDisplayPendingBookings') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminDisplayPendingBookings') }}">
                                    <span class="sidebar-text">Pending Bookings</span>
                                </a>
                            </li>
                            <li
                                class="nav-item {{ request()->routeIs('Admin.AdminDisplayAllBookings') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminDisplayAllBookings') }}">
                                    <span class="sidebar-text">All Bookings</span>
                                </a>
                            </li>
                            <li
                                class="nav-item {{ request()->routeIs('Admin.AdminCreateNewBooking') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminCreateNewBooking') }}">
                                    <span class="sidebar-text">New Booking</span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('Admin.AdminBookingUpgrade') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminBookingUpgrade') }}">
                                    <span class="sidebar-text">Booking Upgrade</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <span class="nav-link  collapsed  d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#submenu-investments">
                        <span>
                            <span class="sidebar-icon">
                                <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M18 5.25a2.25 2.25 0 0 0-2.012-2.238A2.25 2.25 0 0 0 13.75 1h-1.5a2.25 2.25 0 0 0-2.238 2.012c-.875.092-1.6.686-1.884 1.488H11A2.5 2.5 0 0 1 13.5 7v7h2.25A2.25 2.25 0 0 0 18 11.75v-6.5ZM12.25 2.5a.75.75 0 0 0-.75.75v.25h3v-.25a.75.75 0 0 0-.75-.75h-1.5Z">
                                    </path>
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M3 6a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H3Zm6.874 4.166a.75.75 0 1 0-1.248-.832l-2.493 3.739-.853-.853a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.154-.114l3-4.5Z">
                                    </path>
                                </svg>
                            </span>
                            <span class="sidebar-text">Investments</span>
                        </span>
                        <span class="link-arrow">
                            <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </span>
                    </span>
                    <div class="multi-level collapse " role="list" id="submenu-investments" aria-expanded="false">
                        <ul class="flex-column nav">
                            <li
                                class="nav-item {{ request()->routeIs('Admin.AdminPendingInvestments') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminPendingInvestments') }}">
                                    <span class="sidebar-text">Pending Investments</span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('Admin.AdminAllInvestments') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminAllInvestments') }}">
                                    <span class="sidebar-text">All Investments</span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('Admin.AdminNewInvestment') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminNewInvestment') }}">
                                    <span class="sidebar-text">New Investment</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <span class="nav-link  collapsed  d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#submenu-settlements">
                        <span>
                            <span class="sidebar-icon">
                                <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M1 4a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V4Zm12 4a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM4 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm13-1a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM1.75 14.5a.75.75 0 0 0 0 1.5c4.417 0 8.693.603 12.749 1.73 1.111.309 2.251-.512 2.251-1.696v-.784a.75.75 0 0 0-1.5 0v.784a.272.272 0 0 1-.35.25A49.043 49.043 0 0 0 1.75 14.5Z">
                                    </path>
                                </svg>
                            </span>
                            <span class="sidebar-text">Settlements</span>
                        </span>
                        <span class="link-arrow">
                            <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </span>
                    </span>
                    <div class="multi-level collapse " role="list" id="submenu-settlements" aria-expanded="false">
                        <ul class="flex-column nav">
                            <li class="nav-item {{ request()->routeIs('Admin.AdminWithdrawProcess') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminWithdrawProcess') }}">
                                    <span class="sidebar-text">Settle Wallets</span>
                                </a>
                            </li>
                            <li
                                class="nav-item {{ request()->routeIs('Admin.AdminWithdrawalHistory') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminWithdrawalHistory') }}">
                                    <span class="sidebar-text">Withdrawal History</span>
                                </a>
                            </li>
                            {{-- <li
                                class="nav-item {{ request()->routeIs('Admin.AdminSalarySettlement') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminSalarySettlement') }}">
                                    <span class="sidebar-text">Salary Ledger</span>
                                </a>
                            </li>
                            <li
                                class="nav-item {{ request()->routeIs('Admin.AdminSalarySettlementHistory') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminSalarySettlementHistory') }}">
                                    <span class="sidebar-text">Salary History</span>
                                </a>
                            </li> --}}
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <span class="nav-link  collapsed  d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#submenu-users">
                        <span>
                            <span class="sidebar-icon">
                                <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM6 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM1.49 15.326a.78.78 0 0 1-.358-.442 3 3 0 0 1 4.308-3.516 6.484 6.484 0 0 0-1.905 3.959c-.023.222-.014.442.025.654a4.97 4.97 0 0 1-2.07-.655ZM16.44 15.98a4.97 4.97 0 0 0 2.07-.654.78.78 0 0 0 .357-.442 3 3 0 0 0-4.308-3.517 6.484 6.484 0 0 1 1.907 3.96 2.32 2.32 0 0 1-.026.654ZM18 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM5.304 16.19a.844.844 0 0 1-.277-.71 5 5 0 0 1 9.947 0 .843.843 0 0 1-.277.71A6.975 6.975 0 0 1 10 18a6.974 6.974 0 0 1-4.696-1.81Z">
                                    </path>
                                </svg>
                            </span>
                            <span class="sidebar-text">Users </span>
                        </span>
                        <span class="link-arrow">
                            <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </span>
                    </span>
                    <div class="multi-level collapse " role="list" id="submenu-users" aria-expanded="false">
                        <ul class="flex-column nav">
                            <li class="nav-item {{ request()->routeIs('Admin.AdminGetAllUSers') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminGetAllUSers') }}">
                                    <span class="sidebar-text">All Users</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <span class="nav-link  collapsed  d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#submenu-legecy">
                        <span>
                            <span class="sidebar-icon">
                                <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M8 1a.75.75 0 0 1 .75.75V6h-1.5V1.75A.75.75 0 0 1 8 1Zm-.75 5v3.296l-.943-1.048a.75.75 0 1 0-1.114 1.004l2.25 2.5a.75.75 0 0 0 1.114 0l2.25-2.5a.75.75 0 0 0-1.114-1.004L8.75 9.296V6h2A2.25 2.25 0 0 1 13 8.25v4.5A2.25 2.25 0 0 1 10.75 15h-5.5A2.25 2.25 0 0 1 3 12.75v-4.5A2.25 2.25 0 0 1 5.25 6h2ZM7 16.75v-.25h3.75a3.75 3.75 0 0 0 3.75-3.75V10h.25A2.25 2.25 0 0 1 17 12.25v4.5A2.25 2.25 0 0 1 14.75 19h-5.5A2.25 2.25 0 0 1 7 16.75Z">
                                    </path>
                                </svg>
                            </span>
                            <span class="sidebar-text">Legacy Import </span>
                        </span>
                        <span class="link-arrow">
                            <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </span>
                    </span>
                    <div class="multi-level collapse " role="list" id="submenu-legecy" aria-expanded="false">
                        <ul class="flex-column nav">
                            {{-- <li class="nav-item ">
                                <a class="nav-link" href="#">
                                    <span class="sidebar-text">Booking Creation</span>
                                </a>
                            </li> --}}
                            <li
                                class="nav-item {{ request()->routeIs('Admin.AdminLagacyInvestment') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminLagacyInvestment') }}">
                                    <span class="sidebar-text">Investment Creation</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <span class="nav-link  collapsed  d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#submenu-notices">
                        <span>
                            <span class="sidebar-icon">
                                <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.92 3.845a19.362 19.362 0 0 1-6.3 1.98C6.765 5.942 5.89 6 5 6a4 4 0 0 0-.504 7.969 15.97 15.97 0 0 0 1.271 3.34c.397.771 1.342 1 2.05.59l.867-.5c.726-.419.94-1.32.588-2.02-.166-.331-.315-.666-.448-1.004 1.8.357 3.511.963 5.096 1.78A17.964 17.964 0 0 0 15 10c0-2.162-.381-4.235-1.08-6.155ZM15.243 3.097A19.456 19.456 0 0 1 16.5 10c0 2.43-.445 4.758-1.257 6.904l-.03.077a.75.75 0 0 0 1.401.537 20.903 20.903 0 0 0 1.312-5.745 2 2 0 0 0 0-3.546 20.902 20.902 0 0 0-1.312-5.745.75.75 0 0 0-1.4.537l.029.078Z"></path>
                                </svg>
                            </span>
                            <span class="sidebar-text">Notices </span>
                        </span>
                        <span class="link-arrow">
                            <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </span>
                    </span>
                    <div class="multi-level collapse " role="list" id="submenu-notices" aria-expanded="false">
                        <ul class="flex-column nav">
                            <li
                                class="nav-item {{ request()->routeIs('Admin.AdminNewNoticeCreateForm') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminNewNoticeCreateForm') }}">
                                    <span class="sidebar-text">New Notice</span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('Admin.AdminAllNotices') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminAllNotices') }}">
                                    <span class="sidebar-text">All Notices</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <span class="nav-link  collapsed  d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#submenu-reports">
                        <span>
                            <span class="sidebar-icon">
                                <svg width="20" height="20" data-slot="icon" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"></path>
                                </svg>

                            </span>
                            <span class="sidebar-text">Reports </span>
                        </span>
                        <span class="link-arrow">
                            <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </span>
                    </span>
                    <div class="multi-level collapse " role="list" id="submenu-reports" aria-expanded="false">
                        <ul class="flex-column nav">
                            <li
                                class="nav-item {{ request()->routeIs('Admin.AdminLeaderIndex') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('Admin.AdminLeaderIndex') }}">
                                    <span class="sidebar-text">Leader Wise Report</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ request()->routeIs('Admin.AdminNetworkPayout') ? 'active' : '' }}">
                    <a href="{{ route('Admin.AdminNetworkPayout') }}" class="nav-link">
                        <span class="">
                            <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                                <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
                            </svg>
                        </span>
                        <span class="">Network Payout</span>
                    </a>
                </li>
                <li role="separator" class="dropdown-divider mt-4 mb-3 border-gray-700"></li>
                <li class="nav-item">
                    <a href="#"
                        class="btn btn-secondary d-flex align-items-center justify-content-center btn-upgrade-pro">
                        <span class="sidebar-icon d-inline-flex align-items-center justify-content-center">
                            <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path clip-rule="evenodd" fill-rule="evenodd"
                                    d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0ZM8.94 6.94a.75.75 0 1 1-1.061-1.061 3 3 0 1 1 2.871 5.026v.345a.75.75 0 0 1-1.5 0v-.5c0-.72.57-1.172 1.081-1.287A1.5 1.5 0 1 0 8.94 6.94ZM10 15a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z">
                                </path>
                            </svg>
                        </span>
                        <span>Quick Support</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <main class="content d-flex flex-column min-vh-100">

        <nav class="navbar navbar-top navbar-expand navbar-dashboard navbar-dark ps-0 pe-2 pb-0">
            <div class="container-fluid px-0">
                <div class="d-flex justify-content-between w-100" id="navbarSupportedContent">
                    <div class="d-flex align-items-center">
                        <!-- Search form -->
                        <form class="navbar-search form-inline" id="navbar-search-main">
                            <div class="input-group input-group-merge search-bar">
                                <span class="input-group-text" id="topbar-addon">
                                    <svg class="icon icon-xs" x-description="Heroicon name: solid/search"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                        aria-hidden="true">
                                        <path fill-rule="evenodd"
                                            d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </span>
                                <input type="text" class="form-control" id="topbarInputIconLeft" placeholder="Search"
                                    aria-label="Search" aria-describedby="topbar-addon">
                            </div>
                        </form>
                        <!-- / Search form -->
                    </div>
                    <!-- Navbar links -->
                    <ul class="navbar-nav align-items-center">
                        <li class="nav-item dropdown ms-lg-3">
                            <a class="nav-link dropdown-toggle pt-1 px-0" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="media d-flex align-items-center">
                                    <img class="avatar rounded-circle" alt="{{ auth()->user()->name }}"
                                        src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random">

                                    <div class="media-body ms-2 text-dark align-items-center d-none d-lg-block">
                                        <span
                                            class="mb-0 font-small fw-bold text-gray-900">{{ auth()->user()->name }}</span>
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-menu dashboard-dropdown dropdown-menu-end mt-2 py-1">
                                <a class="dropdown-item d-flex align-items-center" href="{{ route('SettingsManage') }}">
                                    <svg class="dropdown-icon text-gray-400 me-2" fill="currentColor"
                                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    Settings
                                </a>
                                <div role="separator" class="dropdown-divider my-1"></div>
                                <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}">
                                    <svg class="dropdown-icon text-danger me-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                        </path>
                                    </svg>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="py-4">
        </div>

        @yield('content')

        <footer class="bg-white rounded shadow p-3 mb-4 mt-auto">
            <div class="row align-items-center">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between small">
                    <div class="text-muted mb-2 mb-md-0">
                        &copy; {{ date('Y') }} Kesariya Gold. All rights reserved.
                    </div>
                    <div class="text-muted">
                        Engineered by <a href="https://codespare.in" target="_blank"
                            class="text-decoration-none fw-bold text-dark">Codespare.in</a>
                        <span class="mx-1">&middot;</span>
                        <span
                            class="badge bg-gray-200 text-gray-800 border d-inline-flex align-items-center px-2 py-1 shadow-sm">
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
        </footer>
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

    <script src="{{ asset('app/vendor/@popperjs/core/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('app/vendor/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('app/vendor/onscreen/dist/on-screen.umd.min.js') }}"></script>
    <script src="{{ asset('app/vendor/nouislider/distribute/nouislider.min.js') }}"></script>
    <script src="{{ asset('app/vendor/smooth-scroll/dist/smooth-scroll.polyfills.min.js') }}"></script>
    <script src="{{ asset('app/vendor/chartist/dist/chartist.min.js') }}"></script>
    <script src="{{ asset('app/vendor/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js') }}"></script>
    <script src="{{ asset('app/vendor/vanillajs-datepicker/dist/js/datepicker.min.js') }}"></script>
    <script src="{{ asset('app/vendor/sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.27.0/moment.min.js"></script>
    <script src="{{ asset('app/vendor/vanillajs-datepicker/dist/js/datepicker.min.js') }}"></script>
    <script src="{{ asset('app/vendor/notyf/notyf.min.js') }}"></script>
    <script src="{{ asset('app/vendor/simplebar/dist/simplebar.min.js') }}"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="{{ asset('app/assets/js/volt.js') }}"></script>

</body>

</html>