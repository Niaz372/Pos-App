<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Purchase; // পারচেজ মডেলটি যোগ করা হলো
use App\Models\Expense;
use App\Models\Transaction;
use App\Models\Supplier;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // ১. কাউন্টার ডাটা সংগ্রহ
            $customersCount = Customer::count() ?? 0;
            $totalSales = Sale::sum('total_amount') ?? 0;
            $totalExpenses = Expense::sum('amount') ?? 0;
            $netBalance = $totalSales - $totalExpenses;

            // ২. ট্রানজেকশন ডাটা (এরর হ্যান্ডেলিং সহ)
            $todayReceived = 0;
            $todayPaid = 0;
            $recentTransactions = collect();

            if (class_exists('App\Models\Transaction')) {
                $todayReceived = Transaction::where('type', 'received')->whereDate('date', now())->sum('amount');
                $todayPaid = Transaction::where('type', 'paid')->whereDate('date', now())->sum('amount');
                $recentTransactions = Transaction::latest()->take(5)->get();
            }

            // ৩. গ্রাফের জন্য মাসিক ডাটা সংগ্রহ (Sales & Purchase)
            $currentYear = date('Y');

            // মাসিক সেলস
            $monthlySalesData = Sale::selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
                ->whereYear('created_at', $currentYear)
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();

            // মাসিক পারচেজ
            $monthlyPurchaseData = Purchase::selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
                ->whereYear('created_at', $currentYear)
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();

            // ১ থেকে ১২ মাসের জন্য ডাটা প্রস্তুত করা (ফাঁকা মাসের জন্য ০ বসানো)
            $salesGraph = [];
            $purchaseGraph = [];
            for ($i = 1; $i <= 12; $i++) {
                $salesGraph[] = $monthlySalesData[$i] ?? 0;
                $purchaseGraph[] = $monthlyPurchaseData[$i] ?? 0;
            }

            return view('backend.dashboard.index', compact(
                'customersCount', 
                'totalSales', 
                'totalExpenses', 
                'netBalance',
                'todayReceived',
                'todayPaid',
                'recentTransactions',
                'salesGraph',    // গ্রাফের জন্য সেলস ডাটা
                'purchaseGraph'  // গ্রাফের জন্য পারচেজ ডাটা
            ));

        } catch (\Exception $e) {
            // এরর ট্র্যাকিং এর জন্য নিচের লাইনটি কমেন্ট আউট করে দেখতে পারেন কি ভুল হচ্ছে
            // return $e->getMessage(); 
            return view('backend.dashboard.index')->with('error', 'Please check if all tables exist.');
        }
    }
}