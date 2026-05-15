<?php

namespace App\Http\Controllers\Seller;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SellerCategoryController extends Controller
{
    public function index()
    {
        $seller = auth('seller')->user();
        $categories = Category::where('seller_id', $seller->id)->get();
        return view('seller.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('seller.categories.create');
    }

    public function store(Request $request)
    {
        $seller = auth('seller')->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $data['seller_id'] = $seller->id;


        Category::create($data);

        return redirect()->route('seller.categories.index')->with('success', 'تمت إضافة الفئة');
    }

    public function edit($id)
    {
        $seller = auth('seller')->user();
        $category = Category::where('seller_id', $seller->id)->findOrFail($id);

        return view('seller.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $seller = auth('seller')->user();
        $category = Category::where('seller_id', $seller->id)->findOrFail($id);

        $data = $request->validate(['name' => 'required|string|max:255']);

        $category->update($data);

        return redirect()->route('seller.categories.index')->with('success', 'تم تعديل الفئة');
    }

    public function destroy($id)
    {
        $seller = auth('seller')->user();
        $category = Category::where('seller_id', $seller->id)->findOrFail($id);

        $category->delete();

        return back()->with('success', 'تم حذف الفئة');
    }
}
