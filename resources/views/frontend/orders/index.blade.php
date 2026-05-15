@extends('layouts.app1')
@section('title', 'طلباتي')
@section('content')
    <div class="container py-5">
        <h2 class="text-center mb-4">طلباتي</h2>
        <div class="soft-ui-separator"></div>
        @forelse($orders as $order)
            <div class="card mb-4 shadow-sm">
                <div class="card-header d-flex justify-content-between bg-light">
                    <div>
                        <strong>
                            <i class="bi bi-receipt-cutoff"></i> طلب رقم: #{{ $order->id }}
                        </strong> |
                        <span class="text-muted">
                            <i class="bi bi-calendar"></i> {{ $order->created_at->format('Y-m-d') }}
                        </span>
                    </div>
                    <div>
                        <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning text-dark' }}">
                            <i class="bi bi-currency-dollar"></i>
                            {{ $order->payment_status === 'paid' ? 'مدفوع' : 'غير مدفوع' }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><i class="bi bi-person-fill"></i> <strong>العميل:</strong>
                                {{ $order->user->name ?? 'غير معروف' }}</p>
                            <p><i class="bi bi-envelope-fill"></i> <strong>البريد الإلكتروني:</strong>
                                {{ $order->user->email ?? 'غير معروف' }}</p>
                            <p><i class="bi bi-cash-stack"></i> <strong>الإجمالي:</strong>
                                {{ number_format($order->total_price, 2) }} ريال</p>
                        </div>
                        <div class="col-md-6">
                            @foreach ($order->orderItems as $item)
                                <div class="border rounded p-2 mb-2">
                                    <p><i class="bi bi-bag-fill"></i> منتج: {{ $item->product->name ?? 'محذوف' }}</p>
                                    <p><i class="bi bi-123"></i> الكمية: {{ $item->quantity }}</p>
                                    <p><i class="bi bi-tag-fill"></i> السعر: {{ number_format($item->price) }} ريال</p>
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
                                    <p>الحالة: <span class="{{ $statusClass }}"><i class="bi bi-info-circle"></i>
                                            {{ $statusText }}</span></p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> عرض التفاصيل
                        </a>
                        @if ($order->payment_status !== 'paid')
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST"
                                onsubmit="return confirm('هل أنت متأكد من حذف الطلب؟');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> حذف الطلب
                                    </button>
                                </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> لا توجد طلبات حتى الآن.
            </div>
        @endforelse
        <div class="d-flex justify-content-center mt-4">
            {{ $orders->links() }}
        </div>
    </div>
@endsection
