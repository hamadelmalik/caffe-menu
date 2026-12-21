<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Resources\ProductResource;


class ProductController extends Controller
{
    public function index()
{
    $products = Product::all(); // ← هنا تعريف المتغير

    return response()->json([
        'status' => true,
        'message' => 'تم جلب المنتجات بنجاح',
        'data' => ProductResource::collection($products),
    ]);
}


    public function create() {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'rating' => 'nullable|numeric',
        'category_id' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $imageName = null;

    if ($request->hasFile('image')) {
        $image = $request->file('image');

        $imageName = time() . '_' . $image->getClientOriginalName();

        $image->move(
            public_path('storage/uploadImages'),
            $imageName
        );
    }

    Product::create([
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
        'rating' => $request->rating,
        'category_id' => $request->category_id,
        'image' => $imageName,
    ]);

    return redirect()->back()->with('success', 'تمت إضافة المنتج بنجاح');
}
public function manage()
{
    $products = Product::with('category')->latest()->get();
    $categories = Category::all();

    return view('admin.products.index', compact(
        'products',
        'categories'
    ));
}
public function update(Request $request, Product $product)
{
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'rating' => 'nullable|numeric',
        'category_id' => 'required',
        'description' => 'nullable',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $imageName = $product->image;

    if ($request->hasFile('image')) {
        $image = $request->file('image');

        $imageName = time() . '_' . $image->getClientOriginalName();

        $image->move(
            public_path('storage/uploadImages'),
            $imageName
        );
    }

    $product->update([
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
        'rating' => $request->rating,
        'category_id' => $request->category_id,
        'image' => $imageName,
    ]);

    return redirect()->back()->with('success', 'تم تحديث المنتج بنجاح');
}
public function destroy(Product $product)
{
    $product->delete();

    return redirect()->route('admin.products.index')
        ->with('success', 'تم حذف المنتج بنجاح');
}

}
