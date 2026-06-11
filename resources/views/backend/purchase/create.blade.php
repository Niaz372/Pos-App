@extends('backend.layouts.app')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h4>Purchase Management</h4>
        <h6>Add New Stock</h6>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('purchase.store') }}" method="POST">
            @csrf
            <div class="row">
                {{-- Product Selection --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Select Product</label>
                        <select class="select" name="product_id" required>
                            <option value="">Choose Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (Current Stock: {{ $product->quantity }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Quantity --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="{{ old('quantity') }}" placeholder="0" required min="1">
                    </div>
                </div>

                {{-- Purchase Price --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Purchase Price (Unit)</label>
                        <input type="number" name="purchase_price" class="form-control" value="{{ old('purchase_price') }}" placeholder="0.00" required step="0.01">
                    </div>
                </div>

                {{-- Purchase Date --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Purchase Date</label>
                        <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', date('Y-m-d')) }}">
                    </div>
                </div>

                {{-- Manufacture Date (New Field) --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Manufacture Date</label>
                        <input type="date" name="manufacture_date" class="form-control" value="{{ old('manufacture_date') }}">
                    </div>
                </div>

                {{-- Expiry Date (New Field) --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Expiry Date</label>
                        <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date') }}">
                    </div>
                </div>

                {{-- Submit Buttons --}}
                <div class="col-lg-12">
                    <button type="submit" class="btn btn-submit me-2">Save Purchase</button>
                    <a href="{{ route('purchase.index') }}" class="btn btn-cancel">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection