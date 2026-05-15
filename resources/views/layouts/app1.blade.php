<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'IBB SWEETS')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('logo/sweets.png') }}" type="image/png">
    <meta name="description" content="IBB SWEETS - متجر الحلويات الأفضل في إب">
    <!-- خطوط -->

    <link href="https://fonts.googleapis.com/css?family=Josefin+Sans:300|Dosis:300" rel="stylesheet">
    {{-- <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet"> --}}
    <!-- Bootstrap 5 -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Nucleo -->

    <link href="https://demos.creative-tim.com/argon-dashboard-pro/css/nucleo-icons.css" rel="stylesheet" />

    <link href="https://demos.creative-tim.com/argon-dashboard-pro/css/nucleo-svg.css" rel="stylesheet" />

    <!-- ملفات CSS -->

    <link rel="stylesheet" href="{{ asset('css/soft-design-system.css') }}">
    {{--   <link rel="stylesheet" href="{{ asset('css/style5.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('css/style3.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome (لأيقونات لاحقًا إن لزم) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* تأثير على الأزرار عند التمرير */
        .btn:hover {
            background-color: #007bff;
            /* تغيير اللون عند التمرير */
            color: white;
            transform: scale(1.05);
            /* تكبير الزر قليلاً */
            transition: all 0.3s ease;
            /* إضافة تأثيرات سلسة */
        }

        /* تأثير على صورة المنتج عند التمرير */
        .card-img-top:hover {
            transform: scale(1.1);
            /* تكبير الصورة */
            transition: transform 0.3s ease;
        }

        /* تأثير على عنوان المنتج */
        .card-title:hover {
            color: #007bff;
            /* تغيير اللون */
            text-decoration: underline;
            /* إضافة خط تحت النص */
            transition: all 0.3s ease;
        }

        /* تأثير التدرج عند التمرير */
        /* /* .card:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        } */

        @keyframes cart-bounce {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.2);
            }

            100% {
                transform: scale(1);
            }
        }

        #cart-icon.bounce {
            animation: cart-bounce 0.3s ease;
        }

        .header-2 .page-header {
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .moving-waves {
            animation: waveAnimation 10s linear infinite;
        }

        @keyframes waveAnimation {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-160px);
            }
        }

        .waves {
            height: 120px;
            min-height: 100px;
        }

        h1,
        p {
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.4);
        }

        #slideshow {
            transition: background-image 1s ease-in-out, opacity 1s ease-in-out;
            opacity: 0;
            /* تبدأ الصور بشكل مخفي */
        }

        .fade-out {
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        .fade-in {
            opacity: 1;
            transition: opacity 1s ease-in-out;
        }

        .slideshow-controls {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 10;
        }

        .slideshow-controls button {
            background-color: rgba(0, 0, 0, 0.4);
            color: white;
            border: none;
            padding: 10px 15px;
            font-size: 18px;
            cursor: pointer;
            border-radius: 50%;
        }

        .slideshow-controls button:hover {
            background-color: rgba(0, 0, 0, 0.6);
        }

        .fade-text {
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        .fade-text.show {
            opacity: 1;
        }

        .product-card:hover .product-actions {
            display: flex !important;
        }



        .product-card {
            position: relative;
            width: 250px;
            height: 250px;
        }

        .default-img,
        .hover-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            position: absolute;
            top: 0;
            left: 0;
            transition: opacity 0.3s ease;
        }

        .hover-img {
            opacity: 0;
            z-index: 1;
        }

        .product-card:hover .hover-img {
            opacity: 1;
        }

        .product-card:hover .default-img {
            opacity: 0;
        }

        .product-card:hover .product-actions {
            display: flex !important;
        }



        .product-card {
            position: relative;
            width: 250px;
            height: 250px;
        }

        .default-img,
        .hover-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            position: absolute;
            top: 0;
            left: 0;
            transition: opacity 0.3s ease;
        }

        .hover-img {
            opacity: 0;
            z-index: 1;
        }

        .product-card:hover .hover-img {
            opacity: 1;
        }

        .product-card:hover .default-img {
            opacity: 0;
        }

        .btn-action,
        .magnification {
            transition: none !important;
            transform: none !important;
            box-shadow: none !important;
        }

        .btn-action:hover ion-icon,
        .magnification:hover ion-icon {
            transform: none !important;
            transition: none !important;
        }

        .modals :hover,
        .magnification:hover,
        .btn-action:hover {
            display: block !important;
            opacity: 1 !important;
        }

        .soft-ui-separator {
            height: 4px;
            border-radius: 12px;
            background: #421515;
            box-shadow:
                4px 4px 6px #3d0e0e,
                -4px -4px 6px #ffffff;
            margin: 20px 0;
        }

        .soft-ui-separator2 {
            height: 4px;
            border-radius: 12px;
            background: #ffffff;
            box-shadow:
                4px 4px 6px #a95a01,
                -4px -4px 6px #ffffff;
            margin: 50px 5px;
        }

        .product-image {
            max-height: 400px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
            position: relative;
            top: 0;
            left: 0;
            transition: opacity 0.3s ease;
        }
    </style>
    <!-- CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.16/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- SweetAlert JS -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.16/dist/sweetalert2.all.min.js"></script>
    <!-- JS -->
</head>

<body>
    @include('layouts.low.navbar')
    <header style="height: 150px; background-color: #ffffff;">
        <!-- فارغ -->
    </header>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'نجاح',
                text: '{{ session('success') }}',
                confirmButtonText: 'حسناً'
            });
        </script>
    @endif


    @yield('content')

    @include('layouts.includes.footer')
    {{-- <footer class="text-center py-3">
        جميع الحقوق محفوظة &copy; {{ date('Y') }}
    </footer> --}}

    <!-- jQuery أولاً -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript Resources -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script src="{{ asset('js/jss/core/popper.min.js') }}"></script>

    {{-- <script src="{{ asset('js/jss/core/bootstrap.min.js') }}"></script> --}}

    <script src="{{ asset('js/jss/plugins/perfect-scrollbar.min.js') }}"></script>

    <script src="{{ asset('js/jss/plugins/countup.min.js') }}"></script>

    <script src="{{ asset('js/jss/plugins/rellax.min.js') }}"></script>

    <script src="{{ asset('js/jss/plugins/tilt.min.js') }}"></script>

    <script src="{{ asset('js/jss/plugins/choices.min.js') }}"></script>

    <script src="{{ asset('js/jss/plugins/parallax.min.js') }}"></script>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTTfWur0PDbZWPr7Pmq8K3jiDp0_xUziI"></script>

    <script src="{{ asset('js/jss/soft-design-system.min.js') }}"></script>

    <!-- JS مخصص -->

    <script>
        $(window).scroll(function() {
            let position = $(this).scrollTop();
            $('.nav-menu').toggleClass('costum-navbar', position >= 100);
        });

        $(document).ready(function() {
            $('.nav-button').click(function() {
                $(this).toggleClass('change');
            });
        });
    </script>

    @stack('scripts')
</body>

</html>
