<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // ১. সব ক্যাটাগরি দেখানোর জন্য index মেথড
    public function index()
    {
        $categories = Category::latest()->get(); 
        return view('backend.product.index', compact('categories'));
    }

    // ২. ক্যাটাগরি তৈরির পেজ দেখানোর জন্য create মেথড
    public function create()
    {
        return view('backend.product.create');
    }

    // ৩. ডাটাবেসে ডাটা সেভ করার জন্য store মেথড
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = new Category();
        $category->name = $request->name;
        $category->code = $request->code;
        $category->description = $request->description;

        // ইমেজ আপলোড লজিক
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/category'), $imageName);
            $category->image = $imageName;
        }

        $category->save();

        return redirect()->route('category.index')->with('success', 'Category created successfully!');
    }

    // ৪. এডিট পেজ দেখানোর জন্য edit মেথড
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('backend.product.edit', compact('category'));
    }

    // ৫. ডাটা আপডেট করার জন্য update মেথড
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->name = $request->name;
        $category->code = $request->code;
        $category->description = $request->description;

        if ($request->hasFile('image')) {
            // নতুন ইমেজ আপলোড
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/category'), $imageName);
            $category->image = $imageName;
        }

        $category->save();

        return redirect()->route('category.index')->with('success', 'Category updated successfully!');
    }

    // ৬. ডাটা ডিলিট করার জন্য destroy মেথড
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        // ইমেজ ফাইল থাকলে ডিলিট করার কোড (ঐচ্ছিক)
        if($category->image && file_exists(public_path('uploads/category/'.$category->image))){
            unlink(public_path('uploads/category/'.$category->image));
        }

        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }
}