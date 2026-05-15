<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>لوحة تحكم الأدمن </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* الشريط الجانبي */
        .sidebar {
            height: 100vh;
            background: #ffffff;
            box-shadow:
                8px 8px 15px #ffffff,
                -8px -8px 15px #ffffff;
            color: #090909;
        }

        .sidebar h4 {
            font-weight: 700;
            padding: 1.5rem 0;
            text-align: center;
            color: #000000;
            text-shadow: 1px 1px 2px #fff;
        }

        .sidebar a {
            color: #000000;
            text-decoration: none;
            display: block;
            padding: 12px 25px;
            margin: 8px 12px;
            border-radius: 15px;
            box-shadow:
                inset 6px 6px 8px #f0ecec,
                inset -6px -6px 8px #f9fbff;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .sidebar a i {
            margin-left: 10px;
            color: #1f333e;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #b6bfce;
            box-shadow:
                6px 6px 8px #babecc,
                -6px -6px 8px #ffffff;
            color: #0d6efd;
            font-weight: 700;
        }

        /* شريط التنقل العلوي */
        .navbar {
            background: #ffffff !important;
            box-shadow:
                6px 6px 10px #f0ecec,
                -6px -6px 10px #ffffff !important;
            border-radius: 15px;
        }

        .navbar-brand {
            color: #000000 !important;
            font-weight: 700;
            font-size: 1.2rem;
            text-shadow: 1px 1px 2px #fff;
        }

        /* المحتوى */
        main.container {
            background: #ffffff;
            box-shadow:
                8px 8px 15px #f0ecec,
                -8px -8px 15px #ffffff;
            padding: 2rem;
            border-radius: 20px;
            min-height: 75vh;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- الشريط الجانبي -->
            <div class="col-md-2 sidebar p-0">
                <h4>لوحة الأدمن</h4>
                <a href="{{ route('admin.adashboard') }}"
                    class="{{ request()->routeIs('admin.adashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> الرئيسية
                    </a>
                <a href="{{ route('admin.asellers.index') }}"
                    class="{{ request()->routeIs('admin.asellers.*') ? 'active' : '' }}">
                    <i class="fas fa-store"></i> البائعين
                    </a>
                <a href="{{ route('admin.aproducts.index') }}"
                    class="{{ request()->routeIs('admin.aproducts.*') ? 'active' : '' }}">
                    <i class="fas fa-box"></i> المنتجات
                    </a>
                <a href="{{ route('admin.acategories.index') }}"
                    class="{{ request()->routeIs('admin.acategories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i> الفئات
                    </a>
                <a href="{{ route('admin.ausers.index') }}"
                    class="{{ request()->routeIs('admin.ausers.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> المستخدمين
                    </a>
                <a href="{{ route('admin.aorders.index') }}"
                    class="{{ request()->routeIs('admin.aorders.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart"></i> الطلبات
                    </a>
                <a href="{{ route('admin.asubscriptions.index') }}"
                    class="{{ request()->routeIs('admin.asubscriptions.*') ? 'active' : '' }}">
                    <i class="fas fa-credit-card"></i> الاشتراكات
                    </a>
                <a href="{{ route('admin.alogout') }}">
                    <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                    </a>
                </div>
            <!-- المحتوى الرئيسي -->
            <div class="col-md-10 py-4">
                <nav class="navbar navbar-expand-lg navbar-light shadow-sm mb-4 px-4 rounded-4">
                    <div class="container-fluid">
                        <span class="navbar-brand">مرحباً بك، أدمن</span>
                        </div>
                    </nav>
                <main class="container">
                    @yield('content')
                    </main>
                </div>
            </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
