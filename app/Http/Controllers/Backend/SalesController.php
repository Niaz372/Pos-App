<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\SaleItem; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    public function index()
    {
        // customer এর সাথে items রিলেশনও একসাথে তুলে আনা হলো
        $sales = Sale::with(['customer', 'items'])->latest()->get();
        return view('backend.sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::where('quantity', '>', 0)->get(); 
        $customers = Customer::all();
        return view('backend.sales.create', compact('products', 'customers'));
    }

    public function store(Request $request)
    {   

        $request->validate([
            'customer_id'  => 'required',
            'total_amount' => 'required|numeric',
            'items'        => 'required|array',
        ]);

        try {
            DB::beginTransaction();

            $customerId = $request->customer_id ?? 1;
            $invoice_no = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $total_amount = floatval($request->total_amount);
            $paid_amount  = floatval($request->paid_amount ?? 0);
            
            $due_amount   = $total_amount - $paid_amount;
            if ($due_amount < 0) {
                $due_amount = 0; 
            }
            
            if ($paid_amount >= $total_amount) {
                $payment_status = 'paid';
            } elseif ($paid_amount > 0 && $paid_amount < $total_amount) {
                $payment_status = 'partial';
            } else {
                $payment_status = 'due';
            }

            // ১. মূল সেলস ডাটা সেভ করা
            $sale = Sale::create([
                'invoice_no'     => $invoice_no,
                'customer_id'    => $customerId,
                'total_amount'   => $total_amount,
                'paid_amount'    => $paid_amount,
                'due_amount'     => $due_amount,
                'payment_status' => $payment_status,
                'sale_date'      => now(),
            ]);

            // ২. রিলেশন আইটেম টেবিল ও স্টক আপডেট করা (একদম ডাইনামিক ও বুলেপ্রুফ)
            if ($request->has('items')) {
                foreach ($request->items as $item) {
                    
                    // 🎯 ফ্রন্টএন্ড থেকে আইডি যেভাবে বা যে নামেই আসুক (product_id বা id), সে খুঁজে নিবে
                    $productId = $item['product_id'] ?? ($item['id'] ?? null);

                    if ($productId) {
                        $product = Product::find($productId);
                        
                        if ($product) {
                            // স্টক নিখুঁতভাবে মাইনাস করা
                            $qtySold = intval($item['qty'] ?? ($item['quantity'] ?? 1));
                            $product->decrement('quantity', $qtySold);

                            // 🎯 ডেটাবেজ থেকে ওষুধের লাইভ কেনা দাম নিশ্চিত করা
                            $buyingPrice = floatval(($product->purchase_price > 0) ? $product->purchase_price : ($product->price ?? 0));

                            // 🎯 ফ্রন্টএন্ড থেকে ওষুধের বিক্রয়মূল্য ট্র্যাকিং
                            $unitPrice = floatval($item['price'] ?? ($item['unit_price'] ?? ($product->price ?? 0)));

                            // ৩. সরাসরি SaleItem টেবিলে ইনসার্ট
                            SaleItem::create([
                                'sale_id'    => $sale->id,
                                'product_id' => $productId,
                                'buy_price'  => $buyingPrice, // ডাটাবেজে কেনা দাম নিশ্চিতভাবে ঢুকবে
                                'qty'        => $qtySold,       
                                'quantity'   => $qtySold,       
                                'unit_price' => $unitPrice,
                                'price'      => $unitPrice * $qtySold, 
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 'success', 
                'message' => 'Sale Completed Successfully!',
                'sale_id' => $sale->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error', 
                'message' => 'Error: ' . $e->getMessage() . ' on Line: ' . $e->getLine()
            ], 500);
        }
    }
    public function printInvoice($id)
    {
        $sale = Sale::with(['customer', 'items.product'])->findOrFail($id);
        return view('backend.sales.print', compact('sale'));
    }

    // চোখের আইকনে ক্লিক করলে সেলস ডিটেইলস দেখানোর মেথড
    public function show($id)
    {
        $sale = Sale::with(['customer', 'items.product'])->findOrFail($id);
        return view('backend.sales.show', compact('sale'));
    }

    // বকেয়া টাকা (Due) পরিশোধ করার জন্য আপডেট মেথড
    public function updateDue(Request $request, $id)
    {
        $request->validate([
            'pay_amount' => 'required|numeric|min:0.01'
        ]);

        $sale = Sale::findOrFail($id);
        
        $payAmount = floatval($request->pay_amount);
        $currentDue = floatval($sale->due_amount);

        if ($payAmount > $currentDue) {
            return response()->json([
                'status' => 'error',
                'message' => 'পরিশোধের পরিমাণ বকেয়া টাকার চেয়ে বেশি হতে পারে না!'
            ], 422);
        }

        // নতুন হিসাব নিকাশ
        $newPaid = floatval($sale->paid_amount) + $payAmount;
        $newDue = $currentDue - $payAmount;
        
        // স্ট্যাটাস নির্ধারণ (পুরো পরিশোধ হলে Paid, সামান্য বাকি থাকলে Due)
        $paymentStatus = ($newDue <= 0) ? 'Paid' : 'Due';

        // ডাটাবেজে আপডেট করা
        $sale->update([
            'paid_amount'    => $newPaid,
            'due_amount'     => $newDue,
            'payment_status' => $paymentStatus
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'বকেয়া টাকা সফলভাবে আপডেট করা হয়েছে।'
        ]);
    }
}