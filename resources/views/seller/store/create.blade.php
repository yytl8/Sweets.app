@extends('layouts.admin')

@section('content')
    <div class="container py-5" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-soft border-0 rounded-4">
                    <div class="card-header bg-light text-white text-center py-3 rounded-top-4">
                        <h4 class="mb-0 text-dark">بيانات المتجر</h4>
                        </div>
                    <div class="card-body p-4 bg-light rounded-bottom-4">
                        <form method="POST" action="{{ route('seller.store') }}"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold fs-5">اسم المتجر</label>
                                <input type="text" name="name"
                                    class="form-control border-light shadow-sm rounded-3" value="{{ old('name') }}"
                                    required>
                                </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold fs-5">المدينة</label>
                                <input type="text" name="city"
                                    class="form-control border-light shadow-sm rounded-3" value="{{ old('city') }}">
                                </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold fs-5">الموقع</label>
                                <input type="text" name="location"
                                    class="form-control border-light shadow-sm rounded-3" value="{{ old('location') }}">
                                </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold fs-5">رقم الهاتف</label>
                                <input type="text" name="phone"
                                    class="form-control border-light shadow-sm rounded-3" value="{{ old('phone') }}">
                                </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold fs-5">شعار المتجر
                                    (اختياري)</label>
                                <input type="file" name="logo"
                                    class="form-control border-light shadow-sm rounded-3">
                                </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold fs-5">وصف المتجر</label>

                                <textarea name="description" class="form-control border-light shadow-sm rounded-3 fs-6" rows="4">{{ old('description') }}</textarea>

                            </div>

                            <button type="submit"
                                class="soft-button text-center">
                                حفظ البيانات
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </div>
@endsection
