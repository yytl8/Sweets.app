@extends('layouts.admins')
@section('content')
    <div class="container mt-4" dir="rtl">
        <h3 class="mb-4"><i class="fas fa-file-invoice-dollar me-2 text-primary"></i>طلبات الاشتراك من البائعين</h3>
        <div class="card shadow-soft rounded-4">
            <div class="card-body p-0">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th><i class="fas fa-store"></i> المتجر</th>
                            <th><i class="fas fa-credit-card"></i> الطريقة</th>
                            <th><i class="fas fa-money-bill-wave"></i> المبلغ</th>
                            <th><i class="fas fa-info-circle"></i> الحالة</th>
                            <th><i class="fas fa-calendar-alt"></i> تاريخ الإنشاء</th>
                            <th><i class="fas fa-cogs"></i> الإجراءات</th>
                            </tr>
                        </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td>{{ $payment->store->name ?? '-' }}</td>
                                <td>{{ $payment->payment_method }}</td>
                                <td>{{ $payment->amount }} ر.س</td>
                                <td>
                                    <span
                                        class="badge
                                @if ($payment->status == 'approved') bg-success
                                @elseif($payment->status == 'rejected') bg-danger
                                @else bg-warning text-dark @endif">
                                        {{ $payment->status }}
                                        </span>
                                    </td>
                                <td>{{ $payment->created_at->format('Y-m-d') }}</td>
                                <td>
                                    @if ($payment->status == 'pending')
                                        <form action="{{ route('admin.asubscriptions.approve', $payment->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            <button class="btn btn-success btn-sm"><i
                                                    class="fas fa-check"></i> قبول</button>
                                            </form>
                                        <form
                                            action="{{ route('admin.asubscriptions.reject', $payment->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button class="btn btn-danger btn-sm"><i
                                                    class="fas fa-times"></i> رفض</button>
                                            </form>
                                    @else
                                        <em><i class="fas fa-check-circle text-muted"></i> تمت المعالجة</em>
                                    @endif
                                    </td>
                                </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
@endsection
