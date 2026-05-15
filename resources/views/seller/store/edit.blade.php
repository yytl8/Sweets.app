@extends('layouts.admin')

@section('content')
    <div class="container py-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-soft border-0 rounded-4">
                    <div class="card-header bg-gradient-primary text-white text-center py-3 rounded-top-4">
                        <h4 class="mb-0 fw-bold">تعديل بيانات المتجر</h4>
                        </div>
                    <div class="card-body bg-light p-4 rounded-bottom-4">
                        <form method="POST" action="{{ route('seller.profile.update') }}"
                            enctype="multipart/form-data">
                            @csrf


                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">اسم
                                    المتجر</label>
                                <input type="text" name="name"
                                    class="form-control border-light shadow-sm rounded-3" value="{{ $store->name }}"
                                    required>
                                </div>

                            <div class="mb-3">
                                <label for="city"
                                    class="form-label fw-semibold">المدينة</label>
                                <input type="text" name="city"
                                    class="form-control border-light shadow-sm rounded-3" value="{{ $store->city }}">
                                </div>

                            <div class="mb-3">
                                <label for="location"
                                    class="form-label fw-semibold">الموقع</label>
                                <input type="text" name="location"
                                    class="form-control border-light shadow-sm rounded-3" value="{{ $store->location }}">
                                </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label fw-semibold">رقم
                                    المتجر</label>
                                <input type="text" name="phone"
                                    class="form-control border-light shadow-sm rounded-3" value="{{ $store->phone }}">
                                </div>

                            <div class="mb-3">
                                <label for="description"
                                    class="form-label fw-semibold">الوصف</label>

                                <textarea name="description" class="form-control border-light shadow-sm rounded-3" rows="4">{{ $store->description }}</textarea>

                            </div>

                            <div class="mb-3">
                                <label for="logo" class="form-label fw-semibold">شعار
                                    المتجر</label>
                                <input type="file" name="logo"
                                    class="form-control border-light shadow-sm rounded-3">
                                @if ($store->logo)
                                    <img src="{{ asset('storage/' . $store->logo) }}" class="img-thumbnail mt-2"
                                        width="100">
                                @endif
                                </div>

                            <button type="submit"
                                class="btn btn-primary w-100 shadow-soft rounded-3">تحديث</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </div>
@endsection
