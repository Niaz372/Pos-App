<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\PaymentMethod;

class TransactionController extends Controller
{
    // ১. ট্রানজেকশন লিস্ট দেখার জন্য
    public function index()
    {
        $transactions = Transaction::with(['customer', 'supplier', 'paymentMethod'])
                        ->latest()
                        ->get();
                        
        return view('backend.transaction.index', compact('transactions'));
    }

    // ২. কাস্টমার থেকে পেমেন্ট নেওয়ার ফরম (Get Payment)
   public function getPayment()
{
    $customers = Customer::where('due_amount', '>', 0)->get();
    $methods = PaymentMethod::all(); // এখানে নাম পরিবর্তন করা হলো
    return view('backend.transaction.get_payment', compact('customers', 'methods'));
}

public function payBill()
{
    $suppliers = Supplier::where('due_amount', '>', 0)->get();
    $methods = PaymentMethod::all(); // এখানে নাম পরিবর্তন করা হলো
    return view('backend.transaction.pay_bill', compact('suppliers', 'methods'));
}

    // ৪. ট্রানজেকশন সেভ করা এবং বকেয়া আপডেট করা
    public function store(Request $request)
    {
        // ডাটা ভ্যালিডেশন
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method_id' => 'required',
            'date' => 'required|date',
        ]);

        // ট্রানজেকশন ডাটাবেসে সেভ করা
        $transaction = Transaction::create([
            'customer_id'       => $request->customer_id,
            'supplier_id'       => $request->supplier_id,
            'payment_method_id' => $request->payment_method_id,
            'amount'            => $request->amount,
            'date'              => $request->date,
            'type'              => $request->customer_id ? 'received' : 'paid',
            'note'              => $request->note,
        ]);

        // বকেয়া (Due) আপডেট করার লজিক
        if($request->customer_id) {
            $customer = Customer::find($request->customer_id);
            if($customer) {
                $customer->decrement('due_amount', $request->amount);
            }
        } elseif($request->supplier_id) {
            $supplier = Supplier::find($request->supplier_id);
            if($supplier) {
                $supplier->decrement('due_amount', $request->amount);
            }
        }

        return redirect()->route('transactions.index')->with('success', 'Transaction success and balance updated!');
    }
}