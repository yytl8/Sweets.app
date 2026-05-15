@extends('layouts.admins')
@section('content')
    <div class="container py-4" dir="rtl">
        <h2 class="mb-4">
            <i class="fas fa-shopping-cart text-primary me-2"></i> الطلبات
        </h2>

        <div class="card shadow rounded-4">
            <div class="card-body p-0">
                <table class="table table-hover text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-user"></i> المستخدم</th>
                            <th><i class="fas fa-money-bill"></i> الإجمالي</th>
                            <th><i class="fas fa-info-circle"></i> الحالة</th>
                            <th><i class="fas fa-calendar-alt"></i> تاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->user->name ?? '-' }}</td>
                                <td>{{ number_format($order->total_price) }} ريال</td>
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
                                        @endphp
                                        <p>المتجر: <strong>{{ $item->product->store->name ?? '-' }}</strong></p>
                                        <p>الحالة: <span class="{{ $statusClass }}"><i class="bi bi-info-circle"></i>
                                                {{ $statusText }}</span></p>
                                    @endforeach
                                </td>
                                <td>{{ $order->created_at->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
