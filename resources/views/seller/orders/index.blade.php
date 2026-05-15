@extends('layouts.admin')
@section('title', 'طلباتي')

@section('content')
    <div class="container py-4" dir="rtl">
        <h2 class="mb-4 fw-bold text-gradient text-primary text-center">
            <i class="fas fa-box-open me-2"></i> قائمة الطلبات
        </h2>

        @if ($orders->isEmpty())
            <div class="alert alert-info text-center shadow-sm">
                <i class="fas fa-info-circle me-2"></i> لا توجد طلبات حالياً.
            </div>
        @else
            <div class="table-responsive shadow rounded bg-white p-3">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th>#</th>
                            <th><i class="fas fa-user"></i> العميل</th>
                            <th><i class="fas fa-boxes"></i> المنتجات</th>
                            <th><i class="fas fa-clipboard-check"></i> حالة الطلب</th>
                            <th><i class="fas fa-credit-card"></i> الدفع</th>
                            <th><i class="fas fa-money-bill-wave"></i> الإجمالي</th>
                            <th><i class="fas fa-cogs"></i> إدارة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            @php
                                $sellerItems = $order->orderItems->filter(
                                    fn($item) => $item->product->seller_id == auth()->id(),
                                );
                            @endphp
                            @if ($sellerItems->count())
                                <tr>
                                    <td class="fw-bold text-primary">{{ $order->id }}</td>
                                    <td>{{ $order->user->name ?? 'غير معروف' }}</td>
                                    <td>
                                        @php
                                            $totalQuantity = $sellerItems->sum('quantity');
                                            $totalPrice = $sellerItems->sum(function ($item) {
                                                return $item->quantity * $item->price;
                                            });
                                        @endphp
                                        <div class="mt-3 p-3 border-top bg-white shadow-sm rounded">
                                            <p class="mb-2 text-sm text-dark">
                                                <i class="fas fa-box-open text-info me-1"></i>
                                                <strong>إجمالي المنتجات:</strong> {{ $totalQuantity }}
                                            </p>
                                            <p class="mb-0 text-sm text-dark">
                                                <i class="fas fa-money-bill-wave text-success me-1"></i>
                                                <strong>إجمالي السعر:</strong> {{ number_format($totalPrice) }} ريال
                                            </p>
                                        </div>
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
                                                    default => 'badge bg-secondary', // للتعامل مع أي قيمة غير متوقعة
                                                };

                                                $statusText = match ($status) {
                                                    'pending' => 'قيد المراجعة',
                                                    'processing' => 'جار المعالجة',
                                                    'shipped' => 'تم الشحن',
                                                    'delivered' => 'تم التسليم',
                                                    'completed' => 'مكتمل',
                                                    'canceled' => 'ملغى',
                                                    default => 'غير معروف', // أيضًا هنا
                                                };
                                            @endphp


                                            <span class="{{ $statusClass }}">{{ $statusText }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if ($order->payment_status === 'paid')
                                            <span class="badge bg-success">مدفوع</span>
                                        @else
                                            <span class="badge bg-danger">غير مدفوع</span>
                                        @endif
                                    </td>
                                    <td class="text-success fw-bold">
                                        {{ number_format($sellerItems->sum(fn($item) => $item->price * $item->quantity), 2) }}
                                        ريال
                                    </td>
                                    <td>
                                        @php
                                            $statusOptions = [
                                                'pending' => [
                                                    'label' => 'قيد الانتظار',
                                                    'icon' => 'fas fa-hourglass-half',
                                                ],
                                                'processing' => ['label' => 'جار المعالجة', 'icon' => 'fas fa-cogs'],
                                                'shipped' => ['label' => 'تم الشحن', 'icon' => 'fas fa-truck'],
                                                'delivered' => ['label' => 'تم التسليم', 'icon' => 'fas fa-box-open'],
                                                'completed' => ['label' => 'مكتمل', 'icon' => 'fas fa-check-circle'],
                                                'canceled' => ['label' => 'ملغى', 'icon' => 'fas fa-times-circle'],
                                            ];
                                        @endphp

                                        @foreach ($sellerItems as $item)
                                            <form action="{{ route('orderItems.updateStatus', $item->id) }}" method="POST"
                                                class="mb-2">
                                                @csrf
                                                @method('PATCH')
                                                <div class="input-group input-group-sm">
                                                    <select name="status" class="form-select"
                                                        onchange="this.form.submit()">
                                                        @foreach ($statusOptions as $value => $option)
                                                            <option value="{{ $value }}"
                                                                {{ $item->status == $value ? 'selected' : '' }}>
                                                                {{ $option['label'] }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </form>
                                        @endforeach

                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
