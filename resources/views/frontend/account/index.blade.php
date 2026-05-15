@extends('layouts.app') {{-- أو layouts.main أو حسب اسم القالب الخاص بك --}}

@section('content')
<div class="container mt-5">
    <h2>معلومات الحساب</h2>
    <div class="card p-4">
        <p><strong>الاسم:</strong> {{ $user->name }}</p>
        <p><strong>البريد الإلكتروني:</strong> {{ $user->email }}</p>
        <p><strong>تاريخ التسجيل:</strong> {{ $user->created_at->format('Y-m-d') }}</p>
        {{-- يمكنك إضافة معلومات أخرى مثل رقم الهاتف أو العنوان إذا كانت موجودة --}}
    </div>
</div>
@endsection
