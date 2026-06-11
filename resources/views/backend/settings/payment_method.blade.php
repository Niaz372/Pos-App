@extends('backend.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Payment Methods</h4>
            <h6>Manage your payment gateways</h6>
        </div>
        <div class="page-btn">
            <a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#addPaymentMethod">
                <img src="{{ asset('backend/assets/img/icons/plus.svg') }}" alt="img">Add New Method
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datatable">
                    <thead>
                        <tr>
                            <th>Method Name</th>
                            <th>Account/Note</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($methods as $method)
                        <tr>
                            <td>{{ $method->name }}</td>
                            <td>{{ $method->account_number ?? 'N/A' }}</td>
                            <td>
                                <span class="badges {{ $method->status == 'active' ? 'bg-lightgreen' : 'bg-lightred' }}">
                                    {{ ucfirst($method->status) }}
                                </span>
                            </td>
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

<div class="modal fade" id="addPaymentMethod" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Payment Method</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('payment-methods.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Method Name (e.g. Bkash, Cash, Card)</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Account Number / Reference (Optional)</label>
                        <input type="text" name="account_number" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Method</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection