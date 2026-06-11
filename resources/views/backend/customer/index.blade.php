@extends('backend.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Customer List</h4>
            <h6>Manage your Customers</h6>
        </div>
        <div class="page-btn">
    <a href="{{ route('customers.store') }}" class="btn btn-added">
        <img src="{{ asset('backend/assets/img/icons/plus.svg') }}" alt="img"> Add Customer
    </a>
</div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datatable">
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        <tr>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->address }}</td>
                            <td>
                                <a class="me-3" href="#">
                                    <img src="{{ asset('backend/assets/img/icons/edit.svg') }}" alt="img">
                                </a>
                                <a class="confirm-text" href="#">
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
</div>
@endsection