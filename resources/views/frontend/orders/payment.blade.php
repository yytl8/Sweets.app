{{-- @php $errors = $errors ?? session('errors') ?? new \Illuminate\Support\ViewErrorBag; @endphp --}}
@extends('layouts.app1')
@section('title', 'تأكيد الدفع')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header text-center bg-primary text-white">
                        <h5 class="mb-0">تأكيد عملية الدفع</h5>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @php
                            if (!isset($errors)) {
                                $errors = session('errors') ?? new \Illuminate\Support\ViewErrorBag();
                            }
                        @endphp
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('payment.confirm') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="method" class="form-label">طريقة الدفع</label>
                                <select name="method" id="method" class="form-control" required>
                                    <option value="">اختر</option>
                                    <option value="كريمي">كريمي</option>
                                    <option value="تحويل بنكي">تحويل بنكي</option>
                                    <option value="نقداً عند التسليم">نقداً عند التسليم
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="reference" class="form-label">رقم المرجع</label>
                                <input type="text" name="reference" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="screenshot" class="form-label">إرفاق صورة إيصال
                                    (اختياري)</label>
                                <input type="file" name="screenshot" class="form-control" accept="image/*">
                            </div>

                            <button type="submit" class="btn btn-success w-100">إرسال</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
