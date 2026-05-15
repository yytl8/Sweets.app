@extends('layouts.app1')
@section('content')
    <div class="container">
        <h2>محتويات السلة</h2>
        <div class="soft-ui-separator"></div>
        @if ($carts->isEmpty())
            <p>سلتك فارغة! قم بإضافة منتجات لبدء التسوق.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">العودة إلى المتجر</a>
        @else
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>السعر</th>
                        <th>الكمية</th>
                        <th>الإجمالي</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($carts as $cartItem)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('storage/' . $cartItem->product->image) }}"
                                        alt="{{ $cartItem->product->name }}" width="70" height="70"
                                        class="ms-lg-5 rounded">
                                    <div>
                                        <a href="{{ route('products.show', $cartItem->product->id) }}">
                                            {{ $cartItem->product->name }}
                                        </a><br>
                                        <small class="text-muted">المتجر:
                                            {{ $cartItem->product->store->name ?? 'غير معروف' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $cartItem->product->price }} ريال</td>
                            <td>
                                @if (isset($cartItem->id) && is_numeric($cartItem->id))
                                    <form action="{{ route('cart.update', $cartItem->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $cartItem->quantity }}"
                                            min="1"  class="form-control w-50 d-inline-block"
                                            required>
                                        <button type="submit" class="btn btn-secondary mt-2">تحديث</button>
                                        </form>
                                @else
                                    <form action="{{ route('cart.update', $cartItem->product->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $cartItem->quantity }}"
                                            min="1"  class="form-control w-50 d-inline-block"
                                            required>
                                        <button type="submit" class="btn btn-secondary mt-2">تحديث</button>
                                        </form>
                                @endif
                            </td>
                            <td>{{ $cartItem->product->price * $cartItem->quantity }} ريال</td>
                            <td>
                                @if (isset($cartItem->id) && is_numeric($cartItem->id))
                                    <form action="{{ route('cart.remove', $cartItem->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger">حذف</button>
                                    </form>
                                @else
                                    <form action="{{ route('cart.remove', $cartItem->product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger">حذف</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="row mt-4">
                <div class="col-md-6">
                    <a href="{{ route('products.index') }}" class="btn btn-primary">العودة إلى المتجر</a>
                </div>
                @auth
                    <form action="{{ route('orders.checkout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">إتمام الطلب</button>
                    </form>
                @else
                    <p class="text-danger">يجب تسجيل الدخول لإتمام الطلب.</p>
                @endauth
            </div>

        @endif
    </div>
@endsection
