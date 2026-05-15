@extends('layouts.admin')
@section('content')
    <div class="container py-5" dir="rtl">
        <div class="col-md-6 mx-auto bg-white p-4 rounded shadow-sm">
            <h3 class="mb-4 text-end text-dark">إضافة فئة جديدة</h3>
            <form action="{{ route('seller.categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label text-end w-100">اسم الفئة</label>
                    <input type="text" id="name" name="name" class="form-control text-end"
                        required>
                    </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4 soft-button">حفظ</button>
                    </div>
                </form>
            </div>
    </div>
@endsection
