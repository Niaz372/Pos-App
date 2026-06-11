@extends('backend.layouts.app')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h4>Brand List</h4>
        <h6>Manage your Brands</h6>
    </div>
    <div class="page-btn">
        <a href="{{ route('brand.create') }}" class="btn btn-added">
            <img src="{{ asset('backend/assets/img/icons/plus.svg') }}" class="me-1" alt="img">Add Brand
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
                        <th>Image</th>
                        <th>Brand Name</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($brands as $brand)
                    <tr>
                        <td>
                            <label class="checkboxs">
                                <input type="checkbox">
                                <span class="checkmarks"></span>
                            </label>
                        </td>
                        <td class="productimgname">
                            <a href="javascript:void(0);" class="product-img">
                                @if($brand->image)
                                    <img src="{{ asset('uploads/brand/'.$brand->image) }}" alt="brand">
                                @else
                                    <img src="{{ asset('backend/assets/img/product/noimage.png') }}" alt="no-image">
                                @endif
                            </a>
                        </td>
                        <td>{{ $brand->name }}</td>
                        <td>{{ Str::limit($brand->description, 50) }}</td>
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