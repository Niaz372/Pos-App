<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $products = Product::with(['category', 'brand'])->latest()->get();
        return view('backend.product.product_list', compact('products'));
    }

    public function create() {
        $categories = Category::all();
        $brands = Brand::all();
        return view('backend.product.add_product', compact('categories', 'brands'));
    }

    public function store(Request $request) {
    $request->validate([
        'name' => 'required', 
        'code' => 'required|unique:products', 
        'price' => 'required',
        'quantity' => 'nullable|integer' // এটি যোগ করুন
    ]);

    $product = new Product();
    $product->name = $request->name;
    $product->code = $request->code;
    $product->category_id = $request->category_id;
    $product->brand_id = $request->brand_id;
    $product->price = $request->price;
    $product->quantity = $request->quantity ?? 0; // যদি খালি থাকে তবে ০ হবে
    $product->description = $request->description;

    // ইমেজ আপলোড অংশ... (আগের মতোই থাকবে)
    $product->save();
    return redirect()->route('product.index')->with('success', 'Product Added!');
}
}