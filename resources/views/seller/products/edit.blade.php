@extends('layouts.admin')

@push('styles')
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

        .form-group {
            position: relative;
        }

        .form-group .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #6c757d;
            pointer-events: none;
            font-size: 1.2rem;
        }

        input.form-control,
        textarea.form-control,
        select.form-select {
            padding-left: 40px !important;
        }
    </style>
@endpush

@section('content')
    <main class="py-3" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        <div class="card mb-5 bg-white">
            <div class="card-body mb-4">
                <div>
                    <h2 class="h4 mb-4 text-center text-dark fs-3">تعديل المنتج</h2>
                    <form action="{{ route('seller.products.update', $product->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3 text-end form-group">
                            <label for="name" class="form-label fs-5">اسم المنتج</label>
                            <i class="fas fa-tag input-icon"></i>
                            <input type="text" id="name" name="name" class="form-control"
                                value="{{ old('name', $product->name) }}" required dir="rtl">
                        </div>

                        <div class="mb-3 text-end form-group">
                            <label for="description" class="form-label fs-5">الوصف</label>
                            <i class="fas fa-align-left input-icon"></i>
                            <textarea id="description" name="description" rows="4" class="form-control" required dir="rtl">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3 text-end form-group">
                                <label for="price" class="form-label fs-5">السعر (ريال)</label>
                                <i class="fas fa-dollar-sign input-icon"></i>
                                <input type="number" step="1" id="price" name="price" class="form-control"
                                    value="{{ old('price', number_format($product->price, 0, '.', '')) }}" required
                                    dir="rtl">
                            </div>
                            <div class="col-md-6 mb-3 text-end form-group">
                                <label for="quantity" class="form-label fs-5">الكمية في المخزون</label>
                                <i class="fas fa-layer-group input-icon"></i>
                                <input type="number" id="quantity" name="quantity" class="form-control"
                                    value="{{ old('quantity', $product->quantity) }}" required dir="rtl">
                            </div>
                        </div>

                        <div class="mb-3 text-end form-group">
                            <label for="category" class="form-label fs-5">اختر الفئة</label>
                            <i class="fas fa-list input-icon"></i>
                            <select name="category_id" id="category" class="form-select" required dir="rtl">
                                <option value="">اختر التصنيف</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- <div class="mb-4 text-end form-group">
                            <label for="image" class="form-label fs-5">صورة المنتج (اختياري)</label>
                            <i class="fas fa-image input-icon"></i>
                            <input type="file" id="image" name="image" class="form-control" dir="rtl">
                            @if ($product->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="صورة المنتج" width="120">
                                </div>
                            @endif
                        </div> --}}
                        <div class="mb-4 text-end form-group">
                            <label for="image" class="form-label fs-5">صورة المنتج</label>
                            <i class="fas fa-image input-icon"></i>
                            <input type="file" id="image" name="image" class="form-control" dir="rtl"
                                accept="image/*" capture="environment" onchange="previewImage(event)">
                        </div>
                        <div class="mb-3 text-center">
                            <!-- عرض صورة المنتج الحالية -->
                            @if ($product->image)
                                <img id="imagePreview" src="{{ asset('storage/' . $product->image) }}"
                                    alt="صورة المنتج الحالية"             class="img-fluid rounded"
                                    style="max-height: 200px;">
                            @else
                                <img id="imagePreview" src="#" alt="معاينة الصورة" class="img-fluid rounded"
                                    style="max-height: 200px; display: none;">
                            @endif
                        </div>

                        <div class="text-center">
                            <button type="submit" class="soft-button">تحديث المنتج</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
@push('scripts')
    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('imagePreview');
            const file = input.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
@endpush
