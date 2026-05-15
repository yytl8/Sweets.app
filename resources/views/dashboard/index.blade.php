@extends('layouts.admin')
@include('layouts.head')
@section('content')
    <!-- Page Content -->
    <div id="page-content-wrapper" class="w-100 p-4">
        <div class="container-fluid">
            <h3 class="mb-4 text-center">لوحة التحكم الإدارية</h3>
            <a href="{{ route('seller.products.create') }}">أضف منتج</a>
            <div class="row">
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-header bg-primary text-white">
                            <h5>إجمالي المنتجات</h5>

                        </div>
                        <div class="card-body">
                            <h3>{{ $productsCount }}</h3>
                        </div>
                    </div>
                </div>



                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-header bg-warning text-white">
                            <h5>إجمالي الطلبات</h5>
                        </div>
                        <div class="card-body">
                            <h3>{{ $ordersCount }}</h3>
                        </div>
                    </div>
                </div>

                <div class="row mt-5">
                    <div class="col-md-10 offset-md-1">
                        <canvas id="statsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('statsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['منتجات', 'مقالات', 'طلبات', 'تصنيفات', 'مستخدمون', 'رسائل الدعم'],
                datasets: [{
                    label: 'إحصائيات لوحة التحكم',
                    data: [
                        {{ $productsCount }},

                        {{ $ordersCount }},
                        {{ $categories }},

                    ],
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)',
                        'rgba(255, 159, 64, 0.6)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: 'إحصائيات عامة'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection
