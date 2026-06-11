<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Models\PaymentMethod; // এটি অবশ্যই থাকতে হবে
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // সাপ্লায়ার লিস্ট দেখার জন্য
    public function index()
    {
        $suppliers = Supplier::latest()->get();
        // আপনার ফোল্ডার পাথ অনুযায়ী 'backend.people.supplier.index' হতে পারে, চেক করে নিন
        return view('backend.supplier.index', compact('suppliers'));
    }

    // নতুন সাপ্লায়ার অ্যাড করার পেজ
    public function create()
    {
        return view('backend.supplier.create');
    }

    // সাপ্লায়ার ডাটা সেভ করার জন্য
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required|unique:suppliers',
        ]);

        Supplier::create($request->all());

        return redirect()->route('suppliers.index')->with('success', 'Supplier added successfully!');
    }

    // বিল পেমেন্ট পেজ (Pay Bills)
    public function payBill($id) 
    {
        $supplier = Supplier::findOrFail($id);
        $paymentMethods = PaymentMethod::where('status', 'active')->get(); // ইম্পোর্ট না থাকলে এখানে এরর দিবে
        return view('backend.supplier_payment', compact('supplier', 'paymentMethods'));
    }
}