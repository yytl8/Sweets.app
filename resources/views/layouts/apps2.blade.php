<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="pixelstrap">

    {{-- <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon"> --}}
    <title>viho - قالب إدارة احترافي</title>
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">


    <!-- Google Fonts -->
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
    {{-- <link id="color" rel="stylesheet" href="{{ asset('css/cs/color-1.css') }}" media="screen"> --}}
    <link id="color" rel="stylesheet" href="{{ asset('assets/css/cs/color-6.css') }}">
    <!-- Responsive -->
    <link rel="stylesheet" href="{{ asset('css/cs/responsive.css') }}">
    <!-- ملف css الافتراضي للون -->

    {{-- <style>
        :root {
          --primary-color: {{ $Color ?? '#380909dd' }};
        }
        </style> --}}

</head>

<body>
    <!-- محمل الصفحة -->
    <div class="loader-wrapper">
        <div class="theme-loader">
            <div class="loader-p"></div>
        </div>
    </div>

    <!-- غلاف الصفحة -->
    <div class="page-wrapper" id="pageWrapper">
        <!-- رأس الصفحة -->
        <div class="page-main-header">
            <div class="main-header-right row m-0">
                <div class="main-header-left">
                    <div class="logo-wrapper"><a href="index.html"><img class="img-fluid"
                                src="../assets/images/logo/logo.png" alt="شعار"></a></div>
                    <div class="dark-logo-wrapper"><a href="index.html"><img class="img-fluid"
                                src="../assets/images/logo/dark-logo.png" alt="شعار داكن"></a></div>
                    <div class="toggle-sidebar"><i class="status_toggle middle" data-feather="align-center"
                            id="sidebar-toggle"></i></div>
                </div>
                <div class="left-menu-header col">
                    <ul>
                        <li>
                            <form class="form-inline search-form">
                                <div class="search-bg"><i class="fa fa-search"></i>
                                    <input class="form-control-plaintext" placeholder="ابحث هنا...">
                                </div>
                            </form><span class="d-sm-none mobile-search search-bg"><i class="fa fa-search"></i></span>
                        </li>
                    </ul>
                </div>

                <!-- القائمة اليمنى -->
                <div class="nav-right col pull-right right-menu p-0">
                    <ul class="nav-menus">
                        <li><a class="text-dark" href="#!" onclick="javascript:toggleFullScreen()"><i
                                    data-feather="maximize"></i></a></li>

                        <!-- الإشعارات -->
                        <li class="onhover-dropdown">
                            <div class="notification-box"><i data-feather="bell"></i><span class="dot-animated"></span>
                            </div>
                            <ul class="notification-dropdown onhover-show-div">
                                <li>
                                    <p class="f-w-700 mb-0">لديك 3 إشعارات<span
                                            class="pull-right badge badge-primary badge-pill">4</span></p>
                                </li>
                                <li class="noti-primary">
                                    <div class="media"><span class="notification-bg bg-light-primary"><i
                                                data-feather="activity"></i></span>
                                        <div class="media-body">
                                            <p>معالجة التوصيل</p><span>منذ 10 دقائق</span>
                                        </div>
                                    </div>
                                </li>
                                <li class="noti-secondary">
                                    <div class="media"><span class="notification-bg bg-light-secondary"><i
                                                data-feather="check-circle"></i></span>
                                        <div class="media-body">
                                            <p>اكتمل الطلب</p><span>منذ ساعة</span>
                                        </div>
                                    </div>
                                </li>
                                <li class="noti-success">
                                    <div class="media"><span class="notification-bg bg-light-success"><i
                                                data-feather="file-text"></i></span>
                                        <div class="media-body">
                                            <p>تم إنشاء تذاكر</p><span>منذ 3 ساعات</span>
                                        </div>
                                    </div>
                                </li>
                                <li class="noti-danger">
                                    <div class="media"><span class="notification-bg bg-light-danger"><i
                                                data-feather="user-check"></i></span>
                                        <div class="media-body">
                                            <p>اكتمل التوصيل</p><span>منذ 6 ساعات</span>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </li>

                        <!-- الوضع الداكن -->
                        <li>
                            <div class="mode"><i class="fa fa-moon-o"></i></div>
                        </li>

                        <!-- تسجيل الخروج -->
                        <li class="onhover-dropdown p-0">
                            <button class="btn btn-primary-light" type="button"><a href="{{ route('auth.logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">تسجيل
                                    الخروج</a>
                                <form id="logout-form" action="{{ route('auth.logout') }}" method="POST"
                                    class="d-none">
                                    @csrf
                                </form>
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="d-lg-none mobile-toggle pull-right w-auto"><i data-feather="more-horizontal"></i></div>
            </div>
        </div>

        <!-- الجسم الرئيسي للصفحة -->
        <div class="page-body-wrapper horizontal-menu">
            <!-- الشريط الجانبي -->
            <header class="main-nav">
                <div class="sidebar-user text-center">
                    <a class="setting-primary" href="#"><i data-feather="settings"></i></a>
                    <img class="img-90 rounded-circle" src="../assets/images/dashboard/1.png" alt="">
                    <div class="badge-bottom"><span class="badge badge-primary">جديد</span></div>
                    <a href="user-profile.html">
                        <h6 class="mt-3 f-14 f-w-600">إيمي والتر</h6>
                    </a>
                    <p class="mb-0 font-roboto">قسم الموارد البشرية</p>
                    <ul>
                        <li><span><span class="counter">19.8</span> ألف</span>
                            <p>متابعة</p>
                        </li>
                        <li><span>سنتان</span>
                            <p>خبرة</p>
                        </li>
                        <li><span><span class="counter">95.2</span> ألف</span>
                            <p>متابع</p>
                        </li>
                    </ul>
                </div>
                <nav>
                    <div class="main-navbar">
                        <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
                        <div id="mainnav">
                            <ul class="nav-menu custom-scrollbar">
                                <li class="back-btn">
                                    <div class="mobile-back text-end"><span>رجوع</span><i
                                            class="fa fa-angle-right ps-2"></i></div>
                                </li>
                                <li class="sidebar-main-title">
                                    <div>
                                        <h6>عام</h6>
                                    </div>
                                </li>
                                <li><a class="nav-link menu-title link-nav" href="support-ticket.html"><i
                                            data-feather="headphones"></i><span>تذكرة الدعم</span></a></li>
                            </ul>
                        </div>
                        <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
                    </div>
                </nav>
            </header>

            <!-- محتوى الصفحة -->
            @section('content')
                <div class="page-body">
                    @yield('content')
                </div>

            <!-- تذييل الصفحة -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 footer-copyright">
                            <p class="mb-0">حقوق النشر 2021-22 © viho جميع الحقوق محفوظة.</p>
                        </div>
                        <div class="col-md-6">
                            <p class="pull-right mb-0">صنع بكل <i class="fa fa-heart font-secondary"></i></p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>



    {{-- <form action="{{ route('admin.sellers.toggle', $seller->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <button class="btn btn-sm {{ $seller->is_active ? 'btn-danger' : 'btn-success' }}">
            {{ $seller->is_active ? 'تعطيل' : 'تفعيل' }}
        </button>
    </form>
 --}}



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
    <!-- Plugins JS Ends-->

    <!-- Theme js-->
    <script src="{{ asset('js/j/script.js') }}"></script>
    <script src="{{ asset('js/j/theme-customizer/customizer.js') }}"></script>
    <script src="{{ asset('js/j/bootstrap/bootstrap.bundle.min.js') }}"></script>

    @if (session('success'))
        <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
            <div class="toast align-items-center text-white bg-success border-0 show" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
            <div class="toast align-items-center text-white bg-danger border-0 show" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('error') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif
</body>

</html>
