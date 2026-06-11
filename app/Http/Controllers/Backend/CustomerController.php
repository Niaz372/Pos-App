<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\PaymentMethod; // এটি অবশ্যই যোগ করতে হবে

class CustomerController extends Controller
{
    // কাস্টমার লিস্ট দেখানোর মেথড
    public function index()
    {
        $customers = Customer::latest()->get(); 
        // আপনার ফোল্ডার স্ট্রাকচার অনুযায়ী পাথটি চেক করুন (backend.people.customer.index হতে পারে)
        return view('backend.customer.index', compact('customers'));
    }

    // নতুন কাস্টমার অ্যাড করার মেথড (পেজ থেকে)
    public function create()
    {
        return view('backend.customer.store');
    }

    // ডাটা সেভ করার মেথড
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required|unique:customers',
        ]);

        Customer::create($request->all());

        return redirect()->route('customers.index')->with('success', 'Customer Added Successfully');
    }

    // কুইক অ্যাড (Modal/AJAX এর জন্য)
    public function storeQuick(Request $request)
    {
        try {
            $customer = Customer::create([
                'name'    => $request->name,
                'phone'   => $request->phone,
                'email'   => $request->email,
                'address' => $request->address ?? null,
            ]);

            return response()->json([
                'status' => 'success',
                'customer' => $customer
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // কাস্টমার পেমেন্ট পেজ
    public function getPayment($id) {
        $customer = Customer::findOrFail($id);
        $paymentMethods = PaymentMethod::where('status', 'active')->get(); // PaymentMethod ইমপোর্ট না থাকলে এখানে এরর দিবে
        return view('backend.customer_payment', compact('customer', 'paymentMethods'));
    }
}