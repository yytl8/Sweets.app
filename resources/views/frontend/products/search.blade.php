@extends('layouts.admin')

@section('content')
<main class="py-8 px-4 bg-blue-50">
<div class="container">
    <h2>نتائج البحث عن: "{{ $query }}"</h2>

    @if($products->count())
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">{{ $product->price }} ريال</p>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary">عرض المنتج</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>لا توجد منتجات مطابقة للبحث.</p>
    @endif
</div>
</main>
@endsection
