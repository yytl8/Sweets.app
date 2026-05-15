@extends('layouts.admins')
@section('content')
    <div class="container py-4" dir="rtl">
        <h2 class="mb-4">الفئات</h2>
        <div class="card shadow-sm rounded-4">
            <div class="card-body p-0">
                <table class="table table-bordered text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>الاسم</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
