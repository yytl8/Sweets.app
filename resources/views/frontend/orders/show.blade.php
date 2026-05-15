@extends('layouts.app1')
@section('title', 'تفاصيل الطلب وتأكيد الدفع')
@push('styles')
    <style>
        @media print {
            .btn-print {
                display: none;
            }
        }
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
@endpush
@section('content')
    <div class="container py-5">
        <!-- رسالة الدفع -->
        @if ($order->status !== 'canceled' && $order->payment_status === 'paid')
            <div class="alert alert-success text-center fw-bold">
                <i class="fa-solid fa-circle-check"></i>
                تم الدفع بنجاح لهذا الطلب. رقم الطلب: <strong>#{{ $order->id }}</strong>
            </div>
        @endif
        <h2 class="mb-4 text-center"><i class="fa-solid fa-receipt"></i> تفاصيل الطلب</h2>
        <div class="soft-ui-separator"></div>
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted"><i class="fa-solid fa-user"></i> المستخدم</h6>
                        <p class="mb-0">{{ $order->user->name ?? 'غير معروف' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted"><i class="fa-solid fa-calendar"></i> تاريخ الطلب</h6>
                        <p class="mb-0">{{ $order->created_at->format('d-m-Y') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted"><i class="fa-solid fa-info-circle"></i> حالة الطلب</h6>
                        <p class="mb-0">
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
                                        'pending' => '<i class="fa-solid fa-clock"></i> قيد المراجعة',
                                        'processing' => '<i class="fa-solid fa-spinner"></i> جار المعالجة',
                                        'shipped' => '<i class="fa-solid fa-truck"></i> تم الشحن',
                                        'delivered' => '<i class="fa-solid fa-check-double"></i> تم التسليم',
                                        'completed' => '<i class="fa-solid fa-check-double"></i> مكتمل',
                                        'canceled' => '<i class="fa-solid fa-xmark"></i> ملغى',
                                        default => '<i class="fa-solid fa-question"></i> غير معروف',
                                    };
                                @endphp
                                <span class="{{ $statusClass }}">{!! $statusText !!}</span>
                            @endforeach
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted"><i class="fa-solid fa-money-bill-wave"></i> الدفع</h6>
                        <p class="mb-0">
                            @if ($order->payment_status === 'paid')
                                <span class="badge bg-success"><i class="fa-solid fa-check"></i> مدفوع</span>
                            @else
                                <span class="badge bg-danger"><i class="fa-solid fa-xmark"></i> غير مدفوع</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- تفاصيل الدفع -->
        @if ($order->payment)
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light fw-bold"><i class="fa-solid fa-credit-card"></i> بيانات الدفع</div>
                <div class="card-body">
                    <p><strong>طريقة الدفع:</strong> {{ ucfirst($order->payment->method) }}</p>
                    <p><strong>رقم المرجع:</strong> {{ $order->payment->reference }}</p>
                    @if ($order->payment->screenshot)
                        <p><strong><i class="fa-solid fa-image"></i> صورة التحويل:</strong></p>
                        <img src="{{ asset('storage/' . $order->payment->screenshot) }}" width="200"
                            class="rounded shadow">
                    @endif
                    @if ($order->payment->seller_notes)
                        <p class="mt-3"><strong><i class="fa-solid fa-note-sticky"></i> ملاحظات:</strong>
                            {{ $order->payment->seller_notes }}</p>
                    @endif
                </div>
            </div>
        @endif
        <!-- المنتجات -->
        <div class="card shadow">
            <div class="card-header bg-light fw-bold"><i class="fa-solid fa-box-open"></i> تفاصيل المنتجات</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>المنتج</th>
                                <th class="text-center"><i class="fa-solid fa-tag"></i> السعر</th>
                                <th class="text-center"><i class="fa-solid fa-list-ol"></i> الكمية</th>
                                <th class="text-center"><i class="fa-solid fa-calculator"></i> الإجمالي</th>
                                <th class="text-center"><i class="fa-solid fa-info"></i> الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->orderItems as $item)
                                <tr>
                                    <td class="d-flex align-items-center gap-3">
                                        <img src="{{ asset('storage/' . ($item->product->image ?? 'default.png')) }}"
                                            class="rounded" width="50" height="50" alt="صورة المنتج">
                                        <div>
                                            {{ $item->product->name ?? 'منتج محذوف' }}
                                            <br><small class="text-muted"><i class="fa-solid fa-store"></i> المتجر:
                                                {{ $item->product->store->name ?? 'غير متوفر' }}</small>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        {{ number_format($item->price, 2) }} ريال</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-center">
                                        {{ number_format($item->price * $item->quantity) }} ريال</td>
                                    <td class="text-center">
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
                                                'pending' => '<i class="fa-solid fa-clock"></i> قيد المراجعة',
                                                'processing' => '<i class="fa-solid fa-spinner"></i> جار المعالجة',
                                                'shipped' => '<i class="fa-solid fa-truck"></i> تم الشحن',
                                                'delivered' => '<i class="fa-solid fa-check-double"></i> تم التسليم',
                                                'completed' => '<i class="fa-solid fa-check-double"></i> مكتمل',
                                                'canceled' => '<i class="fa-solid fa-xmark"></i> ملغى',
                                                default => '<i class="fa-solid fa-question"></i> غير معروف',
                                            };
                                        @endphp
                                        <span class="{{ $statusClass }}">{!! $statusText !!}</span>
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="3" class="text-end fw-bold">الإجمالي الكلي:</td>
                                <td class="text-center fw-bold">
                                    {{ number_format($order->total_price) }} ريال</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- أزرار -->
        <div class="mt-4 d-flex gap-2 justify-content-center">
            @auth
                @if (auth()->user()->wallet &&
                        auth()->user()->wallet->balance >= $order->total_price &&
                        $order->payment_status !== 'paid')
                    <form action="{{ route('wallet.pay') }}" method="POST">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <button type="submit" class="btn btn-primary btn-print">
                            <i class="fa fa-wallet me-1"></i>
                            الدفع من المحفظة (رصيدك: {{ number_format(auth()->user()->wallet->balance, 2) }} ريال)
                        </button>
                    </form>
                @elseif($order->payment_status !== 'paid')
                    <p class="text-danger text-center mt-2">رصيد محفظتك غير كافٍ لإتمام عملية الدفع.</p>
                @endif
                @if (auth()->user()->wallet &&
                        auth()->user()->wallet->balance >= $order->total_price &&
                        $order->payment_status !== 'paid')
                    ...
                @endif

                @if ($order->payment_status === 'paid' && $order->paid_at && now()->diffInMinutes($order->paid_at) <= 5)
                    <form action="{{ route('wallet.undo') }}" method="POST">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <button type="submit" class="btn btn-danger btn-sm">التراجع عن الدفع</button>
                    </form>
                @endif
            @endauth
            <a href="#" onclick="window.print()" class="btn btn-outline-primary btn-print"><i
                    class="fa fa-print me-1"></i> طباعة</a>
            <a href="{{ route('orders.pdf', $order->id) }}" class="btn btn-outline-success btn-print"><i
                    class="fa fa-file-pdf-o me-1"></i> تحميل PDF</a>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-print"><i class="fa fa-arrow-left me-1"></i>
                رجوع للطلبات</a>
        </div>
    </div>
@endsection
@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'نجاح',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
@endif

@if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'خطأ',
            text: '{{ session('error') }}',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
@endif
@push('scripts')
    <script>
        document.querySelectorAll('form[action="{{ route('wallet.pay') }}"]').forEach(form => {
            form.addEventListener('submit', function() {
                this.querySelector('button[type="submit"]').disabled = true;
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.1/dist/sweetalert2.all.min.js"></script>
@endpush
