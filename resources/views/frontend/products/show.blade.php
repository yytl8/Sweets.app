@extends('layouts.app1')

@section('content')
    <div class="container">
        <div class="card shadow-sm p-4 mb-4">
            <div class="text-center mb-3">
                <h1 class="text-primary">{{ $product->name }}</h1>
                <p class="text-muted">التصنيف: {{ $product->category->name ?? 'غير مصنف' }}</p>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6 text-center mb-3">
                        <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid product-image"
                            alt="{{ $product->name }}">
                    </div>
                    <div class="col-md-6">
                        <h4>اسم المتجر: {{ $product->store->name }}</h4>
                        <div class="price-box text-center">
                                    <p class="price text-center">{{ number_format($product->price) }} ريال
                                    </p>
                                    @if ($product->discount)
                                        <del>{{ number_format($product->price + $product->discount) }} ريال</del>
                                    @endif
                                </div>
                        <p>{{ $product->description }}</p>

                        <p>عدد التقييمات: {{ $product->reviews->count() }}</p>
                        @php $avgRating = round($product->reviews->avg('rating'), 1); @endphp
                        <p>التقييم العام:
                            @if ($avgRating > 0)
                                @for ($i = 1; $i <= 5; $i++)
                                    <span class="fa fa-star {{ $i <= $avgRating ? 'text-warning' : 'text-muted' }}"></span>
                                @endfor
                                <span class="ms-2 text-secondary">{{ $avgRating }}/5</span>
                            @else
                                <span class="text-muted">لم يتم التقييم بعد</span>
                            @endif
                        </p>

                        @auth
                            <form action="{{ route('orders.direct') }}" method="POST" class="mb-2">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="number" name="quantity" min="1" value="1" class="form-control my-2">
                                <button class="btn btn-primary w-100">اطلب الآن مباشرة</button>
                            </form>

                            @auth
                                <form action="{{ route('cart.toggle', $product->id) }}" method="POST" class="mb-2">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-primary w-100">
                                        @if (auth()->user()->cart->contains($product->id))
                                            <i class="fa fa-shopping-cart"></i> إزالة من السلة
                                        @else
                                            <i class="fa fa-shopping-cart"></i> أضف إلى السلة
                                        @endif
                                    </button>
                                </form>
                            @endauth

                            @auth
                                <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="mb-2">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        @if (auth()->user()->wishlist->contains($product->id))
                                            <i class="fa fa-heart"></i> إزالة من المفضلة
                                        @else
                                            <i class="fa fa-heart-o"></i> أضف إلى المفضلة
                                        @endif
                                    </button>
                                </form>
                            @endauth

                            <div class="mt-3">
                                <a href="https://wa.me/?text={{ urlencode(route('product.show', $product->id)) }}"
                                    class="btn btn-success w-100 mb-1" target="_blank">مشاركة عبر واتساب</a>
                                <a href="mailto:?subject=منتج رائع&body={{ urlencode(route('product.show', $product->id)) }}"
                                    class="btn btn-info w-100">مشاركة عبر البريد</a>
                            </div>
                        @endauth
                    </div>
                </div>

                <!-- التقييمات -->
                <div class="mt-5">
                    <h4><i class="fas fa-comments me-2 text-primary"></i>التعليقات</h4>
                    @foreach ($product->reviews as $review)
                        <div class="border p-3 mb-3 rounded bg-light position-relative">
                            <div class="d-flex justify-content-between mb-1">
                                <div>
                                    <strong class="text-primary"><i
                                            class="fas fa-user me-1"></i>{{ $review->user->name }}</strong>
                                    <span class="text-muted ms-2"><i
                                            class="fas fa-clock me-1"></i>{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                <div>
                                    @if ($avgRating > 0)
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span
                                                class="fa fa-star {{ $i <= $avgRating ? 'text-warning' : 'text-muted' }}"></span>
                                        @endfor
                                        <span class="ms-2 text-secondary">{{ $avgRating }}/5</span>
                                    @else
                                        <span class="text-muted">لم يتم التقييم بعد</span>
                                    @endif
                                </div>
                            </div>
                            <p class="mb-2"><i class="fas fa-quote-left me-2 text-dark"></i>{{ $review->comment }}</p>

                            @auth
                                @if ($review->user_id === auth()->id())
                                    <form method="POST" class="delete-review-form d-inline"
                                        data-review-id="{{ $review->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger delete-review-btn"
                                            onclick="deleteReview({{ $review->id }})">
                                            <i class="fa fa-trash"></i> حذف
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    @endforeach
                </div>

                <!-- نموذج التقييم -->
                <div id="review-form-container">
                    @auth
                        @php
                            $alreadyReviewed = $product
                                ->reviews()
                                ->where('user_id', auth()->id())
                                ->exists();
                        @endphp
                        @if (!$alreadyReviewed)
                            @include('frontend.products.review_form', ['product' => $product])
                        @else
                            <div class="alert alert-info mt-4 text-center text-dark">
                                لقد قمت بتقييم هذا المنتج مسبقاً. يمكنك حذف التقييم لإضافة تقييم جديد.
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <style>
        .product-image {
            max-height: 400px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('#star-rating .fa-star');
            const ratingInput = document.getElementById('rating');

            stars.forEach(star => {
                star.addEventListener('mouseover', function() {
                    highlightStars(this.dataset.index);
                });
                star.addEventListener('mouseout', function() {
                    highlightStars(ratingInput.value);
                });
                star.addEventListener('click', function() {
                    ratingInput.value = this.dataset.index;
                    highlightStars(this.dataset.index);
                });
            });

            function highlightStars(rating) {
                stars.forEach(star => {
                    const index = star.dataset.index;
                    if (index <= rating) {
                        star.classList.add('text-warning');
                        star.classList.remove('text-muted');
                    } else {
                        star.classList.add('text-muted');
                        star.classList.remove('text-warning');
                    }
                });
            }
        });

        function deleteReview(reviewId) {
            if (!confirm('هل أنت متأكد من حذف التقييم؟')) return;
            const form = document.querySelector(`.delete-review-form[data-review-id="${reviewId}"]`);
            const reviewElement = form.closest('.border');

            fetch("{{ url('/reviews') }}/" + reviewId, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        _method: 'DELETE'
                    })
                })
                .then(response => {
                    if (response.ok) {
                        reviewElement.remove();
                    } else {
                        alert('حدث خطأ أثناء حذف التقييم.');
                    }
                });
        }
    </script>
@endsection
