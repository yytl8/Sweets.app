@extends('layouts.admin')
@section('content')
    <div class="container mt-4" dir="rtl">
        <div class="card shadow-sm border-0 bg-white p-4" style="font-size: 1.1rem; color: #333;">
            <div class="card-header bg-light text-dark fs-3 fw-bold text-center mb-4">
                <i class="fas fa-store-alt text-primary me-2"></i> معلومات الحساب والمتجر
                </div>

            <div class="mb-3 text-center">
                <a href="{{ route('seller.subscriptions') }}" class="btn btn-success rounded-pill shadow-sm">
                    <i class="fas fa-sync-alt me-1"></i> تغيير نوع الاشتراك
                    </a>
                </div>

            <table class="table table-bordered align-middle text-end table-striped">
                <tbody>
                    <tr>
                        <th class="bg-white w-25 text-center text-dark fs-5">الاسم:</th>
                        <td class="bg-white text-center text-dark fs-5">{{ $seller->name }}</td>
                        </tr>
                    <tr>
                        <th class="bg-white text-center text-dark fs-5">البريد الإلكتروني:</th>
                        <td class="bg-white text-center text-dark fs-5">{{ $seller->email }}</td>
                        </tr>
                    <tr>
                        <th class="bg-white text-center text-dark fs-5">اسم المستخدم:</th>
                        <td class="bg-white text-center text-dark fs-5">{{ $seller->userstore }}
                        </td>
                        </tr>

                    @if ($store)
                        <tr>
                            <th class="bg-white text-center text-dark fs-5">اسم المتجر:</th>
                            <td class="bg-white text-center text-dark fs-5">{{ $store->name }}
                            </td>
                            </tr>
                        <tr>
                            <th class="bg-white text-center text-dark fs-5">المدينة:</th>
                            <td class="bg-white text-center text-dark fs-5">{{ $store->city }}
                            </td>
                            </tr>
                        <tr>
                            <th class="bg-white text-center text-dark fs-5">رقم المتجر:</th>
                            <td class="bg-white text-center text-dark fs-5">{{ $store->phone }}
                            </td>
                            </tr>
                        <tr>
                            <th class="bg-white text-center text-dark fs-5">الموقع:</th>
                            <td class="bg-white text-center text-dark fs-5">
                                {{ $store->location }}</td>
                            </tr>
                        <tr>
                            <th class="bg-white text-center text-dark fs-5">الوصف:</th>
                            <td class="bg-white text-center text-dark fs-5">
                                {{ $store->description }}</td>
                            </tr>
                        @if ($store->logo)
                            <tr>
                                <th class="bg-white text-center text-dark fs-5">شعار المتجر:
                                </th>
                                <td class="text-center">
                                    <img src="{{ asset('storage/' . $store->logo) }}"
                                        class="img-thumbnail" width="120">
                                    </td>
                                </tr>
                        @endif
                    @else
                        <tr>
                            <td colspan="2" class="text-danger fw-bold text-center">لم تقم
                                بإضافة بيانات المتجر بعد.</td>
                            </tr>
                        <tr>
                            <td colspan="2" class="text-center">
                                <a href="{{ route('seller.store.create') }}"
                                    class="btn btn-outline-primary">
                                    <i class="fas fa-plus-circle me-1"></i> أضف بيانات
                                    المتجر
                                    </a>
                                </td>
                            </tr>
                    @endif
                    </tbody>
                </table>

            @if ($store)
                <div class="text-center mt-4">
                    <a href="{{ route('seller.profile.edit') }}"
                        class="btn btn-outline-primary rounded-pill shadow-sm">
                        <i class="fas fa-edit me-1"></i> تعديل بيانات المتجر
                        </a>
                    </div>
            @endif
            </div>
        </div>
@endsection

{{-- @section('scripts')
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection --}}
