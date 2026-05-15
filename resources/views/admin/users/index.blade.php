@extends('layouts.admins')
@section('content')
    <div class="container py-4">
        <h2 class="mb-4"><i class="fas fa-users me-2 text-primary"></i>المستخدمون</h2>
        <div class="card shadow-soft rounded-4">
            <div class="card-body">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-user"></i> الاسم</th>
                            <th><i class="fas fa-envelope"></i> البريد</th>
                            <th><i class="fas fa-calendar-alt"></i> تاريخ التسجيل</th>
                            </tr>
                        </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
@endsection
