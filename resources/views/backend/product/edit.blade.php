@extends('backend.layouts.app')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h4>Edit Product Category</h4>
        <h6>Update your product Category</h6>
    </div>
</div>

<div class="card">
    <div class="card-body">
        {{-- আপডেট করার জন্য ফরম --}}
        <form action="{{ route('category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            {{-- লারাভেলে আপডেট করার সময় সাধারণত @method('POST') বা অনেক ক্ষেত্রে PUT ব্যবহার হয়, আমরা কন্ট্রোলারে যেহেতু POST সেট করেছি তাই এখানে আর কিছু লাগবে না --}}
            
            <div class="row">
                <div class="col-lg-6 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" name="name" value="{{ $category->name }}" required>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Category Code</label>
                        <input type="text" name="code" value="{{ $category->code }}">
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" name="description">{{ $category->description }}</textarea>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="form-group">
                        <label>Product Image</label>
                        <div class="image-upload">
                            <input type="file" name="image">
                            <div class="image-uploads">
                                <img src="{{ asset('backend/assets/img/icons/upload.svg') }}" alt="img">
                                <h4>Drag and drop a file to upload</h4>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- বর্তমান ইমেজটি দেখানোর জন্য --}}
                @if($category->image)
                <div class="col-12 mb-3">
                    <div class="product-list">
                        <ul class="row">
                            <li>
                                <div class="productviewset">
                                    <div class="productviewimg">
                                        <img src="{{ asset('uploads/category/'.$category->image) }}" alt="img" style="width: 100px; height: 100px; object-fit: cover;">
                                    </div>
                                    <div class="productviewcontent">
                                        <h4>Current Image</h4>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                @endif

                <div class="col-lg-12">
                    <button type="submit" class="btn btn-submit me-2">Update</button>
                    <a href="{{ route('category.index') }}" class="btn btn-cancel">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection