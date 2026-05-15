@extends('layouts.admins')

<head>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }

        .shadow-soft {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .card-rounded {
            border-radius: 1rem;
        }

        .card .fa-2x {
            margin-bottom: 0.5rem;
        }
    </style>
</head>
@section('content')
    <div class="container py-4">
        <h2 class="mb-4">لوحة التحكم</h2>
        <div class="row g-4">
            <!-- عدد البائعين -->
            <div class="col-md-3">
                <div class="card shadow-soft rounded-4 p-4 text-center" style="background: #f3feff;">
                    <div class="mb-2">
                        <i class="fas fa-store fa-2x" style="color: #00796b;"></i>
                    </div>
                    <h4 class="mb-2" style="color: #000000;">{{ $sellersCount }}</h4>
                    <p class="mb-0" style="color: #004d40;">عدد البائعين</p>
                </div>
            </div>
            <!-- عدد المنتجات -->
            <div class="col-md-3">
                <div class="card shadow-soft rounded-4 p-4 text-center" style="background: #f3feff;">
                    <div class="mb-2">
                        <i class="fas fa-box fa-2x" style="color: #2e7d32;"></i>
                    </div>
                    <h4 class="mb-2" style="color: #000000;">{{ $productsCount }}</h4>
                    <p class="mb-0" style="color: #1b5e20;">عدد المنتجات</p>
                </div>
            </div>
            <!-- عدد الفئات -->
            <div class="col-md-3">
                <div class="card shadow-soft rounded-4 p-4 text-center" style="background: #f3feff;">
                    <div class="mb-2">
                        <i class="fas fa-tags fa-2x" style="color: #ef6c00;"></i>
                    </div>
                    <h4 class="mb-2" style="color: #000000;">{{ $categoriesCount }}</h4>
                    <p class="mb-0" style="color: #e65100;">عدد الفئات</p>
                </div>
            </div>
            <!-- عدد المستخدمين -->
            <div class="col-md-3">
                <div class="card shadow-soft rounded-4 p-4 text-center" style="background: #f3feff;">
                    <div class="mb-2">
                        <i class="fas fa-users fa-2x" style="color: #1565c0;"></i>
                    </div>
                    <h4 class="mb-2" style="color: #000000;">{{ $usersCount }}</h4>
                    <p class="mb-0" style="color: #0d47a1;">عدد المستخدمين</p>
                </div>
            </div>
            <!-- عدد الطلبات -->
            <div class="col-md-3">
                <div class="card shadow-soft rounded-4 p-4 text-center" style="background: #f3feff;">
                    <div class="mb-2">
                        <i class="fas fa-shopping-cart fa-2x" style="color: #c62828;"></i>
                    </div>
                    <h4 class="mb-2" style="color: #000000;">{{ $ordersCount }}</h4>
                    <p class="mb-0" style="color: #b71c1c;">عدد الطلبات</p>
                </div>
            </div>
            <!-- المحفظة -->
            <div class="col-md-3">
                <div class="card shadow-soft rounded-4 p-4 text-center" style="background: #f3feff;">
                    <div class="mb-2">
                        <i class="fas fa-wallet fa-2x" style="color: #25542b;"></i>
                    </div>
                    <h4 class="mb-2" style="color: #000000;">{{ number_format($walletBalance) }} ريال</h4>
                    <p class="mb-0" style="color: #2a7d2c;">رصيد المحفظة</p>
                </div>
            </div>

            <div class="col-12">
                <div class="card shadow-soft rounded-4 p-4 mt-4">
                    <h5 class="card-title mb-3">مخطط عدد الطلبات شهرياً</h5>
                    <canvas id="ordersChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('ordersChart').getContext('2d');
        const ordersChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode(
                    array_values([
                        'يناير',
                        'فبراير',
                        'مارس',
                        'أبريل',
                        'مايو',
                        'يونيو',
                        'يوليو',
                        'أغسطس',
                        'سبتمبر',
                        'أكتوبر',
                        'نوفمبر',
                        'ديسمبر',
                    ]),
                ) !!},
                datasets: [{
                    label: 'عدد الطلبات',
                    data: {!! json_encode(array_replace(array_fill(1, 12, 0), $monthlyOrders->toArray())) !!},
                    fill: true,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.3,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    title: {
                        display: true,
                        text: 'عدد الطلبات لكل شهر'
                    }
                }
            }
        });
    </script>
@endpush
