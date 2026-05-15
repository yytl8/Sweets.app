@extends('layouts.admin')

@section('content')
    <main>
        <div class="container">
            <h3>إدارة المنتجات والفئات</h3>
            <!-- إضافة فئة جديدة -->
            <a href="{{ route('seller.categories.create') }}" class="btn btn-primary mb-3">+ فئة جديدة</a>
            <a href="{{ route('seller.products.create') }}" class="btn btn-success mb-3">+ منتج جديد</a>

            <!-- عرض الفئات -->
            <h4 class="bg-whight w-25 text-center text-dark fs-5">الفئات</h4>
            @if ($categories->count())
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $cat)
                            <tr>
                                <td>{{ $cat->name }}</td>
                                <td>
                                    <a href="{{ route('seller.categories.edit', $cat->id) }}" class="btn btn-sm btn-info">تعديل</a>
                                    <form action="{{ route('seller.categories.destroy', $cat->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('تأكيد الحذف؟')">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>لا توجد فئات حالياً.</p>
            @endif

            <!-- عرض المنتجات -->
            <h4 class="mt-5">المنتجات</h4>
            @if ($products->count())
                <table class="table table-striped table-bordered" id="products-table">
                    <thead>
                        <tr>
                            <th>الصورة</th>
                            <th>الاسم والوصف</th>
                            <th>السعر</th>
                            <th>المخزون</th>
                            <th>الفئة</th>
                            <th>تاريخ الإضافة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="60">
                                </td>
                                <td>
                                    <strong>{{ $product->name }}</strong>
                                    <p class="text-muted small">{{ Str::limit($product->description, 50) }}</p>
                                </td>
                                <td>{{ $product->price }} جنيه</td>
                                <td>
                                    @if($product->quantity > 10)
                                        <span class="badge bg-success">متوفر</span>
                                    @elseif($product->quantity > 0)
                                        <span class="badge bg-warning text-dark">كمية قليلة</span>
                                    @else
                                        <span class="badge bg-danger">غير متوفر</span>
                                    @endif
                                </td>
                                <td>{{ $product->category->name }}</td>
                                <td>{{ $product->created_at->format('Y/m/d') }}</td>
                                <td>
                                    <a href="{{ route('seller.products.edit', $product->id) }}" class="btn btn-sm btn-info">تعديل</a>
                                    <form action="{{ route('seller.products.destroy', $product->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('تأكيد الحذف؟')">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $products->links() }}
            @else
                <p>لا توجد منتجات حالياً.</p>
            @endif
        </div>
    </main>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('#products-table').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Arabic.json"
                }
            });
        });
    </script>
















@extends('layouts.admin')

@section('content')
    <style>
        body {
            background: #d5d5d5;
        }

        .soft-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 9px 9px 16px #250a09,
                -9px -9px 16px #ffffff;
            padding: 24px;
            margin-bottom: 32px;
            margin: 1%;
        }

        .soft-button {
            background: #250a09;
            border-radius: 12px;
            padding: 10px 20px;
            color: #ffffff;
            font-weight: bold;
            box-shadow: inset 2px 2px 6px #f3eaea,
                inset -2px -2px 6px #ffffff;
            transition: all 0.2s ease-in-out;
        }

        .soft-button:hover {
            box-shadow: 4px 4px 10px #d1d1d1,
                -4px -4px 10px #ffffff;
            transform: translateY(-2px);
            background-color: #250a09;
        }

        .soft-table th,
        .soft-table td {
            background: #ffffff;
            box-shadow: inset 1px 1px 3px #381e18,
                inset -1px -1px 3px #ffffff;
            padding: 12px;
            vertical-align: middle;
            text-align: center;
        }

        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 2px 2px 6px #2b1c1c,
                -2px -2px 6px #5d3939;
        }

        .badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 8px;
        }

        .badge-available {
            background: #d4edda;
            color: #155724;
        }

        .badge-low {
            background: #fff3cd;
            color: #856404;
        }

        .badge-out {
            background: #f8d7da;
            color: #721c24;
        }
    </style>

    <main class="py-5 px-3">
        <div class="container">

            <h3 class="mb-4 text-center text-dark">لوحة إدارة المنتجات والفئات</h3>

            <!-- أزرار -->
            <div class="d-flex flex-wrap gap-3 mb-4">
                <a href="{{ route('seller.categories.create') }}" class="soft-button">+ فئة جديدة</a>
                <a href="{{ route('seller.products.create') }}" class="soft-button">+ منتج جديد</a>
            </div>

            <!-- الفئات -->
            <div class="soft-card">
                <h5 class="mb-3 text-center text-dark fs-3" dir="rtl">الفئات</h5>
                <div class="table-responsive" dir="rtl">
                    <table class="table soft-table text-right">
                        <thead>
                            <tr>
                                <th class="text-dark">الاسم</th>
                                <th class=" text-dark">تاريخ الإضافة</th>
                                </tr>
                            </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td class="text-dark fs-5">{{ $category->name }}</td>
                                    <td class="text-dark">
                                        {{ $category->created_at->format('Y/m/d') }}</td>
                                    </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
            </div>

            <!-- المنتجات -->
            <div class="soft-card">
                <h5 class="mb-3">المنتجات</h5>
                @if ($products->count())
                    <div class="table-responsive" dir="rtl">
                        <table id="products-table" class="table soft-table text-right">
                            <thead>
                                <tr>
                                    <th class=" text-dark">الصورة</th>
                                    <th class=" text-dark">الاسم والوصف</th>
                                    <th class=" text-dark">السعر</th>
                                    <th class=" text-dark">المخزون</th>
                                    <th class=" text-dark">الفئة</th>
                                    <th class=" text-dark">تاريخ الإضافة</th>
                                    <th class=" text-dark">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr>
                                        <td>
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                                class="product-image">
                                        </td>
                                        <td class=" text-dark fs-5">
                                            <strong>{{ $product->name }}</strong><br>
                                            <small
                                                class="text-muted text-dark fs-6">{{ Str::limit($product->description, 50) }}</small>
                                        </td>
                                        <td class=" text-dark">{{ $product->price }} ريال</td>
                                        <td class=" text-dark">
                                            @if ($product->quantity > 10)
                                                <span class="badge badge-available">متوفر</span>
                                            @elseif($product->quantity > 0)
                                                <span class="badge badge-low">كمية قليلة</span>
                                            @else
                                                <span class="badge badge-out">غير متوفر</span>
                                            @endif
                                        </td>
                                        <td class=" text-dark">
                                            {{ optional($product->category)->name ?? 'بدون فئة' }}</td>
                                        <td class=" text-dark">{{ $product->created_at->format('Y/m/d') }}</td>
                                        <td class=" text-dark">
                                            <a href="{{ route('seller.products.edit', $product->id) }}"
                                                class="soft-button">تعديل</a>
                                            <form action="{{ route('seller.products.destroy', $product->id) }}"
                                                method="POST" class="d-inline" onsubmit="return confirm('تأكيد الحذف؟')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="soft-button">حذف</button>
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
                    <p class="text-muted">لا توجد منتجات حالياً.</p>
                @endif
            </div>

        </div>
    </main>
