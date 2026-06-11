@extends('backend.layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="dash-count">
            <div class="dash-counts">
                <h4>{{ number_format($customersCount, 2) }}</h4>
                <h5>Total Customers</h5>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="dash-count">
            <div class="dash-counts">
                <h4>{{ number_format($totalSales, 2) }}</h4>
                <h5>Total Sales</h5>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="dash-count das1">
            <div class="dash-counts">
                <h4>{{ number_format($totalExpenses, 2) }}</h4>
                <h5>Total Expenses</h5>
            </div>
        </div>
    </div>
    
    @if(auth()->user()->role == 'admin')
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="dash-count das2" style="background: #28C76F !important;"> <div class="dash-counts">
                <h4>{{ number_format($total_profit ?? 0, 2) }}</h4>
                <h5>Total Profit</h5>
            </div>
        </div>
    </div>
    @endif
</div>

<div class="row">
    <div class="col-lg-12 col-sm-12 col-12 d-flex">
        <div class="card flex-fill">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Purchase & Sales ({{ date('Y') }})</h5>
                <div class="graph-sets">
                    <ul class="d-flex list-unstyled mb-0">
                        <li class="me-3"><span class="badge bg-success">&nbsp;</span> Sales</li>
                        <li><span class="badge bg-danger">&nbsp;</span> Purchase</li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <div id="sales_purchase_chart"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4>Recent Transactions</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Reference</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTransactions as $trx)
                        <tr>
                            <td>{{ $trx->date }}</td>
                            <td>{{ $trx->customer->name ?? $trx->supplier->name ?? 'N/A' }}</td>
                            <td>{{ number_format($trx->amount, 2) }}</td>
                            <td>
                                <span class="badge {{ $trx->type == 'received' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($trx->type) }}
                                </span>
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

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    $(document).ready(function() {
        console.log("Sales Data:", @json(array_values($salesGraph)));
        console.log("Purchase Data:", @json(array_values($purchaseGraph)));

        var options = {
            series: [{
                name: 'Sales',
                data: @json(array_values($salesGraph))
            }, {
                name: 'Purchase',
                data: @json(array_values($purchaseGraph))
            }],
            chart: {
                type: 'bar',
                height: 350,
                toolbar: { show: false }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                    borderRadius: 5
                },
            },
            dataLabels: { enabled: false },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            colors: ['#28C76F', '#EA5455'],
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            },
            fill: { opacity: 1 },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "৳ " + val.toLocaleString()
                    }
                }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
            }
        };

        var chartElement = document.querySelector("#sales_purchase_chart");
        if (chartElement) {
            var chart = new ApexCharts(chartElement, options);
            chart.render();
        }
    });
</script>
@endsection