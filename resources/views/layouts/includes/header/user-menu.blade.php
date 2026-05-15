{{-- قائمة المستخدم --}}
<div class="user-menu d-flex align-items-center">
    @auth
        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary me-2">لوحة التحكم</a>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-outline-danger">تسجيل الخروج</button>
        </form>
    @else
        <button class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#loginModal">تسجيل الدخول</button>
        <a href="{{ route('register') }}" class="btn btn-primary">إنشاء حساب</a>
    @endauth
</div>


