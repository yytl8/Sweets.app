@extends('layouts.admin')
@section('title', 'لوحة التحكم')

<head>

    <style>
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .card-header h2 {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .table th,
        .table td {
            text-align: center;
            vertical-align: middle;
        }
    </style>
</head>

@section('content')
    <div class="main-container" dir="rtl">
        <div class="main-title">
            @if (!Auth::guard('seller')->user()->store)
                <div class=" p-4 card mb-4 bg-white">
                    <p class="text-center text-dark">لم تقم بإضافة بيانات المتجر بعد.
                    </p>
                    <a href="{{ route('seller.store.create') }}" class="soft-button text-center">
                        اضف بيانات المتجر
                    </a>
                </div>
            @endif

        </div>
        <div class="main-title">
            @if (session('warning'))
                <div class="alert alert-warning">
                    {{ session('warning') }}

                </div>
            @endif
        </div>

        <!-- ======================= الكروت ================== -->
        <div class="cardBox">
            <div class="card">
                <div>
                    <div class="numbers">{{ $productsCount }}</div>
                    <div class="cardName">عدد المنتجات</div>
                </div>
                <div class="iconBx">
                    <ion-icon name="cube-outline"></ion-icon>
                </div>
            </div>
            <div class="card">
                <div>
                    <div class="numbers">{{ $ordersCount }}</div>
                    <div class="cardName">عدد الطلبات</div>
                </div>
                <div class="iconBx">
                    <ion-icon name="cart-outline"></ion-icon>
                </div>
            </div>
            <div class="card">
                <div>
                    <div class="numbers">{{ number_format($seller->wallet->balance ?? 0) }} ريال</div>
                    <div class="cardName">رصيد المحفظة</div>
                </div>
                <div class="iconBx">
                    <ion-icon name="cash-outline"></ion-icon>
                </div>
            </div>
            <div class="card">
                <div>
                    <div class="numbers">{{ $averageRating }}</div>
                    <div class="cardName">متوسط التقييم</div>
                </div>
                <div class="iconBx">
                    <ion-icon name="star-outline"></ion-icon>
                </div>
            </div>
        </div>
        <!-- ================ تفاصيل الطلبات ================= -->
        <div class="card mb-4 bg-white" dir="rtl">
            <div class="card-body">
                <div class="cardHeader d-flex justify-content-between align-items-center flex-column flex-md-row">
                    <h2 class="mb-3 mb-md-0"><i class="fas fa-receipt me-2"></i>أحدث الطلبات</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th><i class="fas fa-hashtag"></i> رقم الطلب</th>
                                <th><i class="fas fa-user"></i> العميل</th>
                                <th><i class="fas fa-coins"></i> المبلغ</th>
                                <th><i class="fas fa-credit-card"></i> طريقة الدفع</th>
                                <th><i class="fas fa-money-check-alt"></i> حالة الدفع</th>
                                <th><i class="fas fa-box"></i> حالة الطلب</th>
                                <th><i class="fas fa-calendar-alt"></i> تاريخ الطلب</th>
                                <th><i class="fas fa-cogs"></i> الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestOrders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->user->name ?? 'غير متوفر' }}</td>
                                    <td>ريال {{ number_format($order->total_price) }}</td>
                                    <td>
                                        <i class="fas fa-credit-card me-1"></i>
                                        {{ $order->payment->method ?? 'غير محددة' }}
                                    </td>
                                    <td>
                                        @if ($order->payment_status === 'paid')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i> مدفوع
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i> غير مدفوع
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @foreach ($order->orderItems as $item)
                                            @php
                                                $status = $item->status;
                                                $statusClass = match ($status) {
                                                    'pending' => 'badge bg-warning text-dark',
                                                    'processing' => 'badge bg-info text-white',
                                                    'shipped' => 'badge bg-primary',
                                                    'delivered', 'completed' => 'badge bg-success',
                                                    'canceled' => 'badge bg-danger',
                                                    default => 'badge bg-secondary',
                                                };
                                                $statusText = match ($status) {
                                                    'pending' => 'قيد المراجعة',
                                                    'processing' => 'جار المعالجة',
                                                    'shipped' => 'تم الشحن',
                                                    'delivered' => 'تم التسليم',
                                                    'completed' => 'مكتمل',
                                                    'canceled' => 'ملغى',
                                                    default => 'غير معروف',
                                                };
                                                $statusIcon = match ($status) {
                                                    'pending' => 'fas fa-clock',
                                                    'processing' => 'fas fa-cogs',
                                                    'shipped' => 'fas fa-truck',
                                                    'delivered', 'completed' => 'fas fa-check',
                                                    'canceled' => 'fas fa-times',
                                                    default => 'fas fa-question',
                                                };
                                            @endphp
                                            <span class="{{ $statusClass }}">
                                                <i class="{{ $statusIcon }} me-1"></i> {{ $statusText }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td>{{ $order->created_at->format('Y/m/d') }}</td>
                                    <td>
                                        <a href="{{ route('seller.orders.show', $order->id) }}"
                                            class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i> تفاصيل
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">لا توجد طلبات حديثة</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-center">
                <a href="{{ route('seller.categories.create') }}" class="soft-button">
                    <i class="fas fa-folder-plus me-1"></i> + فئة جديدة
                </a>
                <a href="{{ route('seller.products.create') }}" class="soft-button">
                    <i class="fas fa-plus me-1"></i> + منتج جديد
                </a>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    $(document).ready(function() {
    // Show success message if exists
    @if (session('success'))
        Swal.fire({
        icon: 'success',
        title: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 1500
        });
    @endif

    // Show error message if exists
    @if (session('error'))
        Swal.fire({
        icon: 'error',
        title: '{{ session('error') }}',
        showConfirmButton: false,
        timer: 1500
        });
    @endif
    });
    </script>
@endpush
