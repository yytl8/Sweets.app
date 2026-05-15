@extends('layouts.admin')
@section('title', 'إدارة الفئات')
@section('content')
    <div class="container py-5" dir="rtl">
        <h3 class="mb-4 text-center fw-bold text-dark">إدارة الفئات</h3>

        <!-- إضافة فئة جديدة -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 1rem;">
            <div class="card-body bg-light rounded-4">
                <h4 class="card-title text-end mb-3 text-dark">
                    <i class="fas fa-plus-circle text-primary ms-2"></i> إضافة فئة جديدة
                </h4>
                <form action="{{ route('seller.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fs-5 text-end w-100 text-dark">اسم الفئة</label>
                        <input type="text" id="name" name="name" class="form-control text-end shadow-sm border-0"
                            required style="border-radius: .5rem;">
                    </div>
                    <div class="d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm" style="border-radius: .5rem;">
                            <i class="fas fa-save me-2"></i> حفظ
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- جدول الفئات -->
        <div class="card shadow-sm border-0">
            <div class="card-body bg-white rounded-4">
                <h5 class="mb-3 text-end text-secondary text-dark">
                    <i class="fas fa-list-alt ms-2 text-info"></i> قائمة الفئات الحالية
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-end">
                        <thead class="table-light">
                            <tr>
                                <th>اسم الفئة</th>
                                <th class="text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr>
                                    <td class="text-dark fs-6">{{ $category->name }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('seller.categories.edit', $category->id) }}"
                                            class="btn btn-warning btn-sm me-1 shadow-sm" style="border-radius: .5rem;">
                                            <i class="fas fa-edit"></i> تعديل
                                        </a>
                                        <form action="{{ route('seller.categories.destroy', $category->id) }}"
                                            method="POST" class="d-inline-block"
                                            onsubmit="return confirm('هل أنت متأكد من حذف هذه الفئة؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm shadow-sm"
                                                style="border-radius: .5rem;">
                                                <i class="fas fa-trash-alt"></i> حذف
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">لا توجد فئات حالياً.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
