@extends('backend.layouts.app')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Transaction History</h4>
            <h6>View all your receipts and payments</h6>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datatable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Reference (Customer/Supplier)</th>
                            <th>Type</th>
                            <th>Payment Method</th>
                            <th>Amount</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->date }}</td>
                            <td>
                                @if($transaction->customer)
                                    <span class="text-info">Customer: {{ $transaction->customer->name }}</span>
                                @elseif($transaction->supplier)
                                    <span class="text-warning">Supplier: {{ $transaction->supplier->name }}</span>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                @if($transaction->type == 'received')
                                    <span class="badges bg-lightgreen">Received</span>
                                @else
                                    <span class="badges bg-lightred">Paid</span>
                                @endif
                            </td>
                            <td>{{ $transaction->paymentMethod->name ?? 'N/A' }}</td>
                            <td><strong>${{ number_format($transaction->amount, 2) }}</strong></td>
                            <td>{{ $transaction->note }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection