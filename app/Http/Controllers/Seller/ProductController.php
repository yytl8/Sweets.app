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


    public function index()
    {
        $products = Product::where('seller_id', Auth::id())->get();
        return view('seller.products.index', compact('products'));
    }

    public function create()
    {
        return view('seller.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        Product::create([
            'seller_id'   => Auth::id(),
            'name'        => $request->name,
            'price'       => $request->price,
            'description' => $request->description,
        ]);

        return redirect()->route('seller.products.index')->with('success', 'تم إضافة المنتج بنجاح');
    }

    public function edit(Product $product)
    {
        $this->authorizeProduct($product);
        return view('seller.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $product->update($request->only('name', 'price', 'description'));

        return redirect()->route('seller.products.index')->with('success', 'تم تحديث المنتج');
    }

    public function destroy(Product $product)
    {
        $this->authorizeProduct($product);
        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'تم حذف المنتج');
    }

    private function authorizeProduct(Product $product)
    {
        if ($product->seller_id !== Auth::id()) {
            abort(403);
        }
    }


    // public function index(Request $request)
    // {
    //     $categories = Category::all(); // هذه السطر مهم
    //     $query = Product::with('category');

    //     if ($request->has('category') && $request->category != '') {
    //         $query->where('category_id', $request->category);
    //     }
    //     $categories = Category::all(); // أو أي منطق تحب
    //     $products = Product::latest()->paginate(12);

    //     return view('products.index', compact('products', 'categories')); // لازم ترسلهم هنا
    // }
//     public function index()
// {


//     return view('products.index', compact('products', 'categories'));
// }

    // عرض تفاصيل منتج معين
    public function show($id)
    {
        $product = Product::with('category', 'seller')->findOrFail($id);
        return view('products.show', compact('product'));
    }
    // app/Http/Controllers/ProductController.php

    public function search(Request $request)
    {
        $query = $request->input('query');

        // مثال بسيط للبحث بالاسم
        $products = Product::where('name', 'LIKE', "%$query%")->get();

        return view('products.search', compact('products', 'query'));
    }
}
