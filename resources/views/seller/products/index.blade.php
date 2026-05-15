@extends('layouts.admin')

@section('content')
    <style>
        /* نفس التنسيقات السابقة */
    </style>

    <main class="py-5 px-3">
        <div class="container">
            <h3 class="mb-4 text-center text-dark">
                <i class="fas fa-boxes-stacked me-2"></i> لوحة إدارة المنتجات والفئات
            </h3>

            <div class="text-center mb-4">
                <a href="{{ route('seller.products.create') }}" class="soft-button text-center">
                    <i class="fas fa-plus-circle me-1"></i> منتج جديد
                </a>
            </div>

            <!-- المنتجات -->
            <div class="soft-card">
                <h5 class="mb-3">
                    <i class="fas fa-tags me-2"></i> المنتجات
                </h5>

                @if ($products->count())
                    <div class="table-responsive" dir="rtl">
                        <table id="products-table" class="table soft-table text-right">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-image me-1"></i> الصورة</th>
                                    <th><i class="fas fa-tag me-1"></i> الاسم والوصف
                                    </th>
                                    <th><i class="fas fa-money-bill-wave me-1"></i>
                                        السعر</th>
                                    <th><i class="fas fa-boxes me-1"></i> المخزون</th>
                                    <th><i class="fas fa-layer-group me-1"></i> الفئة
                                    </th>
                                    <th><i class="fas fa-calendar-alt me-1"></i> تاريخ
                                        الإضافة</th>
                                    <th><i class="fas fa-cogs me-1"></i> الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr>
                                        <td>
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                                class="product-image">
                                        </td>
                                        <td class="text-dark fs-5">

                                            <strong>{{ $product->name }}</strong><br>
                                            <small class="text-muted text-dark fs-6">

                                                {{ Str::limit($product->description, 50) }}
                                            </small>
                                        </td>
                                        <td class="text-dark">

                                            {{ number_format($product->price, 0, '.', '') }} ريال
                                        </td>
                                        <td class="text-dark">
                                            @if ($product->quantity > 10)
                                                <span class="badge badge-available">
                                                    <i class="fas fa-check-circle"></i> متوفر
                                                </span>
                                            @elseif($product->quantity > 0)
                                                <span class="badge badge-low">
                                                    <i class="fas fa-exclamation-circle"></i> كمية قليلة
                                                </span>
                                            @else
                                                <span class="badge badge-out">
                                                    <i class="fas fa-times-circle"></i> غير متوفر
                                                </span>
                                            @endif
                                            <div>
                                                <i class="fas fa-box me-1"></i> {{ $product->quantity }}
                                            </div>
                                        </td>
                                        <td class="text-dark">

                                            {{ optional($product->category)->name ?? 'بدون فئة' }}
                                        </td>
                                        <td class="text-dark">

                                            {{ $product->created_at->format('Y/m/d') }}
                                        </td>
                                        <td class="text-dark">
                                            <a href="{{ route('seller.products.show', $product->id) }}" class="soft-button"
                                                title="تفاصيل المنتج">
                                                <i class="fas fa-info-circle me-1"></i> تفاصيل
                                            </a>
                                            <a href="{{ route('seller.products.edit', $product->id) }}" class="soft-button"
                                                title="تعديل المنتج">
                                                <i class="fas fa-edit me-1"></i> تعديل
                                            </a>
                                            <form action="{{ route('seller.products.destroy', $product->id) }}"
                                                method="POST" class="d-inline" onsubmit="return confirm('تأكيد الحذف؟')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="soft-button" title="حذف المنتج">
                                                    <i class="fas fa-trash-alt me-1"></i> حذف
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>
                @else
                    <p class="text-muted">
                        <i class="fas fa-info-circle me-1"></i> لا توجد منتجات حالياً.
                    </p>
                @endif
            </div>
        </div>
    </main>
@endsection

@section('scripts')
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#products-table').DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.10.21/i18n/Arabic.json"
                }
            });
        });
    </script>
@endsection


@push('head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endpush