@endsection

@section('scripts')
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













@extends('layouts.admin')

@section('content')
<main class="py-8 px-4">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-gray-700 mb-6">تعديل المنتج: {{ $product->name }}</h2>

        <form action="{{ route('seller.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-gray-700 mb-2">اسم المنتج</label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 @error('name') border-red-500 @enderror" required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-gray-700 mb-2">وصف المنتج</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 @error('description') border-red-500 @enderror" required>{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price" class="block text-gray-700 mb-2">السعر</label>
                <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $product->price) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 @error('price') border-red-500 @enderror" required>
                @error('price')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="quantity" class="block text-gray-700 mb-2">الكمية المتاحة</label>
                <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $product->quantity) }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 @error('quantity') border-red-500 @enderror">
                @error('quantity')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category_id" class="block text-gray-700 mb-2">التصنيف</label>
                <select name="category_id" id="category_id"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 @error('category_id') border-red-500 @enderror" required>
                    <option value="">اختر التصنيف</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-gray-700 mb-2">صورة المنتج (اختياري)</label>
                <input type="file" name="image" id="image" accept="image/*"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 @error('image') border-red-500 @enderror">
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror

                @if ($product->image)
                    <div class="mt-4">
                        <label class="block text-gray-700 mb-2">الصورة الحالية:</label>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="صورة المنتج" class="w-32 h-32 object-cover rounded shadow-md">
                    </div>
                @endif
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-lg transition">
                    تحديث المنتج
                </button>
            </div>
        </form>
    </div>
</main>
@endsection









@extends('layouts.admin')
<head>
    <style>
                .soft-button {
            background: #250a09;
            border-radius: 12px;
            padding: 10px 20px;
            color: #ffffff;
            font-weight: bold;
            box-shadow: inset 2px 2px 6px #351515,
                inset -2px -2px 6px #351515;
            transition: all 0.2s ease-in-out;
        }

        .soft-button:hover {
            box-shadow: 4px 4px 10px #351515,
                -4px -4px 10px #361414;
            transform: translateY(-2px);
            background-color: #250a09;
        }
    </style>
</head>
@section('content')
    <main class="py-3" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        <div class="card mb-5 bg-white">
            <div class="card-body mb-4">
                <div>
                    <h2 class="h4 mb-4 text-center text-dark fs-3">إضافة منتج جديد</h2>
                    <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="seller_id" value="{{ auth()->guard('seller')->id() }}">

                        <div class="mb-3 text-end">
                            <label for="name" class="form-label fs-5">اسم المنتج</label>
                            <input type="text" id="name" name="name" class="form-control" dir="rtl" required>
                        </div>

                        <div class="mb-3 text-end">
                            <label for="description" class="form-label fs-5">الوصف</label>
                            <textarea id="description" name="description" rows="4" class="form-control" dir="rtl" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3 text-end">
                                <label for="price" class="form-label fs-5">السعر (ريال)</label>
                                <input type="number" step="0.01" id="price" name="price" class="form-control" dir="rtl"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3 text-end">
                                <label for="quantity" class="form-label fs-5">الكمية في المخزون</label>
                                <input type="number" id="quantity" name="quantity" class="form-control" dir="rtl" required>
                            </div>
                        </div>

                        <div class="mb-3 text-end">
                            <label for="category" class="form-label fs-5">اختر الفئة</label>
                            <select name="category_id" id="category" class="form-select" dir="rtl"required>
                                <option value="">اختر التصنيف</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4 text-end">
                            <label for="image" class="form-label fs-5">صورة المنتج</label>
                            <input type="file" id="image" name="image" class="form-control" dir="rtl">
                        </div>

                        <div class="text-end text-center">
                            <button type="submit" class="soft-button">إضافة المنتج</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection















