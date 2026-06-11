@extends('backend.layouts.app')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h4>Sales List</h4>
        <h6>Manage your sales</h6>
    </div>
    <div class="page-btn">
        <a href="{{ route('sales.create') }}" class="btn btn-added">
            <img src="{{ asset('backend/assets/img/icons/plus.svg') }}" class="me-1" alt="img">Add Sale
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Invoice No</th>
                        <th>Customer Name</th>
                        <th>Total Amount</th>
                        
                        {{-- 🎯 শুধুমাত্র শপ মালিক বা অ্যাডমিন এই দুটি হেডার দেখতে পাবেন --}}
                        @if(Auth::user()->role == 'admin')
                            <th>Buy Price</th> 
                            <th>Profit</th> 
                        @endif

                        <th>Paid</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $sale)
                    <tr>
                        <td>{{ $sale->sale_date }}</td>
                        <td>{{ $sale->invoice_no }}</td>
                        <td>{{ $sale->customer->name ?? 'Walk-in Customer' }}</td>
                        <td>{{ number_format($sale->total_amount, 2) }}</td>
                        
                        {{-- 🎯 শুধুমাত্র অ্যাডমিনের ব্রাউজারে কেনা দাম ও লাভের ডেটা শো করবে --}}
                        @if(Auth::user()->role == 'admin')
                            {{-- কাস্টম মেথড থেকে অটো হিসাব হওয়া ক্রয়মূল্য --}}
                            <td>{{ number_format($sale->total_buying_price, 2) }}</td>
                            
                            {{-- লাভ রো (বিক্রয়মূল্য - ক্রয়মূল্য) --}}
                            <td class="{{ ($sale->total_amount - $sale->total_buying_price) >= 0 ? 'text-success' : 'text-danger' }} font-weight-bold">
                                {{ number_format($sale->total_amount - $sale->total_buying_price, 2) }}
                            </td>
                        @endif

                        <td>{{ number_format($sale->paid_amount, 2) }}</td>
                        <td class="text-danger">{{ number_format($sale->due_amount, 2) }}</td>
                        <td>
                            @if(strtolower($sale->payment_status) == 'paid')
                                <span class="badges bg-lightgreen">Paid</span>
                            @elseif(strtolower($sale->payment_status) == 'partial' || $sale->payment_status == 'Partial')
                                <span class="badges bg-lightyellow">Partial</span>
                            @else
                                <span class="badges bg-lightred">Due</span>
                            @endif
                        </td>
                        <td>
                            {{-- চোখের আইকন (View) --}}
                            <a class="me-3" href="{{ route('sales.show', $sale->id) }}">
                                <img src="{{ asset('backend/assets/img/icons/eye.svg') }}" alt="view">
                            </a>

                            {{-- বকেয়া পরিশোধ করার বাটন (শুধু বকেয়া থাকলে দেখাবে) --}}
                            @if($sale->due_amount > 0)
                            <a class="me-3 pay-due-btn" href="javascript:void(0);" 
                               data-id="{{ $sale->id }}" 
                               data-invoice="{{ $sale->invoice_no }}" 
                               data-due="{{ $sale->due_amount }}"
                               title="Pay Due">
                                <img src="{{ asset('backend/assets/img/icons/taka.svg') }}" alt="pay due" style="width: 20px; height: 20px;">
                            </a>
                            @endif

                            {{-- এডিট আইকন --}}
                            <a class="me-3" href="#">
                                <img src="{{ asset('backend/assets/img/icons/edit.svg') }}" alt="edit">
                            </a>

                            {{-- ডিলিট আইকন --}}
                            <a class="confirm-text" href="javascript:void(0);">
                                <img src="{{ asset('backend/assets/img/icons/delete.svg') }}" alt="delete">
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- বকেয়া টাকা পরিশোধের আধুনিক পপ-আপ মডাল --}}
<div class="modal fade" id="payDueModal" tabindex="-1" aria-labelledby="payDueModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title text-white mb-0" id="payDueModalLabel">Receive Due Payment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="payDueForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3 text-center">
                        <h5 class="text-muted">Invoice: <span id="modal_invoice_no" class="text-dark font-weight-bold"></span></h5>
                    </div>
                    
                    <div class="mb-4 text-center p-3 rounded" style="background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba;">
                        <span class="d-block small text-uppercase">Total Receivable Due</span>
                        <h3 class="mb-0 font-weight-bold">৳ <span id="modal_due_amount">0.00</span></h3>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-secondary">Paying Amount (৳)</label>
                        <input type="number" id="pay_amount" name="pay_amount" class="form-control form-control-lg text-center font-weight-bold text-success border-2 border-success" placeholder="0.00" min="0.01" step="0.01" required>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4" id="submit_due_btn">Update Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- বকেয়া সাবমিট করার জাভাস্ক্রিপ্ট লজিক --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(() => {
    let currentSaleId = null;

    // টাকা জমার বাটনে ক্লিক করলে মডাল ওপেন হবে
    $('.pay-due-btn').on('click', function() {
        currentSaleId = $(this).data('id');
        let invoice = $(this).data('invoice');
        let due = parseFloat($(this).data('due')) || 0;

        $('#modal_invoice_no').text(invoice);
        $('#modal_due_amount').text(due.toFixed(2));
        $('#pay_amount').val('').attr('max', due); // বকেয়ার বেশি যেন ইনপুট দিতে না পারে
        
        $('#payDueModal').modal('show');
    });

    // ফর্ম সাবমিশন লজিক (Ajax)
    $('#payDueForm').on('submit', function(e) {
        e.preventDefault();
        
        let payAmount = parseFloat($('#pay_amount').val()) || 0;
        let maxDue = parseFloat($('#pay_amount').attr('max')) || 0;

        if(payAmount <= 0) {
            alert('অনুগ্রহ করে সঠিক পরিমাণ টাকা ইনপুট দিন!');
            return;
        }
        if(payAmount > maxDue) {
            alert('দুঃখিত! পরিশোধের পরিমাণ বকেয়া টাকার চেয়ে বেশি হতে পারে না।');
            return;
        }

        $('#submit_due_btn').prop('disabled', true).text('Updating...');

        $.ajax({
            url: "/sales/" + currentSaleId + "/update-due",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                pay_amount: payAmount
            },
            success: function(response) {
                if(response.status === 'success') {
                    $('#payDueModal').modal('hide');
                    alert(response.message);
                    location.reload(); // রিলোড হয়ে ডাটা আপডেট হবে
                }
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON ? xhr.responseJSON.message : 'Something went wrong!';
                alert('Error: ' + errorMsg);
                $('#submit_due_btn').prop('disabled', false).text('Update Account');
            }
        });
    });
});
</script>
@endsection