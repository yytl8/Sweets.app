@extends('layouts.auth')
@section('content')
    <div class="container mt-5">
        <div class="card shadow-soft border-0 p-4">
            <div class="card-header bg-gradient-primary text-white rounded-3 shadow-sm text-center mb-4">
                <h4 class="mb-0 text-dark">إنشاء حساب بائع جديد</h4>
                <small class="text-dark">يرجى إكمال جميع الخطوات التالية</small>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('seller.register.post') }}" id="sellerForm" autocomplete="off">
                    @csrf

                    {{-- العناوين العلوية للخطوات --}}
                    <div class="d-flex justify-content-between mb-4">
                        @foreach (['المعلومات الأساسية', 'بيانات الدخول', 'معلومات إضافية', 'العنوان'] as $index => $step)
                            <div class="text-center">
                                <button type="button"
                                    class="btn btn-outline-primary rounded-circle shadow-soft mb-2 step-btn {{ $index == 0 ? 'active' : '' }}"
                                    disabled>{{ $index + 1 }}</button>
                                <p class="small text-muted">{{ $step }}</p>
                            </div>
                        @endforeach
                    </div>

                    {{-- الخطوة 1 --}}
                    <div class="step-content" id="step-1">
                        <div class="form-group mb-3">
                            <label>الاسم الكامل</label>
                            <input type="text" class="form-control rounded-pill shadow-soft" name="name"
                                value="{{ old('name') }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>اسم المستخدم</label>
                            <input type="text" class="form-control rounded-pill shadow-soft" name="userstore"
                                value="{{ old('userstore') }}" required>
                        </div>
                        <div class="text-end">
                            <button class="btn btn-primary rounded-pill px-4 next-btn" type="button">التالي</button>
                        </div>
                    </div>

                    {{-- الخطوة 2 --}}
                    <div class="step-content d-none" id="step-2">
                        <div class="form-group mb-3">
                            <label>البريد الإلكتروني</label>
                            <input type="email" class="form-control rounded-pill shadow-soft" name="email"
                                value="{{ old('email') }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>كلمة المرور</label>
                            <input type="password" class="form-control rounded-pill shadow-soft" name="password" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>تأكيد كلمة المرور</label>
                            <input type="password" class="form-control rounded-pill shadow-soft"
                                name="password_confirmation" required>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-secondary rounded-pill px-4 prev-btn" type="button">السابق</button>
                            <button class="btn btn-primary rounded-pill px-4 next-btn" type="button">التالي</button>
                        </div>
                    </div>

                    {{-- الخطوة 3 --}}
                    <div class="step-content d-none" id="step-3">
                        <div class="form-group mb-3">
                            <label>تاريخ الميلاد</label>
                            <input type="date" class="form-control rounded-pill shadow-soft" name="birth_date"
                                value="{{ old('birth_date') }}" required>
                        </div>
                        <div class="form-group mb-3 d-flex align-items-center gap-2">
                            <div style="flex: 0 0 120px;">
                                <label>مفتاح الدولة</label>
                                <select name="country_code" class="form-select rounded-pill shadow-soft" required>
                                    <option value="">اختر</option>
                                    <option value="+967" {{ old('country_code') == '+967' ? 'selected' : '' }}>+967 اليمن
                                    </option>
                                    <option value="+966" {{ old('country_code') == '+966' ? 'selected' : '' }}>+966
                                        السعودية</option>
                                    <option value="+20" {{ old('country_code') == '+20' ? 'selected' : '' }}>+20 مصر
                                    </option>
                                    <option value="+971" {{ old('country_code') == '+971' ? 'selected' : '' }}>+971
                                        الإمارات</option>
                                </select>
                            </div>
                            <div style="flex: 1;">
                                <label>الرقم</label>
                                <input type="text" class="form-control rounded-pill shadow-soft" name="phone_number"
                                    value="{{ old('phone_number') }}" required>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-secondary rounded-pill px-4 prev-btn" type="button">السابق</button>
                            <button class="btn btn-primary rounded-pill px-4 next-btn" type="button">التالي</button>
                        </div>
                    </div>

                    {{-- الخطوة 4 --}}
                    <div class="step-content d-none" id="step-4">
                        <div class="form-group mb-3">
                            <label>المنطقة</label>
                            <input type="text" class="form-control rounded-pill shadow-soft" name="state"
                                value="{{ old('state') }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>المدينة</label>
                            <input type="text" class="form-control rounded-pill shadow-soft" name="city"
                                value="{{ old('city') }}" required>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-secondary rounded-pill px-4 prev-btn" type="button">السابق</button>
                            <button class="btn btn-success rounded-pill px-5" type="submit">تسجيل</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentStep = 1;
            const totalSteps = 4;

            function showStep(step) {
                document.querySelectorAll('.step-content').forEach((el, index) => {
                    el.classList.toggle('d-none', index !== step - 1);
                });
                document.querySelectorAll('.step-btn').forEach((btn, index) => {
                    btn.classList.toggle('active', index === step - 1);
                });
                currentStep = step;
            }

            function validateStep(step) {
                let isValid = true;
                const stepContent = document.querySelectorAll('.step-content')[step - 1];
                const inputs = stepContent.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    if (input.hasAttribute('required') && !input.value.trim()) {
                        input.classList.add('is-invalid');
                        isValid = false;
                    } else {
                        input.classList.remove('is-invalid');
                    }
                });
                return isValid;
            }

            document.querySelectorAll('.next-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (validateStep(currentStep) && currentStep < totalSteps) {
                        showStep(currentStep + 1);
                    }
                });
            });

            document.querySelectorAll('.prev-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (currentStep > 1) showStep(currentStep - 1);
                });
            });

            showStep(currentStep);
        });
    </script>
@endsection
