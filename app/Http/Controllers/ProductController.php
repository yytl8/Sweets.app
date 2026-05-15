<?php

// app/Http/Controllers/ProductController.php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // صفحة عرض المنتجات الخاصة بكل متجر (يمكن استخدامها من قبل المستخدمين)


    public function index(Request $request)
    {
        $query = Product::with(['category', 'store', 'seller']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        $query = Product::query();

        // التصفية حسب الفئة والسعر (إن وُجدت)
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('price_from')) {
            $query->where('price', '>=', $request->price_from);
        }
        if ($request->filled('price_to')) {
            $query->where('price', '<=', $request->price_to);
        }

        // الترتيب حسب الاختيار
        if ($request->filled('sort_by')) {
            switch ($request->sort_by) {
                case 'rating':
                    $query->withAvg('reviews', 'rating')->orderByDesc('reviews_avg_rating');
                    break;
                case 'best_selling':
                    $query->orderByDesc('sales_count'); // تأكد أن لديك هذا العمود
                    break;
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
            }
        }

        // تنفيذ الاستعلام مع pagination
        $products = $query->paginate(12);
        $products = $query->latest()->get();
        $categories = Category::all();

        return view('frontend.products.index', compact('products', 'categories'));
    }


    private function authorizeProduct(Product $product)
    {
        if ($product->seller_id !== Auth::id()) {
            abort(403);
        }
    }

    public function show($id)
    {
        $product = Product::with(['category', 'seller', 'reviews.user'])->findOrFail($id);

        // منتجات مشابهة (من نفس الفئة، مع استثناء المنتج الحالي)
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('frontend.products.show', compact('product', 'relatedProducts'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        // مثال بسيط للبحث بالاسم
        $products = Product::where('name', 'LIKE', "%$query%")->get();

        return view('frontend.products.search', compact('products', 'query'));
    }
    public function productsBySeller($seller_id, Request $request)
    {
        $store = Store::where('seller_id', $seller_id)->firstOrFail();

        $query = Product::where('seller_id', $seller_id);

        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->paginate(12);

        $categories = Category::all();

        $bestSellingProducts = Product::where('seller_id', $seller_id)
            ->orderByDesc('sales_count')
            ->take(5)
            ->get();

        return view('frontend.products.by-seller', compact('products', 'store', 'categories', 'bestSellingProducts'));
    }
    public function showWelcomePage()
    {
        // استرجاع المنتجات من قاعدة البيانات
        $products = Product::all();

        // تمرير المنتجات إلى الـ View
        return view('layouts.low.header', compact('products'));
    }
}
