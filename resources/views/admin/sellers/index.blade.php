@extends('layouts.admins')
@section('content')
    <div class="container py-4" dir="rtl">
        <h2 class="mb-4">
            <i class="fas fa-users text-primary me-2"></i>قائمة البائعين
        </h2>
        <div class="card shadow-soft rounded-4">
            <div class="card-body p-0">
                <table class="table table-hover text-center align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-user"></i> الاسم</th>
                            <th><i class="fas fa-envelope"></i> البريد</th>
                            <th><i class="fas fa-phone"></i> الهاتف</th>
                            <th><i class="fas fa-check-circle"></i> الحالة</th>
                            <th><i class="fas fa-cogs"></i> تحكم</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sellers as $seller)
                            <tr>
                                <td>{{ $seller->name }}</td>
                                <td>{{ $seller->email }}</td>
                                <td>{{ $seller->phone ?? '-' }}</td>
                                <td>
                                    @if ($seller->store)
                                        <span class="badge bg-{{ $seller->store->is_active ? 'success' : 'danger' }}">
                                            <i class="fas {{ $seller->store->is_active ? 'fa-check' : 'fa-times' }}"></i>
                                            {{ $seller->store->is_active ? 'المتجر مفعل' : 'المتجر محظور' }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-question-circle"></i>
                                            لا يوجد متجر
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('astores.toggle', $seller->id) }}">
                                        @csrf
                                        <button
                                            class="btn btn-sm {{ $seller->store && $seller->store->is_active ? 'btn-warning' : 'btn-success' }}"
                                            type="submit">
                                            <i
                                                class="fas {{ $seller->store && $seller->store->is_active ? 'fa-ban' : 'fa-check' }}"></i>

                                            {{ $seller->store && $seller->store->is_active ? 'حظر المتجر' : 'تفعيل المتجر' }}
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
