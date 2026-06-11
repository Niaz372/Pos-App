<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\TaxRate;
use Illuminate\Http\Request;

class TaxRateController extends Controller
{
    public function index() {
        $taxRates = TaxRate::latest()->get();
        return view('backend.settings.tax_index', compact('taxRates'));
    }

    public function store(Request $request) {
        $request->validate([
            'tax_name' => 'required',
            'tax_rate' => 'required|numeric',
        ]);

        TaxRate::create($request->all());
        return back()->with('success', 'Tax Rate Added Successfully!');
    }

    public function update(Request $request, $id) {
        $tax = TaxRate::findOrFail($id);
        $tax->update($request->all());
        return back()->with('success', 'Tax Rate Updated!');
    }

    public function destroy($id) {
        TaxRate::findOrFail($id)->delete();
        return back()->with('success', 'Tax Rate Deleted!');
    }
}