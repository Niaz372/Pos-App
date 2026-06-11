@extends('backend.layouts.app')
@section('content')
<div class="page-header">
    <div class="page-title">
        <h4>Sales Return List</h4>
        <h6>Manage your sales returns</h6>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
               <tbody>
    @isset($returns)
        @foreach($returns as $return)
        <tr>
            <td>{{ $return->return_date }}</td>
            <td>{{ $return->reference_no }}</td>
            <td>{{ $return->customer->name ?? 'N/A' }}</td>
            <td>{{ number_format($return->amount, 2) }}</td>
            <td><span class="badges bg-lightred">{{ $return->status }}</span></td>
        </tr>
        @endforeach
    @endisset
</tbody>
            </table>
        </div>
    </div>
</div>
@endsection