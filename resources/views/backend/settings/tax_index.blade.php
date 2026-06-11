@extends('backend.layouts.app') 
@section('content')
<div class="page-content">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header"><h4>Add New Tax</h4></div>
                <div class="card-body">
                    <form action="{{ route('tax.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Tax Name (e.g. VAT)</label>
                            <input type="text" name="tax_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Tax Rate (%)</label>
                            <input type="number" step="0.01" name="tax_rate" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Tax</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><h4>Tax Rate List</h4></div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Name</th>
                                <th>Rate (%)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($taxRates as $key => $tax)
                            <tr>
                                <td>{{ $key+1 }}</td>
                                <td>{{ $tax->tax_name }}</td>
                                <td>{{ $tax->tax_rate }}%</td>
                                <td>
                                    <a href="{{ route('tax.delete', $tax->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection