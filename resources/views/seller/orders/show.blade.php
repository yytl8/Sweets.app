@extends('layouts.admin')

@section('content')
    <div class="container" style="margin-top: 20px;" dir="rtl">
         <h2 class="fw-bold text-primary mb-4"><i class="fas fa-receipt"></i> تفاصيل الطلب #{{ $order->id }}</h2>
        <div class="row">
            <div class="col-md-6">
                <h4><i class="fas fa-user"></i> معلومات العميل</h4>
                <ul class="list-group">
                <li class="list-group-item"><i class="fas fa-user-circle"></i> <strong>الاسم:</strong>
                    {{ $order->user->name ?? '---' }}</li>
                <li class="list-group-item"><i class="fas fa-envelope"></i> <strong>البريد الإلكتروني:</strong>
                    {{ $order->user->email ?? '---' }}</li>
                <li class="list-group-item"><i class="fas fa-phone"></i> <strong>الهاتف:</strong>
                    {{ $order->user->phone ?? '---' }}</li>
            </ul>
            </div>
            <div class="col-md-6">
                <h4><i class="fas fa-info-circle"></i> معلومات الطلب</h4>
                <ul class="list-group">
                    <li class="list-group-item"><i class="fas fa-calendar-alt"></i> <strong>تاريخ الطلب:</strong>
                    {{ $order->created_at->format('Y-m-d H:i') }}</li>
                <li class="list-group-item"><i class="fas fa-money-bill-wave"></i> <strong>الإجمالي:</strong>
                    {{ number_format($order->total_price) }} ريال</li>
                    <li class="list-group-item"><i class="fas fa-truck"></i> <strong>الحالة:</strong>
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
                    </li>
                    <li class="list-group-item"><i class="fas fa-check-circle"></i> <strong>تأكيد الدفع:</strong>
                        @if ($order->payment_status === 'paid')
                            <span class="badge bg-success">مدفوع</span>
                        @else
                            <span class="badge bg-danger">غير مدفوع</span>
                        @endif
                    </li>
                </ul>
            </div>
        </div>

        <h4 class="mt-4">تفاصيل المنتجات</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>الكمية</th>
                    <th>السعر</th>
                    <th>الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->product->name ?? '---' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->product->price ?? 0) }} ريال</td>
                        <td>{{ number_format($item->quantity * ($item->product->price ?? 0)) }} ريال</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            <a href="{{ route('seller.orders.index') }}" class="btn btn-primary">الرجوع إلى قائمة الطلبات</a>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('#ordersTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Arabic.json"
                }
            });
        });
        $(document).ready(function() {
            $('#confirmPaymentBtn').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'هل أنت متأكد؟',
                    text: "سيتم تأكيد الدفع لهذا الطلب.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'نعم، تأكيد'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#confirmPaymentForm').submit();
                    }
                });
            });
        });
        $(document).on('click', '.delete-order', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "لا يمكنك التراجع عن هذا الإجراء!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'نعم، احذفها!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
