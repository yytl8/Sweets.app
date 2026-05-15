<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class SellerProductController extends Controller
{
    public function index()
    {
        $categories = Category::where('seller_id', auth('seller')->id())->get();
        $products = Product::where('seller_id', auth()->guard('seller')->id())->latest()->paginate(10);
        $seller = auth('seller')->user()->load('store');
        return view('seller.products.index', compact('products', 'categories', 'seller'));
    }

    public function create()
    {
        $seller = auth('seller')->user();
        $categories = Category::where('seller_id', $seller->id)->get();
        return view('seller.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $seller = auth('seller')->user();
        if (!$seller->store || !$seller->store->is_active) {
            return back()->with('error', 'لا يمكنك إضافة منتجات لأن متجرك غير مفعل.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'discount' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->discount = $request->discount;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category_id;
        $product->seller_id = $seller->id;
        $product->store_id = $seller->store->id;

        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->save();
        return redirect()->route('seller.products.index')->with('success', 'تم إضافة المنتج بنجاح');
    }
    public function show($id)
    {
        $product = Product::findOrFail($id);
        if ($product->seller_id !== auth('seller')->id()) {
            abort(403, 'غير مصرح لك بعرض هذا المنتج');
        }
        return view('seller.products.show', compact('product'));
    }

    // عرض صفحة تعديل المنتج
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        if ($product->seller_id !== auth('seller')->id()) {
            abort(403, 'غير مصرح لك بتعديل هذا المنتج');
        }
        $categories = Category::where('seller_id', auth('seller')->id())->get();
        return view('seller.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        if ($product->seller_id !== auth('seller')->id()) {
            abort(403, 'غير مصرح لك بتعديل هذا المنتج');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'discount' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->discount = $request->discount;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category_id;
        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'public');
        }
        $product->save();

        return redirect()->route('seller.products.index')->with('success', 'تم تحديث المنتج بنجاح');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->seller_id !== auth('seller')->id()) {
            abort(403, 'غير مصرح لك بحذف هذا المنتج');
        }
        $product->delete();
        return redirect()->route('seller.products.index')->with('success', 'تم حذف المنتج بنجاح');
    }


    public function search(Request $request)
    {
        $query = $request->input('query');
        $products = Product::where('seller_id', auth('seller')->id())
            ->where('name', 'like', "%$query%")
            ->get();
        $categories = Category::where('seller_id', auth('seller')->id())->get();

        return view('seller.products.index', compact('products', 'query', 'categories'));
    }

    public function filter(Request $request)
    {
        $categories = Category::where('seller_id', auth('seller')->id())->get();
        $products = Product::where('seller_id', auth()->guard('seller')->id())
            ->when($request->input('category_id'), fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->input('price_min'), fn($q) => $q->where('price', '>=', $request->price_min))
            ->when($request->input('price_max'), fn($q) => $q->where('price', '<=', $request->price_max))
            ->latest()
            ->paginate(10);

        return view('seller.products.index', compact('products', 'categories'));
    }
}

