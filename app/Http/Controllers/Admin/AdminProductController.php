<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::with('seller', 'category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }
}
