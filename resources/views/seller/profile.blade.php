@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <h2>الملف الشخصي</h2>
        <div class="card">
            <div class="card-body">
                <p><strong>الاسم:</strong> {{ $seller->name }}</p>
                <p><strong>البريد الإلكتروني:</strong> {{ $seller->email }}</p>
                <p><strong>تاريخ التسجيل:</strong> {{ $seller->created_at->format('Y-m-d') }}</p>
            </div>
        </div>
    </div>
@endsection
