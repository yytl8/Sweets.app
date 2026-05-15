<!-- القائمة الجانبية -->
<header class="main-nav">
    <div class="sidebar-user text-center">
        <img class="img-90 rounded-circle" src="{{ asset('assets/images/dashboard/1.png') }}" alt="المستخدم">
        <h6 class="mt-3 f-14 f-w-600">إيمـاي والتر</h6>
        <p class="mb-0 font-roboto">قسم الموارد البشرية</p>
    </div>
    <nav>
        <ul class="nav-menu custom-scrollbar">
            <li class="sidebar-main-title">
                <div><h6>عام</h6></div>
            </li>
            <li>
                <a class="nav-link menu-title link-nav" href="{{ url('support-ticket') }}">
                    <i data-feather="headphones"></i><span>تذكرة الدعم</span>
                </a>
            </li>
        </ul>
    </nav>
</header>
