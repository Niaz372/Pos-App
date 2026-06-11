<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::latest()->get();
        return view('backend.expense.index', compact('expenses'));
    }

    public function create()
    {
        return view('backend.expense.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'     => 'required|date',
            'category' => 'required|string',
            'amount'   => 'required|numeric',
        ]);

        Expense::create($request->all());

        return redirect()->route('expense.index')->with('success', 'Expense recorded successfully!');
    }
}