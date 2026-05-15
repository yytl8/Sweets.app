@extends('layouts.admin')
@section('title', 'تعديل الفئة')

@section('content')
    <div class="container py-5" dir="rtl">
        <h3 class="mb-4 text-end fw-bold text-dark">تعديل الفئة</h3>

        <div class="card shadow-sm border-0" style="border-radius: 1rem;">
            <div class="card-body bg-light rounded-4">
                <form action="{{ route('seller.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="form-label fs-5 text-end w-100">اسم الفئة</label>
                        <input type="text" id="name" name="name" class="form-control text-end shadow-sm border-0"
                            style="border-radius: .5rem;" value="{{ $category->name }}" required>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4 py-2 me-2 shadow-sm"
                            style="border-radius: .5rem;">
                            <i class="fas fa-save ms-1"></i> تحديث
                        </button>
                        <a href="{{ route('seller.categories.index') }}" class="btn btn-secondary px-4 py-2 shadow-sm"
                            style="border-radius: .5rem;">
                            <i class="fas fa-arrow-right ms-1"></i> إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
