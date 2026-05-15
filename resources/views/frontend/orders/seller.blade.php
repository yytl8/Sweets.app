@extends('layouts.app1')
@section('title', 'تفاصيل الطلب')

@section('content')
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2>تم استلام طلبك بنجاح</h2>
            <p class="text-success fs-5">شكراً لك! تم دفع الطلب رقم <strong>#{{ $order->id }}</strong> بنجاح.</p>
            </div>

        <!-- بيانات الطلب -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-light fw-bold">معلومات الطلب</div>
                    <div class="card-body">
                        <p><strong>رقم الطلب:</strong> #{{ $order->id }}</p>
                        <p><strong>تاريخ الطلب:</strong> {{ $order->created_at->format('Y-m-d H:i') }}
                        </p>
                        <p><strong>حالة الطلب:</strong> {{ $order->status }}</p>
                        <p><strong>حالة الدفع:</strong>
                            @if ($order->payment_status === 'paid')
                                <span class="badge bg-success">مدفوع</span>
                            @else
                                <span class="badge bg-warning text-dark">لم يتم الدفع</span>
                            @endif
                            </p>
                        </div>
                    </div>
                </div>

            <!-- معلومات الدفع -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-light fw-bold">معلومات الدفع</div>
                    <div class="card-body">
                        @if ($order->payment)
                            <p><strong>طريقة الدفع:</strong> {{ ucfirst($order->payment->method) }}
                            </p>
                            <p><strong>المرجع:</strong> {{ $order->payment->reference }}</p>
                            <p><strong>تاريخ الدفع:</strong>
                                {{ $order->payment->created_at->format('Y-m-d H:i') }}</p>
                            @if ($order->payment->screenshot)
                                <p><strong>صورة الدفع:</strong></p>
                                <img src="{{ asset('storage/' . $order->payment->screenshot) }}"
                                    alt="صورة الدفع" width="200" class="rounded border">
                            @endif
                        @else
                            <p class="text-danger">لا توجد معلومات دفع مرتبطة بهذا الطلب.</p>

                        @endif
                        </div>
                    </div>
                </div>
            </div>

        <!-- تفاصيل المنتجات -->
        <div class="card shadow">
            <div class="card-header bg-light fw-bold">تفاصيل المنتجات</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>المنتج</th>
                            <th class="text-center">الكمية</th>
                            <th class="text-center">السعر</th>
                            <th class="text-center">الإجمالي</th>
                            </tr>
                        </thead>
                    <tbody>
                        @foreach ($order->orderItems as $item)
                            <tr>
                                <td>{{ $item->product->name ?? 'منتج محذوف' }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-center">{{ number_format($item->price, 2) }}
                                    ر.س</td>
                                <td class="text-center">
                                    {{ number_format($item->price * $item->quantity, 2) }} ر.س</td>
                                </tr>
                        @endforeach
                        <tr>
                            <td colspan="3" class="text-end fw-bold">الإجمالي الكلي</td>
                            <td class="text-center fw-bold">
                                {{ number_format($order->total_price, 2) }} ر.س</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
@endsection



@if (auth()->user()->wallet &&
                    auth()->user()->wallet->balance >= $order->total_price &&
                    $order->payment_status !== 'مدفوع')
                <form action="{{ route('wallet.pay') }}" method="POST">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <button type="submit" class="btn btn-primary btn-print">
                        <i class="fa fa-wallet me-1"></i> الدفع من المحفظة (رصيدك:
                        {{ number_format(auth()->user()->wallet->balance, 2) }} ر.س)
                    </button>
                </form>
            @elseif($order->payment_status !== 'مدفوع')
                <p class="text-danger mt-2">رصيد محفظتك غير كافٍ لإتمام عملية الدفع.</p>
            @endif
