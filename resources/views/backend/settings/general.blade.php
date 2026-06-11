@extends('backend.layouts.app') 
@section('content')

<div class="page-content">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">General Settings</h4>
                </div>
                <div class="card-body">
                    {{-- সাকসেস মেসেজ দেখানোর জন্য --}}
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('settings.general.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Shop Name</label>
                            <input type="text" name="shop_name" class="form-control" value="{{ $setting->shop_name ?? '' }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Shop Email</label>
                            <input type="email" name="shop_email" class="form-control" value="{{ $setting->shop_email ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Shop Phone</label>
                            <input type="text" name="shop_phone" class="form-control" value="{{ $setting->shop_phone ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Shop Address</label>
                            <textarea name="shop_address" class="form-control" rows="3">{{ $setting->shop_address ?? '' }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Currency Symbol</label>
                            <input type="text" name="currency_symbol" class="form-control" value="{{ $setting->currency_symbol ?? '$' }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Shop Logo</label>
                            <input type="file" name="shop_logo" class="form-control" id="image">
                        </div>

                        {{-- লোগো প্রিভিউ দেখানোর জন্য --}}
                        <div class="mb-3">
                            <img id="showImage" src="{{ (!empty($setting->shop_logo)) ? url('uploads/settings/'.$setting->shop_logo) : url('uploads/no_image.jpg') }}" 
                                 alt="Logo" style="width:100px; height:100px; border: 1px solid #000;">
                        </div>

                        <button type="submit" class="btn btn-primary">Update Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ইমেজ প্রিভিউ দেখানোর ছোট একটি স্ক্রিপ্ট (আপনি আগে প্রোডাক্ট সেকশনে ব্যবহার করেছিলেন) --}}
<script type="text/javascript">
    document.getElementById('image').onchange = evt => {
        const [file] = document.getElementById('image').files
        if (file) {
            document.getElementById('showImage').src = URL.createObjectURL(file)
        }
    }
</script>

@endsection