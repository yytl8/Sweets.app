<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use App\Models\OrderItem;

class CartController extends Controller
{
    public function count()
    {
        $count = Cart::where('user_id', auth()->id())->sum('quantity');
        return response()->json(['count' => $count]);
    }
    public static function getCartCount()
    {
        if (auth()->check()) {
            return Cart::where('user_id', auth()->id())->sum('quantity');
        } else {
            $cart = session()->get('cart', []);
            return collect($cart)->sum('quantity');
        }
    }



    public function index()
    {
        $carts = Cart::where('user_id', auth()->id())->get();
        return view('frontend.cart.index', compact('carts'));
    }
    // إضافة منتج إلى السلة
    public function add($productId)
    {
        $product = Product::find($productId);
        if (!$product) {
            return back()->with('error', 'المنتج غير موجود.');
        }

        if (auth()->check()) {
            // للمستخدم المسجل - نحفظ في قاعدة البيانات
            $cartItem = Cart::firstOrNew([
                'user_id' => auth()->id(),
                'product_id' => $productId
            ]);
            $cartItem->quantity += 1;
            $cartItem->seller_id = $product->seller_id;
            $cartItem->save();
        } else {
            // للزائر - نحفظ في الجلسة
            $cart = session()->get('cart', []);
            if (isset($cart[$productId])) {
                $cart[$productId]['quantity'] += 1;
            } else {
                $cart[$productId] = [
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image,
                    'quantity' => 1
                ];
            }
            session()->put('cart', $cart);
        }

        return back()->with('success', 'تمت إضافة المنتج إلى السلة!');
    }
    // عرض السلة
    public function showCart()
    {
        $user = auth()->user();
        $dbCart = [];
        $sessionCart = [];

        // بيانات من قاعدة البيانات للمستخدم المسجّل
        if ($user) {
            $dbCart = Cart::where('user_id', $user->id)
                ->with('product.store')
                ->get();
        }

        // بيانات من الجلسة للمستخدم الزائر
        $sessionCartRaw = session()->get('cart', []);

        // تحويل الجلسة إلى كائنات مشابهة لقاعدة البيانات
        foreach ($sessionCartRaw as $productId => $item) {
            $sessionCart[] = (object)[
                'product' => (object)[
                    'id' => $productId,
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'image' => $item['image'],
                    'store' => (object)['name' => 'غير معروف']
                ],
                'quantity' => $item['quantity']
            ];
        }
        // دمج السلتين
        $carts = collect($dbCart)->merge($sessionCart);
        return view('frontend.cart.index', compact('carts'));
    }

    // حذف منتج من السلة
    public function remove($id)
    {
        if (auth()->check()) {
            // حذف من قاعدة البيانات عبر معرف الصف
            $cartItem = Cart::where('user_id', auth()->id())->where('id', $id)->first();
            if ($cartItem) {
                $cartItem->delete();
                return back()->with('success', 'تم حذف المنتج من السلة.');
            }
        } else {
            // حذف من الجلسة باستخدام product_id
            $cart = session()->get('cart', []);
            if (array_key_exists($id, $cart)) {
                unset($cart[$id]);
                session()->put('cart', $cart);
                return back()->with('success', 'تم حذف المنتج من السلة.');
            }
        }
        return back()->with('error', 'المنتج غير موجود في السلة.');
    }
    // تحديث كمية المنتج في السلة
    public function update(Request $request, $id)
    {
        $quantity = max(1, intval($request->quantity));

        if (auth()->check()) {
            $cartItem = Cart::where('user_id', auth()->id())->where('id', $id)->first();
            if ($cartItem) {
                $cartItem->quantity = $quantity;
                $cartItem->save();
                return back()->with('success', 'تم تحديث الكمية.');
            }
        } else {
            // تحديث في الجلسة
            $cart = session()->get('cart', []);
            if (isset($cart[$id])) {
                $cart[$id]['quantity'] = $quantity;
                session()->put('cart', $cart);
                return back()->with('success', 'تم تحديث الكمية.');
            }
        }

        return back()->with('error', 'المنتج غير موجود في السلة.');
    }

    public function transferSessionToDatabase()
    {
        if (!auth()->check()) return;

        $sessionCart = session()->get('cart', []);
        foreach ($sessionCart as $productId => $item) {
            $existing = Cart::where('user_id', auth()->id())
                ->where('product_id', $productId)
                ->first();

            if ($existing) {
                $existing->quantity += $item['quantity'];
                $existing->save();
            } else {
                Cart::create([
                    'user_id' => auth()->id(),
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'seller_id' => Product::find($productId)->seller_id ?? null,
                ]);
            }
        }

        session()->forget('cart'); // تنظيف السلة من الجلسة
    }
    public function toggle($productId)
    {
        $product = Product::find($productId);
        if (!$product) {
            return back()->with('error', 'المنتج غير موجود.');
        }

        if (auth()->check()) {
            $cartItem = Cart::where('user_id', auth()->id())
                ->where('product_id', $productId)
                ->first();

            if ($cartItem) {
                $cartItem->delete();
                return back()->with('success', 'تمت إزالة المنتج من السلة.');
            } else {
                Cart::create([
                    'user_id' => auth()->id(),
                    'product_id' => $productId,
                    'quantity' => 1,
                    'seller_id' => $product->seller_id,
                ]);
                return back()->with('success', 'تمت إضافة المنتج إلى السلة.');
            }
        }

        return back()->with('error', 'يجب تسجيل الدخول لإضافة المنتج إلى السلة.');
    }
}
