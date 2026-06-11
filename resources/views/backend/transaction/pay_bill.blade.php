@extends('backend.layouts.app')
@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Get Supplier Payment</h4>
            <h6>Receive due from Suppliers</h6>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Select Supplier</label>
                            <select name="Supplier_id" class="select" required>
                                <option value="">Choose Supplier</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $Supplier->id }}">{{ $Supplier->name }} ({{ $Supplier->phone }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Payment Method</label>
                            <select name="payment_method_id" class="select" required>
                                @foreach($methods as $method)
                                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Amount</label>
                            <input type="number" name="amount" class="form-control" placeholder="0.00" required>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <button type="submit" class="btn btn-submit me-2">Submit Payment</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection