@extends('layouts.auth')
@section('content')
    <div class="row justify-content-center" dir="rtl">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg mt-5 rounded-4" style="background: #f8f9fa;">
                <div class="card-header text-center bg-white border-0 rounded-top-4 pb-0">
                    <h4 class="fw-bold" style="color: #344767;">تسجيل دخول الأدمن</h4>
                    <div class="mb-2 text-muted">أدخل بياناتك للمتابعة</div>
                    </div>
                <div class="card-body px-4 pt-0 pb-4">
                    <form method="POST" action="{{ route('admin.login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">البريد
                                الإلكتروني</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text bg-white border-0">
                                    <i class="fas fa-envelope text-secondary"></i>
                                    </span>
                                <input type="email" name="email"
                                    class="form-control border-0" placeholder="example@email.com"
                                    value="{{ old('email') }}" required autofocus>
                                </div>
                            </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">كلمة المرور</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text bg-white border-0">
                                    <i class="fas fa-lock text-secondary"></i>
                                    </span>
                                <input type="password" name="password"
                                    class="form-control border-0" placeholder="••••••••" required>
                                </div>
                            </div>

                        <button type="submit" class="btn btn-primary w-100 shadow-sm rounded-pill">
                            <i class="fas fa-sign-in-alt me-1"></i> دخول
                            </button>
                        </form>

                    {{-- <div class="text-end mt-3">
                    <a href="{{ route('admin.password.request') }}" class="text-decoration-none text-muted">نسيت كلمة المرور؟</a>
                </div> --}}
                    </div>
                </div>
            </div>
    </div>
@endsection
