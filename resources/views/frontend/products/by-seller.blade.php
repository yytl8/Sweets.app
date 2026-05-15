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
    </style>
</head>


@section('content')
    <main>
        <div class="container my-4">
            <h3 class="text-center text-primary mb-4">منتجات متجر: {{ $store->name }}</h3>
        </div>
        <div class="soft-ui-separator"></div>
        <div class="container new-conti category-section">
            <div class="product-main">
                <h2 class="my-4 text-primary ">المنتجات</h2>

                <div class="product-grid mb-5">
                    @foreach ($bestSellingProducts as $product)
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
                                    <p class="price text-center">{{ number_format($product->price, 2) }} ريال
                                    </p>
                                    @if ($product->discount)
                                        <del>{{ number_format($product->price + $product->discount, 2) }} ريال</del>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
    </main>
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
