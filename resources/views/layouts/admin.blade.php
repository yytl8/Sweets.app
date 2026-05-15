<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('seller.dashboard') }}</title>

    <!-- Fonts and Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Stylesheets -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <link rel="stylesheet" href="{{ asset('css/2style.css') }}">
    <style>
        body {
            background: #d5d5d5;
        }

        .soft-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 9px 9px 16px #250a09,
                -9px -9px 16px #ffffff;
            padding: 24px;
            margin-bottom: 32px;
            margin: 1%;
        }

        .soft-button {
            background: #250a09;
            border-radius: 12px;
            padding: 10px 20px;
            color: #ffffff;
            font-weight: bold;
            box-shadow: inset 2px 2px 6px #351515,
                inset -2px -2px 6px #351515;
            transition: all 0.2s ease-in-out;
        }

        .soft-button:hover {
            box-shadow: 4px 4px 10px #351515,
                -4px -4px 10px #361414;
            transform: translateY(-2px);
            background-color: #250a09;
        }

        .soft-table th,
        .soft-table td {
            background: #ffffff;
            box-shadow: inset 1px 1px 3px #381e18,
                inset -1px -1px 3px #ffffff;
            padding: 12px;
            vertical-align: middle;
            text-align: center;
        }

        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 2px 2px 6px #2b1c1c,
                -2px -2px 6px #5d3939;
        }

        .badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 8px;
        }

        .badge-available {
            background: #d4edda;
            color: #155724;
        }

        .badge-low {
            background: #fff3cd;
            color: #856404;
        }

        .badge-out {
            background: #f8d7da;
            color: #721c24;
        }
    </style>

</head>

<body class="bg-white">

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="#" class="logo">
            <i class="bx bxs-shopping-bags icon"></i>
            <span class="text">{{ __('seller.seller_panel') }}</span>
        </a>
        <ul class="side-menu top">
            <li class="{{ Request::is('seller/dashboard') ? 'active' : '' }}">
                <a href="{{ route('seller.dashboard') }}">
                    <i class="bx bxs-dashboard"></i>
                    <span>{{ __('seller.dashboard') }}</span>
                </a>
            </li>
            <li class="{{ Request::is('seller/products*') ? 'active' : '' }}">
                <a href="{{ route('seller.products.index') }}">
                    <i class="bx bxs-shopping-bag-alt"></i>
                    <span>{{ __('seller.products') }}</span>
                </a>
            </li>
            <li class="{{ Request::is('seller/categories*') ? 'active' : '' }}">
                <a href="{{ route('seller.categories.index') }}">
                    <i class="bx bxs-category"></i>
                    <span>{{ __('seller.categories') }}</span>
                </a>
            </li>
            <li class="{{ Request::is('seller/orders*') ? 'active' : '' }}">
                <a href="{{ route('seller.orders.index') }}">
                    <i class="bx bxs-cart"></i>
                    <span>{{ __('seller.orders') }}</span>
                </a>
            </li>

            <li class="{{ Request::is('seller/subscriptions*') ? 'active' : '' }}">
                <a href="{{ route('seller.subscriptions.index') }}">
                    <i class="bx bxs-calendar"></i>
                    <span>{{ __('seller.subscriptions') }}</span>
                </a>
            </li>
            {{-- <li class="{{ Request::is('seller/wallet*') ? 'active' : '' }}">
                <a href="{{ route('seller.wallet.index') }}">
                    <i class="bx bxs-wallet"></i>
                    <span>{{ __('seller.wallet') }}</span>
                </a>
            </li>
            <li class="{{ Request::is('seller/notifications*') ? 'active' : '' }}">
                <a href="">
                    <i class="bx bxs-bell"></i>
                    <span>{{ __('seller.notifications') }}</span>
                </a>
            </li> --}}
            <li class="{{ Request::is('seller/profile') ? 'active' : '' }}">
                <a href="{{ route('seller.profile.show') }}">
                    <i class="bx bxs-user"></i>
                    <span>{{ __('seller.account') }}</span>
                </a>
            </li>

        </ul>
        <ul class="side-menu">
            <li>
                <a href="{{ route('seller.dashboard') }}">
                    <i class="bx bxs-cog"></i>
                    <span>{{ __('seller.settings') }}</span>
                </a>
            </li>
            <li>
                <a href="{{ route('seller.logout') }}" class="logout"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bx bxs-log-out-circle"></i>
                    <span>{{ __('seller.logout') }}</span>
                </a>
                <form id="logout-form" action="{{ route('seller.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </div>

    <!-- Content -->
    <div class="content">
        <nav>
            <i class='bx bx-menu'></i>
            <form action="#">
                <div class="form-input">
                    <input type="search" placeholder="{{ __('seller.search') }}...">
                    <button class="search-btn" type="submit"><i class='bx bx-search'></i></button>
                </div>
            </form>

            <!-- Notifications -->
            @php $notifications = Auth::guard('seller')->user()->unreadNotifications; @endphp
            <div class="dropdown">
                <a class="nav-link dropdown-toggle notif" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="bx bx-bell"></i>
                    @if ($notifications->count())
                        <span class="badge bg-danger">{{ $notifications->count() }}</span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    @forelse($notifications as $notification)
                        <li>
                            <a class="dropdown-item" href="{{ route('seller.payments.index') }}">
                                دفع جديد من: {{ $notification->data['user_name'] }} -
                                {{ $notification->data['method'] }}
                            </a>
                        </li>
                    @empty
                        <li><span class="dropdown-item">لا توجد إشعارات</span></li>
                    @endforelse
                </ul>
            </div>

            <!-- Language Switch -->
            <div class="dropdown">
                <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    {{ strtoupper(app()->getLocale()) }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item"
                            href="{{ route('lang.switch', ['locale' => 'ar', 'return_to' => url()->current()]) }}">العربية</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ route('lang.switch', ['locale' => 'en', 'return_to' => url()->current()]) }}">English</a>
                    </li>
                </ul>
            </div>

            <!-- Profile Image -->
            <a href="#" class="profile">
                <img src="{{ Auth::guard('seller')->user()->store?->logo
                    ? asset('storage/' . Auth::guard('seller')->user()->store->logo)
                    : asset('logo/seller.jpg') }}"
                    alt="Logo">
            </a>
        </nav>

        <!-- Main Dashboard Section -->
        <main>
            {{-- <h1>{{ __('seller.dashboard') }}</h1> --}}
            @yield('content')

        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.css">
    <script src="{{ asset('js/index.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script>
        setInterval(function() {
            fetch("{{ route('seller.notifications.latest') }}")
                .then(res => res.json())
                .then(notifications => {
                    notifications.forEach(notif => {
                        toastr.info(`دفع جديد من ${notif.data.user_name} - ${notif.data.method}`);
                    });
                    if (notifications.length > 0) {
                        fetch("{{ route('seller.notifications.readAll') }}");
                    }
                });
        }, 10000);
    </script>
    @yield('scripts')
</body>

</html>
