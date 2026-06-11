@extends('backend.layouts.app')
@section('content')
<div class="page-header">
    <div class="page-title">
        <h4>Add Expense</h4>
        <h6>Manage your daily expenses</h6>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('expense.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="select" required>
                            <option value="">Select Category</option>
                            <option value="Electricity Bill">Electricity Bill</option>
                            <option value="Shop Rent">Shop Rent</option>
                            <option value="Salary">Staff Salary</option>
                            <option value="Transport">Transport</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="form-group">
                        <label>Amount</label>
                        <input type="number" name="amount" class="form-control" placeholder="0.00" step="0.01" required>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="form-group">
                        <label>Note</label>
                        <textarea name="note" class="form-control" rows="3" placeholder="Description about this expense"></textarea>
                    </div>
                </div>
                <div class="col-lg-12 mt-3">
                    <button type="submit" class="btn btn-submit me-2">Submit</button>
                    <a href="{{ route('expense.index') }}" class="btn btn-cancel">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection