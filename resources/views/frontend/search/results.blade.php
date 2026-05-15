@extends('layouts.app1')
@section('content')
    <div class="container py-4">
        <h4 class="mb-4">نتائج البحث عن: <strong>{{ $query }}</strong></h4>

        {{-- عرض المنتجات --}}
        @if ($products->count())
            <h5 class="mb-3 text-primary">المنتجات المطابقة للبحث:</h5>
            <div class="product-grid mb-5">
                @foreach ($products as $product)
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
                                                <ion-icon name="bag-check-outline"></ion-icon>
                                            @else
                                                <ion-icon name="bag-add-outline"></ion-icon>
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
                                                <ion-icon name="heart"></ion-icon>
                                            @else
                                                <ion-icon name="heart-outline"></ion-icon>
                                            @endif
                                        </button>
                                    </form>
                                @endauth
                            </div>
                        </div>
                        <div class="showcase-content text-center">
                            <a href="{{ route('products.show', $product->id) }}">
                                <h3 class="fs-5 text-dark">{{ $product->name }}</h3>
                            </a>
                            <a href="#" class="showcase-category">
                                {{ $product->category->name ?? 'غير مصنّف' }}
                            </a>
                            <div class="showcase-rating text-center">
                                @php
                                    $rating = round($product->reviews_avg_rating);
                                @endphp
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
                                <p class="price text-center">{{ number_format($product->price) }} ريال</p>
                                @if ($product->discount)
                                    <del>{{ number_format($product->price + $product->discount) }} ريال</del>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- عرض المتاجر --}}
        @if ($stores->count())
            <h5 class="mb-3 text-success">المتاجر ذات الصلة:</h5>
            <div class="product-grid mb-5 d-flex flex-wrap justify-content-center gap-4">
                @foreach ($stores as $store)
                    <div class="showcase">
                        <div class="showcase-banner text-center">
                            <a href="{{ route('store.products', $store->seller_id) }}"
                                class="product-card position-relative d-inline-block">
                                <img src="{{ $store->logo ? asset('storage/' . $store->logo) : asset('images/default.png') }}"
                                    alt="{{ $store->name }} - default photo" class="product-img default-img" />
                                <img src="{{ $store->logo ? asset('storage/' . $store->logo) : asset('images/default.png') }}"
                                    alt="{{ $store->name }} - hover photo" class="product-img hover-img" />
                            </a>
                        </div>
                        <div class="showcase-content text-center">
                            <h5 class="card-title mt-2">{{ $store->name }}</h5>
                            <p class="card-text">{{ Str::limit($store->description, 100) }}</p>
                            <a href="{{ route('store.products', $store->seller_id) }}"
                                class="btn btn-sm btn-outline-primary mb-2">عرض المتجر</a>
                            <p><strong>التقييم:</strong>
                                @php
                                    $avgRating = round($store->products->flatMap->reviews->pluck('rating')->avg(), 1);
                                @endphp
                                @if ($avgRating > 0)
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                            class="fa {{ $i <= $avgRating ? 'fa-star text-warning' : 'fa-star-o text-muted' }}"></i>
                                    @endfor
                                    <span class="ms-2 text-secondary">{{ $avgRating }}/5</span>
                                @else
                                    <span class="text-muted">لم يتم التقييم بعد</span>
                                @endif
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- عرض الفئات --}}
        @if ($categories->count())
            <h5 class="mb-3 text-info">فئات المنتجات:</h5>
            <ul class="list-group mb-4">
                @foreach ($categories as $category)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $category->name }}</span>
                        <a href="{{ route('category.products', $category->id) }}"
                            class="btn btn-sm btn-outline-primary">عرض المنتجات</a>
                    </li>
                @endforeach
            </ul>
        @endif

        {{-- لا توجد نتائج --}}
        @if ($products->isEmpty() && $stores->isEmpty() && $categories->isEmpty())
            <div class="alert alert-warning">لم يتم العثور على نتائج.</div>
        @endif
    </div>
@endsection
