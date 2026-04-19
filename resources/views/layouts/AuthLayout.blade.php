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
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Momo+Signature&display=swap" rel="stylesheet">
    <style>
        .momo-signature-regular {
            font-family: "Momo Signature", cursive;
            font-weight: 400;
            font-style: normal;
        }
    </style>
</head>

<body>
    @yield('main')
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