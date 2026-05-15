@extends('layouts.admins')
@section('content')
    <div class="container py-4" dir="rtl">
        <h2 class="mb-4">
            <i class="fas fa-box-open text-primary me-2"></i>قائمة المنتجات
            </h2>
        <div class="card shadow-soft rounded-4">
            <div class="card-body p-0">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-tag"></i> الاسم</th>
                            <th><i class="fas fa-money-bill"></i> السعر</th>
                            <th><i class="fas fa-boxes"></i> الكمية</th>
                            <th><i class="fas fa-store"></i> البائع</th>

                            </tr>
                        </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->price }} ريال</td>
                                <td>{{ $product->quantity }}</td>
                                <td>{{ $product->seller->name ?? '-' }}</td>

                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
@endsection
