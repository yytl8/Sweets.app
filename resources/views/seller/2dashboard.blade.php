@extends('layouts.admin')
@section('content')
    <div class="container mx-auto bg-white p-6 rounded-xl shadow-soft">
        <h2 class="text-3xl font-semibold text-gray-800 mb-6">لوحة تحكم البائع</h2>

        @if (!Auth::guard('seller')->user()->store)
            <div class="bg-blue-50 border-l-4 border-blue-400 text-blue-700 p-4 rounded-md shadow-sm mb-6">
                <p>لم تقم بإضافة بيانات المتجر بعد.
                    <a href="{{ route('seller.store.create') }}" class="inline-block text-sm bg-blue-500 text-white px-4 py-2 rounded-md shadow hover:bg-blue-600 transition">
                        إضافة المتجر الآن
                    </a>
                </p>
            </div>
        @endif

        {{-- Cards --}}
        <div class="bg-glass-white shadow-soft p-6 rounded-lg mb-6">
            <h4 class="text-xl font-semibold text-gray-800 mb-4">إحصائيات المتجر</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <x-soft-card icon="fas fa-store" title="اسم المتجر"
                    value="{{ Auth::guard('seller')->user()->store->name ?? 'غير متوفر' }}" color="purple" />
                <x-soft-card icon="fas fa-user" title="اسم البائع" value="{{ Auth::guard('seller')->user()->name }}" color="red" />
                <x-soft-card icon="fas fa-box-open" title="عدد المنتجات" value="{{ $productsCount }}" color="blue" />
                <x-soft-card icon="fas fa-shopping-cart" title="عدد الطلبات" value="{{ $ordersCount }}" color="green" />
                <x-soft-card icon="fas fa-dollar-sign" title="إجمالي المبيعات" value="{{ number_format($totalSales, 2) }} ريال" color="yellow" />
                <x-soft-card icon="fas fa-star" title="متوسط التقييم" value="{{ $averageRating }} / 5" color="teal" />
            </div>
        </div>

        {{-- Latest Orders --}}
        <div class="bg-white rounded-xl shadow-soft p-6 mb-10">
            <h4 class="text-xl font-semibold text-gray-800 mb-4">آخر 5 طلبات</h4>
            @if ($latestOrderItems->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-gray-700">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="py-3 px-4">المنتج</th>
                                <th class="py-3 px-4 text-center">السعر</th>
                                <th class="py-3 px-4 text-center">الكمية</th>
                                <th class="py-3 px-4 text-center">الإجمالي</th>
                                <th class="py-3 px-4 text-center">التاريخ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestOrderItems as $item)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 px-4">{{ $item->product->name ?? '—' }}</td>
                                    <td class="py-3 px-4 text-center">{{ $item->price }} ريال</td>
                                    <td class="py-3 px-4 text-center">{{ $item->quantity }}</td>
                                    <td class="py-3 px-4 text-center">{{ number_format($item->price * $item->quantity, 2) }} ريال</td>
                                    <td class="py-3 px-4 text-center">{{ $item->order->created_at->translatedFormat('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500">لا توجد طلبات حالياً.</p>
            @endif
        </div>

        {{-- Quick Actions --}}
        <div>
            <h5 class="text-xl font-semibold text-gray-800 mb-4">روابط سريعة</h5>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('seller.products.index') }}" class="block bg-white border border-blue-300 text-blue-600 hover:bg-blue-50 py-3 px-6 rounded-lg shadow-soft text-center transition">
                    <i class="fas fa-cogs mr-2"></i> إدارة المنتجات
                </a>
                <a href="{{ route('seller.products.create') }}" class="block bg-white border border-green-300 text-green-600 hover:bg-green-50 py-3 px-6 rounded-lg shadow-soft text-center transition">
                    <i class="fas fa-plus-circle mr-2"></i> إضافة منتج جديد
                </a>
            </div>
        </div>
    </div>
@endsection
