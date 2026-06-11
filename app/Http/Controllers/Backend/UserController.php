<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        // 🛡️ যদি লগইন করা ইউজার অ্যাডমিন না হয়, তবে তাকে আটকে দেওয়া হবে
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action. Only admin can access User List!');
        }

        // 🎯 কমেন্ট তুলে দিয়ে কোড সচল করা হলো
        $users = User::all();
        
        // আপনার প্রোজেক্টের ফোল্ডার স্ট্রাকচার অনুযায়ী ভিউ রিটার্ন (backend.user.index অথবা backend.people.index)
        return view('backend.user.index', compact('users'));
    }

    // ইউজার ক্রিয়েট ফর্ম দেখানোর জন্য
    public function create()
    {
        return view('backend.user.create'); 
    }

    public function store(Request $request)
    {
        // ডাটা ভ্যালিডেশন 
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:admin,Manager,Cashier', 
        ]);

        // ইউজার তৈরি
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password), 
            'role'     => $request->role, 
        ]);

        return redirect()->route('users.index')->with('success', 'User added successfully!');
    }
}