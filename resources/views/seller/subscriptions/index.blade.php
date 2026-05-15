@extends('layouts.admin')
@section('content')
    <div class="container mt-4" dir="rtl">
        <h3 class="mb-4 text-center fw-bold">
            <i class="fas fa-crown text-warning me-2"></i>
            اختر نوع الاشتراك
            </h3>
        <div class="row">
            @foreach ($subscriptions as $subscription)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 rounded-4 p-3"
                        style="background: #fcfcfc;">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-dark">
                                <i class="fas fa-gem text-primary me-2"></i>
                                {{ $subscription->name }}
                                </h5>
                            <h6 class="card-subtitle mb-3 text-muted">
                                <i class="fas fa-coins text-success me-2"></i>
                                {{ $subscription->price }} ريال /
                                {{ $subscription->duration }}
                                </h6>
                            <p class="card-text mb-2 text-dark">
                                <strong>
                                    <i
                                        class="fas fa-check-circle text-success me-2"></i>
                                    المميزات:
                                    </strong>
                                </p>
                            <ul class="ps-3">
                                @foreach (json_decode($subscription->features) as $feature)
                                    <li class="mb-1 text-dark">
                                        <i
                                            class="fas fa-circle-dot text-secondary me-1"></i>
                                        {{ $feature }}
                                        </li>
                                @endforeach
                                </ul>

                            @if ($store->subscription_id == $subscription->id)
                                <span class="badge bg-success px-3 py-2 mt-3 rounded-pill">
                                    <i class="fas fa-check-circle me-1"></i> الخطة
                                    الحالية
                                    </span>
                            @else
                                <form method="POST"
                                    action="{{ route('seller.subscriptions.subscribe', $subscription->id) }}">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-primary btn-sm w-100 mt-3 rounded-pill shadow-sm">
                                        <i class="fas fa-paper-plane me-1"></i>
                                        اشترك الآن
                                        </button>
                                    </form>
                            @endif
                            </div>
                        </div>
                    </div>
            @endforeach
            </div>
        </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'تم بنجاح',
                text: '{{ session('success') }}',
                confirmButtonText: 'حسناً'
            });
        @elseif (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'حدث خطأ',
                text: '{{ session('error') }}',
                confirmButtonText: 'حسناً'
            });
        @endif
    </script>
@endsection
