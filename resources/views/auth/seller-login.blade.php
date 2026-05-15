@extends('layouts.auth')

@section('title', 'تسجيل دخول البائع')

@section('content')

    <body class="bg-white">
        <div class="container d-flex align-items-center justify-content-center min-vh-100 bg-auth">
            <div class="card border-0 rounded-4 p-4" style="max-width: 500px; width: 100%;  background: hsl(0, 10%, 96%);">
                <div class="text-center mb-4">
                    <h1 class="fw-bold text-dark">تسجيل دخول البائع</h1>
                </div>

                <form method="POST" action="{{ route('seller.login') }}">
                    @csrf

                    <div class="form-group mb-4">
                        <label class="form-label text-muted">البريد الإلكتروني أو اسم المتجر أو رقم الهاتف</label>
                        <div class="input-group bg-white rounded-3 shadow-sm">
                            <span class="input-group-text border-0 bg-transparent">
                                <i class="fas fa-envelope text-secondary"></i>
                            </span>
                            <input id="identifier" type="text" class="form-control" name="identifier" required autofocus>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label class="form-label text-muted">كلمة المرور</label>
                        <div class="input-group bg-white rounded-3 shadow-sm">
                            <span class="input-group-text border-0 bg-transparent">
                                <i class="fas fa-lock text-secondary"></i>
                            </span>
                            <input type="password" id="password" name="password"
                                class="form-control border-0 bg-transparent" placeholder="••••••••" required>
                            <button type="button" class="btn btn-sm btn-link text-muted"
                                onclick="togglePasswordVisibility()">
                                <i id="eye-icon" class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn w-100 py-2 rounded-3 shadow-sm border-0"
                        style="background-color: #3b1702; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1), inset 0 -3px 0 rgba(0,0,0,0.05);">
                        <i class="fas fa-sign-in-alt me-2"></i> تسجيل الدخول
                    </button>
                </form>

                <div class="my-4 text-center text-muted">أو سجل بواسطة</div>

                <div class="d-flex flex-column gap-2">
                    <a href="{{ url('/auth/login/google') }}" class="btn w-100 rounded-3 shadow-sm"
                        style="background-color: #980e01; color: white;">
                        <i class="fab fa-google me-2"></i> Google
                    </a>
                    <a href="{{ url('/auth/login/facebook') }}" class="btn w-100 rounded-3 shadow-sm"
                        style="background-color: #3b5998; color: white;">
                        <i class="fab fa-facebook me-2"></i> Facebook
                    </a>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('seller.register') }}" class="text-primary text-decoration-none">إنشاء حساب</a>
                </div>
            </div>
        </div>


        <script>
            // Toggle Password Visibility for Password Input
            function togglePasswordVisibility() {
                const passwordInput = document.getElementById('password');
                const passwordIcon = document.getElementById('eye-icon');
                if (passwordInput.type === "password") {
                    passwordInput.type = "text";
                    passwordIcon.classList.remove("fa-eye");
                    passwordIcon.classList.add("fa-eye-slash");
                } else {
                    passwordInput.type = "password";
                    passwordIcon.classList.remove("fa-eye-slash");
                    passwordIcon.classList.add("fa-eye");
                }
            }

            // Toggle Password Visibility for Password Confirmation Input
            function togglePasswordConfirmationVisibility() {
                const passwordConfirmationInput = document.getElementById('password_confirmation');
                const passwordConfirmationIcon = document.getElementById('eye-icon-confirm');
                if (passwordConfirmationInput.type === "password") {
                    passwordConfirmationInput.type = "text";
                    passwordConfirmationIcon.classList.remove("fa-eye");
                    passwordConfirmationIcon.classList.add("fa-eye-slash");
                } else {
                    passwordConfirmationInput.type = "password";
                    passwordConfirmationIcon.classList.remove("fa-eye-slash");
                    passwordConfirmationIcon.classList.add("fa-eye");
                }
            }
        </script>
    </body>

@endsection
@section('scripts')
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Show success message if exists
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 1500
                });
            @endif

            // Show error message if exists
            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: '{{ session('error') }}',
                    showConfirmButton: false,
                    timer: 1500
                });
            @endif
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Show success message if exists
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 1500
                });
            @endif

            // Show error message if exists
            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: '{{ session('error') }}',
                    showConfirmButton: false,
                    timer: 1500
                });
            @endif
        });
    </script>
