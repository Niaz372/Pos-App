@extends('backend.layouts.app')
@section('content')
<div class="page-header">
    <div class="page-title">
        <h4>Expense List</h4>
        <h6>Manage your expenses</h6>
    </div>
    <div class="page-btn">
        <a href="{{ route('expense.create') }}" class="btn btn-added"><img src="{{ asset('backend/assets/img/icons/plus.svg') }}" alt="img" class="me-1">Add New Expense</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Note</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $expense)
                    <tr>
                        <td>{{ $expense->date }}</td>
                        <td>{{ $expense->category }}</td>
                        <td>{{ number_format($expense->amount, 2) }}</td>
                        <td>{{ $expense->note }}</td>
                        <td>
                            <a class="me-3" href="javascript:void(0);"><img src="{{ asset('backend/assets/img/icons/edit.svg') }}" alt="img"></a>
                            <a class="confirm-text" href="{{ route('expense.destroy', $expense->id) }}"><img src="{{ asset('backend/assets/img/icons/delete.svg') }}" alt="img"></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection