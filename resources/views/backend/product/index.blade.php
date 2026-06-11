@extends('backend.layouts.app')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h4>Product Category list</h4>
        <h6>View/Search product Category</h6>
    </div>
    <div class="page-btn">
        <a href="{{ route('category.create') }}" class="btn btn-added">
            <img src="{{ asset('backend/assets/img/icons/plus.svg') }}" class="me-1" alt="img">Add Category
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
                        <th>Category name</th>
                        <th>Category Code</th>
                        <th>Description</th>
                        <th>Created By</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>
                            <label class="checkboxs">
                                <input type="checkbox">
                                <span class="checkmarks"></span>
                            </label>
                        </td>
                        <td class="productimgname">
                            <a href="javascript:void(0);" class="product-img">
                                @if($category->image)
                                    <img src="{{ asset('uploads/category/'.$category->image) }}" alt="product">
                                @else
                                    <img src="{{ asset('backend/assets/img/product/noimage.png') }}" alt="product">
                                @endif
                            </a>
                            <a href="javascript:void(0);">{{ $category->name }}</a>
                        </td>
                        <td>{{ $category->code }}</td>
                        <td>{{ $category->description }}</td>
                        <td>Admin</td>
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