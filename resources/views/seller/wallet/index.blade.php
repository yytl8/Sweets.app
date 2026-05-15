@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">محفظتي</h4>

    <div class="card mb-4">
        <div class="card-body">
            <h5>الرصيد الحالي: <span class="text-success">{{ number_format($wallet->balance, 2) }} ر.س</span></h5>
        </div>
    </div>

    <h5 class="mb-3">سجل العمليات</h5>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>العملية</th>
                <th>المبلغ</th>
                <th>التاريخ</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->description }}</td>
                    <td>{{ number_format($transaction->amount, 2) }} ر.س</td>
                    <td>{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">لا توجد عمليات حتى الآن.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
