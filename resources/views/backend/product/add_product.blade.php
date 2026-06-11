@extends('backend.layouts.app')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h4>Product Add</h4>
        <h6>Create new product</h6>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                {{-- Product Name --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                    </div>
                </div>

                {{-- Category --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Category</label>
                        <select class="select" name="category_id" required>
                            <option value="">Choose Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Manufacture Date (Fix: Added Column Wrapper) --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Manufacture Date</label>
                        <input type="date" name="manufacture_date" class="form-control" value="{{ old('manufacture_date') }}">
                    </div>
                </div>

                {{-- Expiry Date (Fix: Added Column Wrapper) --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Expiry Date</label>
                        <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date') }}">
                    </div>
                </div>

                {{-- Brand --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Brand</label>
                        <select class="select" name="brand_id">
                            <option value="">Choose Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Unit Price --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Unit Price</label>
                        <input type="text" name="price" value="{{ old('price') }}" required>
                    </div>
                </div>

                <!-- {{-- Quantity --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="quantity" value="{{ old('quantity') }}" required>
                    </div>
                </div> -->

                {{-- SKU/Code --}}
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Batch Number</label>
                        <input type="text" name="code" value="{{ old('code') }}" required>
                    </div>
                </div>

                {{-- Description --}}
                <div class="col-lg-12">
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" name="description">{{ old('description') }}</textarea>
                    </div>
                </div>

                {{-- Image Upload --}}
                <div class="col-lg-12">
                    <div class="form-group">
                        <label> Product Image</label>
                        <div class="image-upload">
                            <input type="file" name="image">
                            <div class="image-uploads">
                                <img src="{{ asset('backend/assets/img/icons/upload.svg') }}" alt="img">
                                <h4>Drag and drop a file to upload</h4>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Submit Buttons --}}
                <div class="col-lg-12">
                    <button type="submit" class="btn btn-submit me-2">Submit</button>
                    <a href="{{ route('product.index') }}" class="btn btn-cancel">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection