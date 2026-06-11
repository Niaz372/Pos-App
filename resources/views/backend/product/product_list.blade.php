@extends('backend.layouts.app')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h4>Product List</h4>
        <h6>Manage your products</h6>
    </div>
    <div class="page-btn">
        <a href="{{ route('product.create') }}" class="btn btn-added">
            <img src="{{ asset('backend/assets/img/icons/plus.svg') }}" class="me-1" alt="img">Add Product
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>
                            <label class="checkboxs">
                                <input type="checkbox" id="select-all">
                                <span class="checkmarks"></span>
                            </label>
                        </th>
                        <th>Product Name</th>
                        <th>SKU/Code</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>
                            <label class="checkboxs">
                                <input type="checkbox">
                                <span class="checkmarks"></span>
                            </label>
                        </td>
                        <td class="productimgname">
                            <a href="javascript:void(0);" class="product-img">
                                @if($product->image)
                                    <img src="{{ asset('uploads/product/'.$product->image) }}" alt="product">
                                @else
                                    <img src="{{ asset('backend/assets/img/product/noimage.png') }}" alt="product">
                                @endif
                            </a>
                            <a href="javascript:void(0);">{{ $product->name }}</a>
                        </td>
                        <td>{{ $product->code }}</td>
                        <td>{{ $product->category->name ?? 'N/A' }}</td>
                        <td>{{ $product->brand->name ?? 'N/A' }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>
                            <a class="me-3" href="#">
                                <img src="{{ asset('backend/assets/img/icons/edit.svg') }}" alt="img">
                            </a>
                            <a class="confirm-text" href="javascript:void(0);">
                                <img src="{{ asset('backend/assets/img/icons/delete.svg') }}" alt="img">
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection