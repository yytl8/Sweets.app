@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">سجل اشتراكات المتجر</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>المبلغ</th>
                <th>طريقة الدفع</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($subscriptions as $sub)
                <tr>
                    <td>{{ $sub->created_at->format('Y-m-d') }}</td>
                    <td>{{ number_format($sub->amount, 2) }} ر.س</td>
                    <td>{{ $sub->payment_method }}</td>
                    <td>
                        <span class="badge bg-{{ $sub->status === 'completed' ? 'success' : 'danger' }}">
                            {{ $sub->status }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">لا توجد اشتراكات مسجلة</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
