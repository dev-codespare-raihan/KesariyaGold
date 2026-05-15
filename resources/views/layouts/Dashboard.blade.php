<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>@yield('title', 'Kesariya - Premium FinTech Platform')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('app/assets/img/Kesariya/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('app/assets/img/Kesariya/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('app/assets/img/Kesariya/favicon-16x16.png') }}">
    <link rel="shortcut icon" href="{{ asset('app/assets/img/Kesariya/favicon.ico') }}">

    <meta name="title" content="@yield('title', 'Kesariya - Premium FinTech Platform')">
    <meta name="description"
        content="@yield('meta_description', 'Track your network growth, manage investments, and monitor your 60:40 salary achievements with Kesariya.')">
    <meta name="keywords"
        content="@yield('meta_keywords', 'fintech, network marketing, investments, MLM, financial growth, Kesariya')">
    <meta name="author" content="Kesariya">
    <link rel="canonical" href="@yield('canonical_url', request()->url())">

    <meta property="og:type" content="website">
    <meta property="og:url" content="@yield('og_url', request()->url())">
    <meta property="og:title" content="@yield('title', 'Kesariya - Premium FinTech Platform')">
    <meta property="og:description"
        content="@yield('meta_description', 'Track your network growth, manage investments, and monitor your 60:40 salary achievements with Kesariya.')">
    <meta property="og:image" content="@yield('og_image', asset('app/assets/img/brand/light.png'))">

    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="@yield('og_url', request()->url())">
    <meta property="twitter:title" content="@yield('title', 'Kesariya - Premium FinTech Platform')">
    <meta property="twitter:description"
        content="@yield('meta_description', 'Track your network growth, manage investments, and monitor your 60:40 salary achievements with Kesariya.')">
    <meta property="twitter:image" content="@yield('og_image', asset('app/assets/img/brand/light.png'))">

    <link type="text/css" href="{{ asset('app/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <link type="text/css" href="{{ asset('app/vendor/notyf/notyf.min.css') }}" rel="stylesheet">
    <link type="text/css" href="{{ asset('app/css/volt.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Momo+Signature&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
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

        /* Deep Executive Navy for backgrounds */
        .bg-navy {
            background-color: #010048 !important;
            /* A deep, rich sapphire navy */
        }

        /* Sophisticated Solid Gold for text */
        .text-gold {
            color: #D4AF37 !important;
            /* "Metallic Gold" hex - more refined than bright yellow */
        }

        /* Bright Gold for high-contrast accents (buttons/links) */
        .text-gold-bright {
            color: #FFD700 !important;
            /* Standard "Gold" - best for readability on dark navy */
        }

        .sidebar .nav-item.active>.nav-link {
            color: #111827;
            background-color: #f3c78e;
        }

        .premium-dashboard-bg {
            /* Your base texture image */
            background-image: url('your-texture-image.png');

            /* The "Golden Touch" Overlay */
            background-color: #010048;
            /* Your Navy base */
            background-blend-mode: overlay;

            /* Adds a subtle golden shimmer across the texture */
            background: linear-gradient(135deg,
                    rgba(212, 175, 55, 0.1) 0%,
                    /* Subtle Metallic Gold */
                    rgba(255, 215, 0, 0.05) 50%,
                    /* Soft Bright Gold */
                    transparent 100%);
        }

        .bg-gold-dash-light {
            /* A very subtle warm off-white base */
            background-color: #fdfcf9;

            /* Layer 1: The center spotlight effect (vignette)
       Layer 2: Inline SVG for perfect, crisp hollow circles 
    */
            background-image:
                radial-gradient(circle at center, transparent 20%, rgba(212, 175, 55, 0.08) 100%),
                url("data:image/svg+xml,%3Csvg width='22' height='22' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='11' cy='11' r='1.5' fill='none' stroke='%23d4af37' stroke-width='0.8' stroke-opacity='0.25'/%3E%3C/svg%3E");

            /* Ensures the pattern tiles perfectly and the vignette stretches to the screen */
            background-size: 100% 100%, 22px 22px;
            background-position: center center, 0 0;
            background-attachment: fixed;
        }

        .card-luminous {
            background-color: #010048;
            border: 1px solid rgba(255, 215, 0, 0.15);
            border-radius: 16px;

            /* A subtle golden ambient glow */
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-luminous:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.4);
        }

        /* Enhanced Luminous Card */
        .card-luminous-v2 {
            background-color: #010048;
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 16px;
            position: relative;
            overflow: hidden;
            /* Clips the background watermark */
            transition: all 0.3s ease;
        }

        /* The "Gold Watermark" - A subtle icon in the background */
        .card-luminous-v2::after {
            content: '₹';
            /* You can use a FontAwesome icon hex here too */
            position: absolute;
            right: -10px;
            bottom: -20px;
            font-size: 8rem;
            color: rgba(212, 175, 55, 0.05);
            /* Extremely faint */
            font-weight: 900;
            transform: rotate(-15deg);
            pointer-events: none;
        }

        /* Left Accent Bar */
        .card-luminous-v2::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            height: 60%;
            width: 4px;
            background: linear-gradient(to bottom, #D4AF37, #FFD700);
            border-radius: 0 4px 4px 0;
        }

        /* Refined Typography */
        .text-label-gold {
            color: rgba(212, 175, 55, 0.7);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .amount-display {
            background: linear-gradient(180deg, #FFFFFF 0%, #D4AF37 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-family: 'Inter', sans-serif;
            filter: drop-shadow(0px 2px 2px rgba(0, 0, 0, 0.3));
        }

        .status-badge-gold {
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.2);
            color: #FFD700;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-dark navbar-theme-primary bg-navy px-4 col-12 d-lg-none">
        <a class="navbar-brand me-lg-5" href="#">
            <img class="navbar-brand-dark" src="{{ asset('app/assets/img/brand/light.png') }}" alt="Kesariya logo" />
            <img class="navbar-brand-light" src="{{ asset('app/assets/img/brand/dark.png') }}" alt="Kesariya logo" />
        </a>
        <div class="d-flex align-items-center">
            <button class="navbar-toggler d-lg-none collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <nav id="sidebarMenu" class="sidebar d-lg-block bg-navy collapse" data-simplebar>
        <div class="sidebar-inner px-4 pt-3">
            <div
                class="user-card d-flex d-md-none align-items-center justify-content-between justify-content-md-center pb-4">
                <div class="d-flex align-items-center">
                    <div class="avatar-lg me-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random"
                            class="card-img-top rounded-circle border-white" alt="{{ auth()->user()->name }}">
                    </div>
                    <div class="d-block">
                        <h2 class="h5 mb-3 text-white">Hi, {{ auth()->user()->name }}</h2>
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
                    <a href="{{ route('dashboard') }}" class="nav-link d-flex align-items-center">
                        <span class="">
                            <img src="{{ asset('app/assets/img/brand/dark.png') }}" height="40" width="40"
                                alt="Volt Logo">
                        </span>
                        <span class="mt-1 ms-1  momo-signature-regular">Kesariya Gold</span>
                    </a>
                </li>
                <li role="separator" class="dropdown-divider mt-4 mb-3 border-gray-700"></li>
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}" class="nav-link">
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
                <li class="nav-item {{ request()->routeIs('BookingManage') ? 'active' : '' }}">
                    <a href="{{ route('BookingManage') }}" class="nav-link">
                        <span class="">
                            <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path clip-rule="evenodd" fill-rule="evenodd"
                                    d="M10 2c-1.716 0-3.408.106-5.07.31C3.806 2.45 3 3.414 3 4.517V17.25a.75.75 0 0 0 1.075.676L10 15.082l5.925 2.844A.75.75 0 0 0 17 17.25V4.517c0-1.103-.806-2.068-1.93-2.207A41.403 41.403 0 0 0 10 2Z">
                                </path>
                            </svg>
                        </span>
                        <span class="">Gold Booking</span>
                    </a>
                </li>
                <li class="nav-item">
                    <span class="nav-link  collapsed  d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#submenu-pages">
                        <span>
                            <span class="">
                                <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM6 5.75A.75.75 0 0 1 6.75 5h6.5a.75.75 0 0 1 0 1.5h-2.127c.4.5.683 1.096.807 1.75h1.32a.75.75 0 0 1 0 1.5h-1.32a4.003 4.003 0 0 1-3.404 3.216l1.754 1.754a.75.75 0 0 1-1.06 1.06l-3-3a.75.75 0 0 1 .53-1.28H8c1.12 0 2.067-.736 2.386-1.75H6.75a.75.75 0 0 1 0-1.5h3.636A2.501 2.501 0 0 0 8 6.5H6.75A.75.75 0 0 1 6 5.75Z">
                                    </path>
                                </svg>
                            </span>
                            <span class="">Investment</span>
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
                    <div class="multi-level collapse " role="list" id="submenu-pages" aria-expanded="false">
                        <ul class="flex-column nav">
                            <li class="nav-item {{ request()->routeIs('InvestmentOverview') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('InvestmentOverview') }}">
                                    <span class="">Investment Overview</span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('CreateInvestment') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('CreateInvestment') }}">
                                    <span class="">Create Investment</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <span class="nav-link collapsed d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#submenu-referrals">
                        <span>
                            <span class="">
                                <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M13 4.5a2.5 2.5 0 1 1 .702 1.737L6.97 9.604a2.518 2.518 0 0 1 0 .792l6.733 3.367a2.5 2.5 0 1 1-.671 1.341l-6.733-3.367a2.5 2.5 0 1 1 0-3.475l6.733-3.366A2.52 2.52 0 0 1 13 4.5Z">
                                    </path>
                                </svg>
                            </span>
                            <span class="">Referral</span>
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

                    <div class="multi-level collapse" role="list" id="submenu-referrals" aria-expanded="false">
                        <ul class="flex-column nav">
                            <li class="nav-item {{ request()->routeIs('ReferralOverview') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('ReferralOverview') }}">
                                    <span class="">Referral Overview</span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('DownlineMember') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('DownlineMember') }}">
                                    <span class="">Downline Members</span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('LevelIncome') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('LevelIncome') }}">
                                    <span class="">Level Income</span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('MemberView') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('MemberView') }}">
                                    <span class="">Member View</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <span class="nav-link collapsed d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#submenu-salary">
                        <span>
                            <span class="">
                                <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M10 1c-1.828 0-3.623.149-5.371.435a.75.75 0 0 0-.629.74v.387c-.827.157-1.642.345-2.445.564a.75.75 0 0 0-.552.698 5 5 0 0 0 4.503 5.152 6 6 0 0 0 2.946 1.822A6.451 6.451 0 0 1 7.768 13H7.5A1.5 1.5 0 0 0 6 14.5V17h-.75C4.56 17 4 17.56 4 18.25c0 .414.336.75.75.75h10.5a.75.75 0 0 0 .75-.75c0-.69-.56-1.25-1.25-1.25H14v-2.5a1.5 1.5 0 0 0-1.5-1.5h-.268a6.453 6.453 0 0 1-.684-2.202 6 6 0 0 0 2.946-1.822 5 5 0 0 0 4.503-5.152.75.75 0 0 0-.552-.698A31.804 31.804 0 0 0 16 2.562v-.387a.75.75 0 0 0-.629-.74A33.227 33.227 0 0 0 10 1ZM2.525 4.422C3.012 4.3 3.504 4.19 4 4.09V5c0 .74.134 1.448.38 2.103a3.503 3.503 0 0 1-1.855-2.68Zm14.95 0a3.503 3.503 0 0 1-1.854 2.68C15.866 6.449 16 5.74 16 5v-.91c.496.099.988.21 1.475.332Z">
                                    </path>
                                </svg>
                            </span>
                            <span class="">Achhivements</span>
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

                    <div class="multi-level collapse" role="list" id="submenu-salary" aria-expanded="false">
                        <ul class="flex-column nav">
                            <li class="nav-item {{ request()->routeIs('SalaryOverview') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('SalaryOverview') }}">
                                    <span class="">Salary Overview</span>
                                </a>
                            </li>
                            <li class="nav-item {{ request()->routeIs('SalaryContracts') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('SalaryContracts') }}">
                                    <span class="">Salary Contracts</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <span class="nav-link collapsed d-flex justify-content-between align-items-center"
                        data-bs-toggle="collapse" data-bs-target="#submenu-sattlements">
                        <span>
                            <span class="">
                                <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path clip-rule="evenodd" fill-rule="evenodd"
                                        d="M1 4a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V4Zm12 4a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM4 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm13-1a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM1.75 14.5a.75.75 0 0 0 0 1.5c4.417 0 8.693.603 12.749 1.73 1.111.309 2.251-.512 2.251-1.696v-.784a.75.75 0 0 0-1.5 0v.784a.272.272 0 0 1-.35.25A49.043 49.043 0 0 0 1.75 14.5Z">
                                    </path>

                                </svg>
                            </span>
                            <span class="">Settlements</span>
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

                    <div class="multi-level collapse" role="list" id="submenu-sattlements" aria-expanded="false">
                        <ul class="flex-column nav">
                            <li class="nav-item {{ request()->routeIs('ManageWithdrawal') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('ManageWithdrawal') }}">
                                    <span class="">Withdraw Settlements</span>
                                </a>
                            </li>
                            {{-- <li class="nav-item {{ request()->routeIs('ManageSalarySettlements') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('ManageSalarySettlements') }}">
                                    <span class="">Salary Settlements</span>
                                </a>
                            </li> --}}
                        </ul>
                    </div>
                </li>
                <li class="nav-item {{ request()->routeIs('SettingsManage') ? 'active' : '' }}">
                    <a href="{{ route('SettingsManage') }}" class="nav-link">
                        <span class="">
                            <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path clip-rule="evenodd" fill-rule="evenodd"
                                    d="M8.34 1.804A1 1 0 0 1 9.32 1h1.36a1 1 0 0 1 .98.804l.295 1.473c.497.144.971.342 1.416.587l1.25-.834a1 1 0 0 1 1.262.125l.962.962a1 1 0 0 1 .125 1.262l-.834 1.25c.245.445.443.919.587 1.416l1.473.294a1 1 0 0 1 .804.98v1.361a1 1 0 0 1-.804.98l-1.473.295a6.95 6.95 0 0 1-.587 1.416l.834 1.25a1 1 0 0 1-.125 1.262l-.962.962a1 1 0 0 1-1.262.125l-1.25-.834a6.953 6.953 0 0 1-1.416.587l-.294 1.473a1 1 0 0 1-.98.804H9.32a1 1 0 0 1-.98-.804l-.295-1.473a6.957 6.957 0 0 1-1.416-.587l-1.25.834a1 1 0 0 1-1.262-.125l-.962-.962a1 1 0 0 1-.125-1.262l.834-1.25a6.957 6.957 0 0 1-.587-1.416l-1.473-.294A1 1 0 0 1 1 10.68V9.32a1 1 0 0 1 .804-.98l1.473-.295c.144-.497.342-.971.587-1.416l-.834-1.25a1 1 0 0 1 .125-1.262l.962-.962A1 1 0 0 1 5.38 3.03l1.25.834a6.957 6.957 0 0 1 1.416-.587l.294-1.473ZM13 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z">
                                </path>
                            </svg>
                        </span>
                        <span class="">Settings</span>
                    </a>
                </li>

                <li role="separator" class="dropdown-divider mt-4 mb-3 border-gray-700"></li>
                <li class="nav-item">
                    <a href="#"
                        class="btn btn-secondary d-flex align-items-center justify-content-center btn-upgrade-pro">
                        <span class=" d-inline-flex align-items-center justify-content-center">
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

    <main class="content d-flex flex-column min-vh-100 bg-gold-dash-light">

        <nav class="navbar navbar-top navbar-expand navbar-dashboard navbar-dark ps-0 pe-2 pb-0">
            <div class="container-fluid px-0">
                <div class="d-flex justify-content-between w-100" id="navbarSupportedContent">
                    <div class="d-flex align-items-center">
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
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <h5>{{ auth()->user()->referral_code }}</h5>
                                </a>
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

        <footer class="card-luminous-v2 text-white rounded shadow p-3 mb-4 mt-auto">
            <div class="row align-items-center">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between small">
                    <div class="mb-2 mb-md-0">
                        &copy; {{ date('Y') }} Kesariya Gold. All rights reserved.
                    </div>
                    <div class="">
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