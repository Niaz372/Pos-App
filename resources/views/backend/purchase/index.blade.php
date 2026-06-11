@extends('backend.layouts.app')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h4>Purchase List</h4>
        <h6>Manage your stock purchases</h6>
    </div>
    <div class="page-btn">
        <a href="{{ route('purchase.create') }}" class="btn btn-added">
            <img src="{{ asset('backend/assets/img/icons/plus.svg') }}" alt="img" class="me-1">Add New Purchase
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>P.N. No</th>
                        <th>Date</th>
                        <th>Product Name</th>
                        <th>Supplier</th>
                        <th>Qty</th>
                        <th>Total Cost</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchases as $purchase)
                    <tr>
                        <td>{{ $purchase->purchase_no }}</td>
                        <td>{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M, Y') }}</td>
                        <td>{{ $purchase->product->name ?? 'N/A' }}</td>
                        <td>{{ $purchase->supplier->name ?? 'N/A' }}</td>
                        <td>{{ $purchase->quantity }}</td>
                        <td>{{ number_format($purchase->total_amount, 2) }}</td>
                        <td>
                            <span class="badge bg-lightgreen">{{ $purchase->status }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection