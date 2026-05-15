@extends('layouts.app1')

@section('content')
    <main>
        <div class="container my-5">
            <div class="container my-5">
                <div class="row gy-4 align-items-center">
                    <!-- صورة المتجر -->
                    <div class="col-12 col-md-4 text-center">
                        <img src="{{ $store->logo ? asset('storage/' . $store->logo) : asset('images/store-default.png') }}"
                            alt="شعار المتجر" class="img-fluid rounded shadow-sm" style="max-height: 250px;">
                    </div>
                    <!-- معلومات المتجر -->
                    <div class="col-12 col-md-8">
                        <h2 class="mb-3 text-center text-md-start">{{ $store->name }}</h2>
                        <p class="text-muted"><strong>الوصف:</strong> {{ $store->description ?? 'لا يوجد وصف متاح.' }}</p>
                        <p><strong>صاحب المتجر:</strong> {{ $store->seller->name ?? 'غير متوفر' }}</p>
                        <p><strong>عدد المنتجات:</strong> {{ $store->products->count() }}</p>
                        <p><strong>المدينة:</strong> {{ $store->city ?? 'غير محدد' }}</p>
                        <p><strong>رقم الهاتف:</strong> {{ $store->phone ?? 'غير متوفر' }}</p>
                        <p><strong>الموقع:</strong> {{ $store->location ?? 'غير محدد' }}</p>
                        <p><strong>التقييم العام:</strong>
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
                        <div class="text-center text-md-start">
                            <a href="{{ route('store.products', $store->seller_id) }}" class="btn btn-primary mt-3">
                                <i class="fa fa-eye me-1"></i> عرض المنتجات
                            </a>
                        </div>
                    </div>
                </div>
                <div class="soft-ui-separator"></div>

                <!-- قسم التقييمات -->
                <div class="mt-5">
                    <h4 class="mb-3">تقييمات العملاء</h4>
                    @php
                        $reviews = $store->products->flatMap->reviews->sortByDesc('created_at')->take(5);
                    @endphp
                    @forelse($reviews as $review)
                        <div class="border rounded p-3 mb-3 shadow-sm">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $review->user->name ?? 'مستخدم' }}</strong>
                                <small class="text-muted">{{ $review->created_at->format('Y-m-d') }}</small>
                            </div>
                            <div class="mb-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="fa {{ $i <= $review->rating ? 'fa-star text-warning' : 'fa-star-o text-muted' }}"></i>
                                @endfor
                            </div>
                            <p class="mb-0">{{ $review->comment }}</p>
                        </div>
                    @empty
                        <p class="text-muted">لا توجد تقييمات حتى الآن.</p>
                    @endforelse
                </div>
                <div class="soft-ui-separator"></div>
                <!-- أحدث المنتجات -->
                <div class="row">
                    @foreach ($store->products->sortByDesc('created_at')->take(4) as $product)
                        <div class="col-12 col-sm-6 col-md-3 mb-4">
                            <div class="card h-100 shadow-sm">
                                <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default.png') }}"
                                    class="card-img-top" alt="{{ $product->name }}"
                                    style="height: 180px; object-fit: cover;">
                                <div class="card-body text-center">
                                    <h6 class="card-title">{{ $product->name }}</h6>
                                    <p class="text-success fw-bold mb-0">
                                        {{ number_format($product->price, 2) }} ر.س</p>
                                    <a href="{{ route('products.show', $product->id) }}"
                                        class="btn btn-sm btn-outline-primary mt-2">تفاصيل</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="soft-ui-separator"></div>
                <div class="container my-5">
                    <div class="mb-3">
                        <label class="form-label d-block">التقييم</label>
                        <div id="star-rating" class="text-warning fs-4">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa fa-star-o star" data-value="{{ $i }}"></i>
                            @endfor
                        </div>
                        <input type="hidden" name="rating" id="rating" required>
                    </div>

                    <!-- نموذج التقييم -->
                    <div class="card shadow-sm mb-5">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">أضف تقييمك للمتجر</h5>
                        </div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            <form action="{{ route('store.review', $store->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <div class="mb-2">
                                        <label for="rating" class="form-label">التقييم</label>
                                        <div id="star-rating" class="mb-2">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="fa fa-star text-muted"
                                                    data-index="{{ $i }}"></span>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" id="rating" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">تعليق (اختياري)</label>
                                    <textarea name="comment" class="form-control" rows="3" placeholder="اكتب رأيك هنا..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane me-1"></i> إرسال
                                    التقييم</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </main>
@endsection
@push('scripts')
    <script>
        // لتمكين التفاعل مع النجوم
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('#star-rating .fa-star');
            const ratingInput = document.getElementById('rating');

            stars.forEach(star => {
                star.addEventListener('mouseover', function() {
                    const index = this.getAttribute('data-index');
                    highlightStars(index);
                });

                star.addEventListener('mouseout', function() {
                    const currentRating = ratingInput.value;
                    highlightStars(currentRating);
                });

                star.addEventListener('click', function() {
                    const index = this.getAttribute('data-index');
                    ratingInput.value = index; // تعيين القيمة المدخلة
                    highlightStars(index);
                });
            });

            // تمييز النجوم بناءً على التقييم
            function highlightStars(rating) {
                stars.forEach(star => {
                    const index = star.getAttribute('data-index');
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
    </script>
@endpush
