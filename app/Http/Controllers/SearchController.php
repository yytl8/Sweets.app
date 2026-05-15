<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use App\Models\Category;


use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');

        $products = Product::where('name', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->get();

        $stores = Store::where('name', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->get();

        $categories = Category::where('name', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->get();

        return view('frontend.search.results', compact('query', 'products', 'stores', 'categories'));
    }
    public function fullSearch(Request $request)
    {
        $query = $request->input('query');

        $products = Product::where('name', 'like', "%$query%")->get();
        $stores = Store::where('name', 'like', "%$query%")->get();
        $categories = Category::where('name', 'like', "%$query%")->get();

        return view('frontend.search.results', compact('query', 'products', 'stores', 'categories'));
    }

    public function ajaxSearch(Request $request)
    {
        $query = $request->input('query');

        $products = Product::where('name', 'like', "%$query%")
            ->limit(5)
            ->get(['id', 'name']);

        $stores = Store::where('name', 'like', "%$query%")
            ->limit(5)
            ->get(['id', 'name']);

        $categories = Category::where('name', 'like', "%$query%")
            ->limit(5)
            ->get(['id', 'name']);

        $results = [];

        foreach ($products as $product) {
            $results[] = [
                'id' => $product->id,
                'name' => $product->name,
                'type' => 'product'
            ];
        }

        foreach ($stores as $store) {
            $results[] = [
                'id' => $store->id,
                'name' => $store->name,
                'type' => 'store'
            ];
        }

        foreach ($categories as $category) {
            $results[] = [
                'id' => $category->id,
                'name' => $category->name,
                'type' => 'category'
            ];
        }

        return response()->json($results);
    }

    public function show($id)
    {
        $category = Category::with('products')->findOrFail($id);

        return view('frontend.search.results', compact('category'));
    }
    public function autocomplete(Request $request)
    {
        $query = $request->get('query');

        $products = Product::where('name', 'LIKE', "%$query%")->limit(5)->get();
        $stores = Store::where('name', 'LIKE', "%$query%")->limit(5)->get();
        $categories = Category::where('name', 'LIKE', "%$query%")->limit(5)->get();

        $results = [];

        foreach ($products as $product) {
            $results[] = [
                'label' => $product->name . ' - منتج',
                'url' => route('products.show', $product->id)
            ];
        }

        foreach ($stores as $store) {
            $results[] = [
                'label' => $store->name . ' - متجر',
                'url' => route('stores.show', $store->id)
            ];
        }

        foreach ($categories as $category) {
            $results[] = [
                'label' => $category->name . ' - فئة',
                'url' => route('category.show', $category->id)
            ];
        }

        return response()->json($results);
    }
}
