@extends('backend.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0"><i class="fa fa-shopping-bag me-2"></i> Invoice Details - #{{ $sale->invoice_no }}</h5>
            <a href="{{ route('sales.index') }}" class="btn btn-outline-light btn-sm"><i class="fa fa-arrow-left me-1"></i> Back to List</a>
        </div>
        <div class="card-body p-4">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-muted text-uppercase small font-weight-bold">Company/Shop</h6>
                    <h5><strong>POS BIKROY PRO</strong></h5>
                    <p class="text-secondary mb-1">Feni, Bangladesh</p>
                    <p class="text-secondary">Date: {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M, Y h:i A') }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h6 class="text-muted text-uppercase small font-weight-bold">Customer Details</h6>
                    <h5><strong>{{ $sale->customer->name ?? 'Walk-in Customer' }}</strong></h5>
                    <p class="text-secondary mb-1">Phone: {{ $sale->customer->phone ?? 'N/A' }}</p>
                    <div>
                        <span class="badge {{ $sale->paid_amount >= $sale->total_amount ? 'bg-success' : 'bg-danger' }} fs-6 px-3 py-2">
                            {{ $sale->paid_amount >= $sale->total_amount ? 'Paid' : 'Due' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th style="width: 50%;">Product Description</th>
                            <th class="text-center" style="width: 15%;">QTY</th>
                            <th class="text-end" style="width: 15%;">Unit Price</th>
                            <th class="text-end" style="width: 20%;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->items as $item)
                        <tr>
                            <td><strong>{{ $item->product->name ?? 'Unknown Product' }}</strong></td>
                            <td class="text-center font-weight-bold">{{ $item->qty }}</td>
                            <td class="text-end">৳ {{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-end font-weight-bold text-primary">৳ {{ number_format($item->qty * $item->unit_price, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-5">
                    <div class="card bg-light border-0">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">Subtotal:</span>
                                <span class="font-weight-bold text-dark">৳ {{ number_format($sale->subtotal ?? $sale->total_amount, 2) }}</span>
                            </div>
                            @if($sale->discount > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">Discount ({{ $sale->discount_type == 'percent' ? '%' : '৳' }}):</span>
                                <span class="font-weight-bold text-danger">- ৳ {{ number_format($sale->discount, 2) }}</span>
                            </div>
                            @endif
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="font-weight-bold fs-5 text-dark">Grand Total:</span>
                                <span class="font-weight-bold fs-5 text-dark">৳ {{ number_format($sale->total_amount, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="font-weight-bold text-success">Paid Amount:</span>
                                <span class="font-weight-bold text-success">৳ {{ number_format($sale->paid_amount, 2) }}</span>
                            </div>

                            {{-- 🎯 ফেরত টাকা ও বকেয়ার কন্ডিশনাল ডিজাইন --}}
                            @if($sale->paid_amount > $sale->total_amount)
                                <div class="d-flex justify-content-between mb-2 p-2 rounded" style="background-color: #e0f7fa; border: 1px solid #b2ebf2;">
                                    <span class="font-weight-bold text-info-dark" style="color: #006064;">Change Amount (ফেরত):</span>
                                    <span class="font-weight-bold text-info" style="color: #00838f; font-size: 1.1rem;">৳ {{ number_format(($sale->paid_amount - $sale->total_amount), 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="font-weight-bold text-danger">Due/Billed Amount:</span>
                                    <span class="font-weight-bold text-danger">৳ 0.00</span>
                                </div>
                            @else
                                <div class="d-flex justify-content-between">
                                    <span class="font-weight-bold text-danger">Due/Billed Amount:</span>
                                    <span class="font-weight-bold text-danger">৳ {{ number_format(($sale->total_amount - $sale->paid_amount), 2) }}</span>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection