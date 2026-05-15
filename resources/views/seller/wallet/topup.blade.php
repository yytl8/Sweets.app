@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">تعبئة رصيد المحفظة</h4>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <form action="{{ route('seller.wallet.topup.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label for="amount">المبلغ (ر.س)</label>
            <input type="number" name="amount" id="amount" class="form-control" placeholder="أدخل المبلغ" required min="1">
        </div>

        <button type="submit" class="btn btn-primary">تأكيد التعبئة</button>
    </form>
</div>
@endsection
