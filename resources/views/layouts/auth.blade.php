<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التسجيل')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- أضف هذه في قسم <head> أو نهاية <body> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .auth-box {
            max-width: 400px;
            margin: auto;
            margin-top: 100px;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link
            href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
            rel="stylesheet">
        <link
            href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
            rel="stylesheet">
        <link
            href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
            rel="stylesheet">

        <!-- Icons and Fonts -->
        <link rel="stylesheet" href="{{ asset('css/cs/fontawesome.css') }}">
        <link rel="stylesheet" href="{{ asset('css/cs/icofont.css') }}">
        <link rel="stylesheet" href="{{ asset('css/cs/themify.css') }}">
        <link rel="stylesheet" href="{{ asset('css/cs/flag-icon.css') }}">
        <link rel="stylesheet" href="{{ asset('css/cs/feather-icon.css') }}">

        <!-- Plugins CSS -->
        <link rel="stylesheet" href="{{ asset('css/cs/select2.css') }}">
        <link rel="stylesheet" href="{{ asset('css/cs/owlcarousel.css') }}">
        <link rel="stylesheet" href="{{ asset('css/cs/range-slider.css') }}">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="{{ asset('css/cs/bootstrap.css') }}">

        <!-- App Style -->
        <link rel="stylesheet" href="{{ asset('css/cs/style.css') }}">
        <link id="color" rel="stylesheet" href="{{ asset('css/cs/color-1.css') }}" media="screen">

        <!-- Responsive -->
        <link rel="stylesheet" href="{{ asset('css/cs/responsive.css') }}">
        <!-- Scripts -->
        <script src="{{ asset('js/j/jquery-3.5.1.min.js') }}"></script>

        <!-- feather icon js-->
        <script src="{{ asset('js/j/icons/feather-icon/feather.min.js') }}"></script>
        <script src="{{ asset('js/j/icons/feather-icon/feather-icon.js') }}"></script>

        <!-- Sidebar jquery-->
        <script src="{{ asset('js/j/sidebar-menu.js') }}"></script>
        <script src="{{ asset('js/j/config.js') }}"></script>

        <!-- Bootstrap js-->
        <script src="{{ asset('js/j/bootstrap/popper.min.js') }}"></script>
        <script src="{{ asset('js/j/bootstrap/bootstrap.min.js') }}"></script>

        <!-- Plugins JS start-->
        <script src="{{ asset('js/j/range-slider/ion.rangeSlider.min.js') }}"></script>
        <script src="{{ asset('js/j/range-slider/rangeslider-script.js') }}"></script>
        <script src="{{ asset('js/j/touchspin/vendors.min.js') }}"></script>
        <script src="{{ asset('js/j/touchspin/touchspin.js') }}"></script>
        <script src="{{ asset('js/j/touchspin/input-groups.min.js') }}"></script>
        <script src="{{ asset('js/j/owlcarousel/owl.carousel.js') }}"></script>
        <script src="{{ asset('js/j/select2/select2.full.min.js') }}"></script>
        <script src="{{ asset('js/j/select2/select2-custom.js') }}"></script>
        <script src="{{ asset('js/j/tooltip-init.js') }}"></script>
        <script src="{{ asset('js/j/product-tab.js') }}"></script>
        <script src="{{ asset('js/j/form-wizard/form-wizard-two.js') }}"></script>
        @vite('resources/css/app.css')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body class="bg-light">


    <div class="container">
            @yield('content')

    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
