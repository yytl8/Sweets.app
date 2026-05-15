@extends('layouts.app1')

@section('title', 'تسجيل حساب مستخدم')

@section('content')
    <div class="container d-flex align-items-center justify-content-center min-vh-100 bg-white">
        <div class="card border-0 rounded-4 p-4" style="max-width: 500px; width: 100%; margin:6%; background: #c3b6908e;">
            <h2 class="text-2xl font-semibold text-center mb-4 text-gray-800">تسجيل حساب مستخدم</h2>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <input type="hidden" name="role" value="user">

                <div class="form-group mb-4">
                    <label class="form-label text-muted">الاسم</label>
                    <div class="input-group bg-white rounded-4 shadow-sm">
                        <span class="input-group-text border-0 bg-transparent">
                            <i class="fas fa-user text-secondary"></i>
                        </span>
                        <input type="text" name="name" class="form-control border-0 bg-transparent"
                            placeholder="الاسم" required value="{{ old('name') }}">
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label class="form-label text-muted">البريد الإلكتروني</label>
                    <div class="input-group bg-white rounded-4 shadow-sm">
                        <span class="input-group-text border-0 bg-transparent">
                            <i class="fas fa-envelope text-secondary"></i>
                        </span>
                        <input type="email" name="email" class="form-control border-0 bg-transparent"
                            placeholder="example@gmail.com" required value="{{ old('email') }}">
                    </div>
                </div>

                <!-- بعد حقل البريد الإلكتروني مباشرة -->

                <div class="form-group mb-4">
                    <label class="form-label text-muted">رقم الجوال</label>
                    <div class="input-group bg-white rounded-4 shadow-sm">
                        <span class="input-group-text border-0 bg-transparent">
                            <i class="fas fa-phone text-secondary"></i>
                            </span>
                        <input type="text" name="phone" class="form-control border-0 bg-transparent"
                            placeholder="777777777" required value="{{ old('phone') }}">
                        </div>
                </div>

                <div class="form-group mb-4">
                    <label class="form-label text-muted">كلمة المرور</label>
                    <div class="input-group bg-white rounded-4 shadow-sm">
                        <span class="input-group-text border-0 bg-transparent">
                            <i class="fas fa-lock text-secondary"></i>
                        </span>
                        <input type="password" id="password" name="password" class="form-control border-0 bg-transparent"
                            placeholder="••••••••" required>
                        <button type="button" class="btn btn-sm btn-link text-muted" onclick="togglePasswordVisibility()">
                            <i id="eye-icon" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label class="form-label text-muted">تأكيد كلمة المرور</label>
                    <div class="input-group bg-white rounded-4 shadow-sm">
                        <span class="input-group-text border-0 bg-transparent">
                            <i class="fas fa-lock text-secondary"></i>
                        </span>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control border-0 bg-transparent" placeholder="••••••••" required>
                        <button type="button" class="btn btn-sm btn-link text-muted"
                            onclick="togglePasswordConfirmationVisibility()">
                            <i id="eye-icon-confirm" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn w-100 py-2 rounded-3 shadow-sm border-0"
                    style="background-color: #3b1702; color: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1), inset 0 -3px 0 rgba(0,0,0,0.05);">
                    <i class="fas fa-user-plus me-2"></i> تسجيل
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('auth.login') }}" class="text-primary text-decoration-none">تسجيل دخول</a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('eye-icon');
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                passwordIcon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                passwordInput.type = "password";
                passwordIcon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }

        function togglePasswordConfirmationVisibility() {
            const passwordConfirmationInput = document.getElementById('password_confirmation');
            const passwordConfirmationIcon = document.getElementById('eye-icon-confirm');
            if (passwordConfirmationInput.type === "password") {
                passwordConfirmationInput.type = "text";
                passwordConfirmationIcon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                passwordConfirmationInput.type = "password";
                passwordConfirmationIcon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }

        // منع الإرسال المزدوج للنموذج
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector("form");
            form.addEventListener("submit", function() {
                form.querySelector("button[type=submit]").disabled = true;
            });
        });
    </script>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
@endpush
