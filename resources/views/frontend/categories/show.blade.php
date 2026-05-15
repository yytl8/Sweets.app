@extends('layouts.app1')

@section('content')
<div class="container new-conti category-section">
    <div class="product-main">
    <div class="container py-5">
        <h2 class="mb-4 text-center text-primary fw-bold">{{ $category->name }}</h2>

        @if ($category->products->count())
                    <div class="product-grid">
                        @foreach ($category->products as $product)
                            <div class="showcase">
                                <div class="showcase-banner text-center">

                                    <a href="{{ route('products.show', $product->id) }}"
                                        class="product-card position-relative d-inline-block">
                                        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default.png') }}"
                                            alt="{{ $product->name }} - default photo" width="300"
                                            class="product-img default-img text-center" />

                                        {{-- <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default.png') }}"
                                            alt="{{ $product->name }} - hover photo" width="300"
                                            class="product-img hover-img text-center" /> --}}

                                    </a>
                                    <div class="showcase-actions">


                                        <button class="btn-action magnification" data-bs-toggle="modal"
                                            data-bs-target="#productModal{{ $product->id }}">
                                            <ion-icon name="eye-outline"></ion-icon>
                                        </button>

                                        <form action="{{ route('cart.add', $product->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn-action bag-add" title="أضف إلى السلة">
                                                <ion-icon name="bag-add-outline"></ion-icon>
                                            </button>
                                        </form>
                                        <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn-action heart" title="أضف إلى المفضلة">
                                                <ion-icon name="heart-outline"></ion-icon>
                                            </button>
                                        </form>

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
                @else
                    <p class="text-center text-muted">لا توجد منتجات في هذه الفئة حالياً.</p>
        @endif
    </div></div></div> </div>
@endsection
