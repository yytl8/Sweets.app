@extends('layouts.admin')
@section('content')
    <div class="container py-4" dir="rtl">
        <div class="card bg-white shadow-soft rounded-3 p-4 mb-5">

            <div class="row g-4 align-items-center">
                <!-- صورة المنتج -->
                <div class="col-md-6 d-flex justify-content-center">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                        class="img-fluid rounded-3 soft-shadow  mb-5"
                        style="max-height: 400px; object-fit: cover; width: 100%;">
                </div>

                <!-- تفاصيل المنتج -->
                <div class="col-md-6 card bg-white shadow-soft rounded-3 p-4 mb-5 text-center">
                    <h1 class="h3 fw-bold text-primary mb-3">
                        <i class="fas fa-box-open me-2"></i> {{ $product->name }}
                    </h1>
                    <p class="text-muted fs-6 mb-3">
                        <i class="fas fa-tags me-2"></i> التصنيف: {{ $product->category->name ?? 'غير مصنف' }}
                    </p>
                    <h4 class="text-success fw-bold mb-3">
                        <i class="fas fa-dollar-sign me-2"></i> {{ $product->price }} ريال
                    </h4>
                    <p class="text-muted mb-4">
                        <i class="fas fa-info-circle me-2"></i> {{ $product->description }}
                    </p>

                    <!-- التقييمات -->
                    <div class="mb-3 card bg-white shadow-soft rounded-3 p-4 mb-5">
                        <p class="mb-1">
                            <i class="fas fa-users me-2"></i> عدد التقييمات:
                            <span class="fw-semibold">{{ $product->reviews->count() }}</span>
                        </p>
                        @php $avgRating = round($product->reviews->avg('rating'), 1); @endphp
                        <p>
                            <i class="fas fa-star me-2"></i> التقييم العام:
                            @if ($avgRating > 0)
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star me-1 {{ $i <= $avgRating ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                                <span class="ms-2 text-secondary fw-semibold">{{ $avgRating }}/5</span>
                            @else
                                <span class="text-muted">لم يتم التقييم بعد</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- تعليقات العملاء -->
            <div class="mt-5 card bg-white shadow-soft rounded-3 p-4 mb-5">
                <h4 class="fw-semibold mb-4">
                    <i class="fas fa-comments me-2"></i> تعليقات العملاء
                </h4>
                @forelse ($product->reviews as $review)
                    <div class="bg-light rounded-3 p-3 mb-3 soft-shadow">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <strong class="text-primary">
                                    <i class="fas fa-user me-1"></i> {{ $review->user->name }}
                                </strong>
                                <span class="text-muted ms-2">
                                    <i class="fas fa-clock me-1"></i>{{ $review->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <div>
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }} me-1"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="mb-0 text-secondary text-dark">
                            <i class="fas fa-quote-left me-2 text-primary"></i>{{ $review->comment }}
                        </p>
                    </div>
                @empty
                    <p class="text-muted">
                        <i class="fas fa-info-circle me-2"></i> لا توجد تعليقات حتى الآن.
                    </p>
                @endforelse
            </div>
        </div>
    </div>

    <style>
        .soft-shadow {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
    </style>
@endsection
