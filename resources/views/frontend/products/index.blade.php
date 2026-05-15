@extends('layouts.app1')

<head>
    <!-- SweetAlert CSS -->

    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.16/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- SweetAlert JS -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.16/dist/sweetalert2.all.min.js"></script>
    <style>
        .product-card:hover .product-actions {
            display: flex !important;
        }



        .product-card {
            position: relative;
            width: 250px;
            height: 250px;
        }

        .default-img,
        .hover-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            position: absolute;
            top: 0;
            left: 0;
            transition: opacity 0.3s ease;
        }

        .hover-img {
            opacity: 0;
            z-index: 1;
        }

        .product-card:hover .hover-img {
            opacity: 1;
        }

        .product-card:hover .default-img {
            opacity: 0;
        }

        .btn-action,
        .magnification {
            transition: none !important;
            transform: none !important;
            box-shadow: none !important;
        }

        .btn-action:hover ion-icon,
        .magnification:hover ion-icon {
            transform: none !important;
            transition: none !important;
        }

        .modals :hover,
        .magnification:hover,
        .btn-action:hover {
            display: block !important;
            opacity: 1 !important;
        }
    </style>
</head>

@section('content')
    <div class="container my-4">
        <h3 class="text-center mb-4">جميع منتجات </h3>
        <div class="soft-ui-separator"></div>
        <div class="container new-conti category-section">
            <div class="product-main">
                <h4 class="my-4 text-primary">المنتجات</h4>
                <div class="product-grid">
                    @forelse ($products as $product)
                        <div class="showcase">
                            <div class="showcase-banner text-center">

                                <a href="{{ route('products.show', $product->id) }}"
                                    class="product-card position-relative d-inline-block">
                                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default.png') }}"
                                        alt="{{ $product->name }} - default photo" width="300"
                                        class="product-img default-img text-center" />

                                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default.png') }}"
                                        alt="{{ $product->name }} - hover photo" width="300"
                                        class="product-img hover-img text-center" />

                                </a>
                                <div class="showcase-actions">
                                    <button class="btn-action magnification" data-bs-toggle="modal"
                                        data-bs-target="#productModal{{ $product->id }}">
                                        <ion-icon name="eye-outline"></ion-icon>
                                    </button>
                                    @auth
                                        <form action="{{ route('cart.toggle', $product->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn-action bag-toggle"
                                                title="{{ auth()->user()->cart->contains($product->id) ? 'إزالة من السلة' : 'أضف إلى السلة' }}">
                                                @if (auth()->user()->cart->contains($product->id))
                                                    <ion-icon name="bag-check-outline"></ion-icon> {{-- مضاف إلى السلة --}}
                                                @else
                                                    <ion-icon name="bag-add-outline"></ion-icon> {{-- لم يُضف بعد --}}
                                                @endif
                                            </button>
                                        </form>
                                    @endauth

                                    @auth
                                        <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn-action heart"
                                                title="{{ auth()->user()->wishlist->contains($product->id) ? 'إزالة من المفضلة' : 'أضف إلى المفضلة' }}">
                                                @if (auth()->user()->wishlist->contains($product->id))
                                                    <ion-icon name="heart"></ion-icon> {{-- مضاف إلى المفضلة --}}
                                                @else
                                                    <ion-icon name="heart-outline"></ion-icon> {{-- لم يُضف بعد --}}
                                                @endif
                                            </button>
                                        </form>
                                    @endauth
                                </div>
                            </div>

                            <div class="showcase-content text-center">
                                <a href="{{ route('products.show', $product->id) }}">
                                    <h3 class=" fs-5 text-dark">{{ $product->name }}</h3>
                                </a>
                                <a href="#" class="showcase-category">
                                    {{ $product->category->name ?? 'غير مصنّف' }}
                                </a>
                                <div class="showcase-rating text-center">
                                    @php
                                        $rating = round($product->reviews_avg_rating); // متوسط التقييم
                                    @endphp

                                    <!-- عرض النجوم -->
                                    <div class="rating">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $rating)
                                                <i class="fas fa-star text-warning"></i>
                                            @else
                                                <i class="far fa-star text-muted"></i>
                                            @endif
                                        @endfor
                                        <small>({{ number_format($product->reviews_avg_rating, 1) }})</small>
                                    </div>

                                </div>
                                <div class="price-box text-center">
                                    <p class="price text-center">{{ number_format($product->price) }} ريال
                                    </p>
                                    @if ($product->discount)
                                        <del>{{ number_format($product->price + $product->discount) }} ريال</del>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center">لا توجد منتجات حالياً.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <!-- مودال تفاصيل المنتج -->
        @foreach ($products as $product)
            <div class="modal" id="productModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content border">
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title" id="productModalLabel{{ $product->id }}">
                                تفاصيل المنتج: {{ $product->name }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-5 text-center">
                                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default.png') }}"
                                        class="img-fluid" alt="{{ $product->name }}"
                                        style="max-height: 300px; object-fit: cover;">
                                </div>
                                <div class="col-md-7">
                                    <h4>{{ $product->name }}</h4>
                                    <p><strong>السعر:</strong>
                                        @if ($product->discount)
                                            <span class="text-decoration-line-through">{{ $product->price }} ريال</span>
                                            <span class="ms-2">{{ $product->price - $product->discount }} ريال</span>
                                        @else
                                            {{ $product->price }} ريال
                                        @endif
                                    </p>
                                    <p><strong>الوصف:</strong>
                                        {{ $product->description ?? 'لا يوجد وصف متاح.' }}</p>
                                    <p><strong>الكمية:</strong>
                                        {{ $product->quantity > 0 ? $product->quantity : 'غير متوفر' }}</p>
                                    <ul class="list-unstyled">
                                        <li><strong>المتجر:</strong>
                                            {{ $product->store->name ?? 'غير متوفر' }}</li>
                                        <li><strong>الفئة:</strong>
                                            {{ $product->category->name ?? 'غير متوفر' }}</li>
                                        <li><strong>البائع:</strong>
                                            {{ $product->seller->name ?? 'غير متوفر' }}</li>
                                        <li><strong>تاريخ الإضافة:</strong>
                                            {{ $product->created_at->format('Y-m-d') }}</li>
                                    </ul>
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary">أضف
                                            إلى السلة</button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-secondary"
                                        data-bs-dismiss="modal">إغلاق</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endsection

    @if (session('success'))
        <script>
            Swal.fire({
                title: 'تمت الإضافة!',
                text: '{{ session('success') }}',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
