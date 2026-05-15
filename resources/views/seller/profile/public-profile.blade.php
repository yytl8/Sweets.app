@extends('layouts.admin')

@section('content')
    <div class="container py-5">
        <div class="card shadow-lg">
            <div class="card-body">
                <h3 class="text-center mb-4">معلومات البائع</h3>
                <div class="row">
                    <div class="col-md-4 text-center">
                        <img src="{{ $seller->profile_image ? asset('storage/' . $seller->profile_image) : asset('images/default.png') }}"
                            alt="صورة البائع" class="img-fluid rounded-circle mb-3" style="width: 150px;">
                        <h5>{{ $seller->name }}</h5>
                        <p class="text-muted">{{ $seller->userstore }}</p>
                    </div>
                    <div class="col-md-8">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>البريد الإلكتروني:</strong> {{ $seller->email }}</li>
                            <li class="list-group-item"><strong>رقم الجوال:</strong> {{ $seller->phone }}</li>
                            <li class="list-group-item"><strong>المدينة:</strong> {{ $seller->city }}</li>
                            <li class="list-group-item"><strong>الدولة:</strong> {{ $seller->state }}</li>
                            <li class="list-group-item"><strong>المتجر:</strong> {{ $seller->store->name ?? 'غير متوفر' }}
                            </li>
                            <li class="list-group-item"><strong>موقع المتجر:</strong>
                                {{ $seller->store->location ?? 'غير محدد' }}</li>
                            <li class="list-group-item"><strong>رقم المتجر:</strong>
                                {{ $seller->store->phone ?? 'غير محدد' }}</li>
                            <li class="list-group-item"><strong>عن المتجر:</strong>
                                {{ $seller->store->description ?? 'لا يوجد وصف' }}</li>
                        </ul>
                    </div>
                </div>
            </div>
            @if ($seller->products->count())
                <div class="mt-5">
                    <h4 class="mb-3">منتجات البائع</h4>
                    <div class="row">
                        @foreach ($seller->products as $product)
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default.png') }}"
                                        class="card-img-top" style="height: 200px; object-fit: cover;"
                                        alt="{{ $product->name }}">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">{{ $product->name }}</h5>
                                        <p class="card-text text-success fw-bold">{{ $product->price }} ر.س</p>
                                        <a href="{{ route('products.show', $product->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            عرض التفاصيل
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
