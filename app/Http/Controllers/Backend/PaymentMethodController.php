<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod; // এই লাইনটি ঠিক এইভাবে থাকতে হবে
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    \App\Models\PaymentMethod::create([
        'name' => $request->name,
        'account_number' => $request->account_number,
        'status' => 'active',
    ]);

    return redirect()->back()->with('success', 'Payment method added!');
}
public function index()
{
    // মডেল কল করার আগে উপরে 'use App\Models\PaymentMethod;' থাকা বাধ্যতামূলক
    $methods = PaymentMethod::all(); 
    return view('backend.settings.payment_method', compact('methods'));
}}

