<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    // ১. কেনাকাটার তালিকা দেখার জন্য
    public function index()
    {
        $purchases = Purchase::with('product')->latest()->get();
        return view('backend.purchase.index', compact('purchases'));
    }

    // ২. নতুন কেনাকাটার ফরম
    public function create()
    {
        $products = Product::all();
        return view('backend.purchase.create', compact('products'));
    }

    // ৩. কেনাকাটা সেভ করা এবং স্টক বাড়ানো
   public function store(Request $request)
{
    // ভ্যালিডেশন
    $request->validate([
        'product_id'        => 'required|exists:products,id',
        'quantity'          => 'required|integer|min:1',
        'purchase_price'    => 'required|numeric|min:0',
        'purchase_date'     => 'nullable|date',
        'manufacture_date'  => 'nullable|date',
        'expiry_date'       => 'nullable|date',
    ]);

    try {
        DB::beginTransaction();

        // পারচেজ রেকর্ড তৈরি
     $purchase = Purchase::create([
    'purchase_no'       => 'PUR-' . time(), // ইউনিক নম্বর জেনারেট
    'product_id'        => $request->product_id,
    'supplier_id'       => $request->supplier_id ?? 1, // একটি ডিফল্ট আইডি বা ইনপুট থেকে
    'quantity'          => $request->quantity,
    'purchase_price'    => $request->purchase_price,
    'total_amount'      => $request->quantity * $request->purchase_price,
    'purchase_date'     => $request->purchase_date ?? now(),
    'paid_amount'       => $request->quantity * $request->purchase_price, // আপাতত ফুল পেইড ধরে নিলাম
    'due_amount'        => 0,
    'status'            => 'received',
    ]);

        // ২. পণ্যের স্টক এবং তারিখ আপডেট করা
        $product = Product::findOrFail($request->product_id);
        
        // বর্তমান স্টকের সাথে নতুন কোয়ান্টিটি যোগ করা (সবচেয়ে নিরাপদ উপায়)
        $newQuantity = ($product->quantity ?? 0) + $request->quantity;

        // আপডেট কল
        $product->update([
            'quantity'         => $newQuantity,
            'manufacture_date' => $request->manufacture_date,
            'expiry_date'      => $request->expiry_date,
        ]);

        DB::commit();
       return redirect()->route('purchase.index')->with('success', 'Purchase completed and stock updated successfully!');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Error: ' . $e->getMessage());
    }
}
}