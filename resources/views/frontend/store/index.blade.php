@extends('layouts.app1') {{-- أو layouts.master أو layouts.user حسب مشروعك --}}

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
    <div class="container new-conti category-section">
        <div class="product-main">
            <h2 class="mb-4 text-center">جميع المتاجر</h2>
            <div class="soft-ui-separator"></div>
            <div class="product-grid mb-5">
                @foreach ($stores as $store)
                    <div class="showcase">
                        <div class="showcase-banner text-center">
                            <a href="#" class="product-card position-relative d-inline-block" style="">
                                <img src="{{ $store->logo ? asset('storage/' . $store->logo) : asset('images/default.png') }}"
                                    alt="{{ $store->name }} - default photo" width="350"
                                    class="product-img default-img text-center" />
                                <img src="{{ $store->logo ? asset('storage/' . $store->logo) : asset('images/default.png') }}"
                                    alt="{{ $store->name }} - hover photo" width="350"
                                    class="product-img hover-img text-center" />
                            </a>
                        </div>
                        <div class="showcase-content text-center">
                            <h5 class="card-title">{{ $store->name }}</h5>
                            <p class="card-text">{{ Str::limit($store->description, 100) }}</p>
                            <a href="{{ route('store.show', $store->seller_id) }}" class="btn btn-primary">عرض
                                المتجر</a>
                            <!-- عرض النجوم -->
                            <div class="rating">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-warning"></i>
                                @endfor


                            </div>


                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
