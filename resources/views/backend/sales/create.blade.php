@extends('backend.layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* POSMASTER কাস্টম থিম */
    .pos-digital-screen {
        background: radial-gradient(circle, #1a1a1a 0%, #000000 100%);
        color: #00ff66;
        font-family: 'Digital-7', 'Courier New', Courier, monospace;
        text-shadow: 0 0 12px rgba(0, 255, 102, 0.8);
        border: 2px solid #222;
    }
    .pos-table-container {
        height: calc(100vh - 340px);
        min-height: 350px;
        overflow-y: auto;
    }
    .pos-left-panel { background-color: #f8fafc; border: 1px solid #e2e8f0; }
    .pos-right-panel { background-color: #f1f5f9; border-left: 2px solid #cbd5e1; }
    
    /* Select2 এর গ্লোবাল বর্ডার ও স্টাইল ঠিক করা */
    .select2-container--default .select2-selection--single {
        height: 45px !important;
        border: 2px solid #3b82f6 !important;
        background-color: #eff6ff !important;
        border-radius: 6px !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 43px !important;
    }
    
    /* 🎯 কাস্টমার ইনপুট গ্রুপ পারফেক্ট ফিক্স */
.customer-input-group {
    display: flex !important;
    position: relative;
    width: 100% !important;
}

/* Select2 কে ফ্লেক্সিবল করা যাতে সে বাটনের জন্য জায়গা ছাড়ে */
.customer-input-group .select2-container {
    flex: 1 1 auto !important;
    width: 1% !important; /* এটি বুটস্ট্র্যাপের ডিফল্ট ট্রিক, যা সিলেক্টটুর জোরপূর্বক উইডথকে আটকায় */
    min-width: 0 !important;
}

.customer-input-group .select2-container--default .select2-selection--single {
    border-top-right-radius: 0 !important;
    border-bottom-right-radius: 0 !important;
    border-top-left-radius: 6px !important;
    border-bottom-left-radius: 6px !important;
}

/* 🎯 প্লাস বাটনটিকে তার আসল সাইজে ফিরিয়ে আনা এবং লক করা */
.customer-input-group .custom-btn-plus {
    width: 45px !important;
    height: 45px !important;
    border-top-left-radius: 0 !important;
    border-bottom-left-radius: 0 !important;
    border-top-right-radius: 6px !important;
    border-bottom-right-radius: 6px !important;
    padding: 0 !important;
    display: flex !important;
    align-items: center;
    justify-content: center;
    flex-shrink: 0 !important; /* বাটনকে কোনো অবস্থাতেই চেপে ছোট বা গায়েব হতে দেবে完 */
}

    .pos-select-custom {
        height: 45px !important;
        font-weight: 600;
        border: 2px solid #cbd5e1 !important;
        border-radius: 6px !important;
    }
    .pos-input-paid { border: 2px solid #28C76F !important; background-color: #f0fdf4 !important; }
    .shortcut-bar { background: linear-gradient(90deg, #1e293b 0%, #0f172a 100%); }
</style>
@endpush

@section('content')
<div class="row g-0 rounded-3 overflow-hidden shadow-lg">
    
    <div class="col-lg-8 col-md-12 p-3 pos-left-panel">
        <div class="card border-0 shadow-sm mb-3" style="background-color: #ffffff;">
            <div class="card-body p-3">
                <div class="row g-3">
                    
                    <div class="col-md-5 col-12">
                        <label class="form-label font-weight-bold text-dark mb-1"><i class="fa fa-user text-secondary me-1"></i> Customer Selection</label>
                        <div class="customer-input-group">
                            <select class="form-control" id="customer_id" name="customer_id">
                                <option value="1">Walk-in Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-primary custom-btn-plus shadow-sm" type="button" data-bs-toggle="modal" data-bs-target="#create_customer_modal">
                                <i class="fa fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-7 col-12">
                        <label class="form-label font-weight-bold text-primary mb-1"><i class="fa fa-search me-1"></i> Search Medicine & Product (Type Name...)</label>
                        <select class="form-control" id="product_selector" style="width: 100%;">
                            <option value="">Search here or Scan Barcode...</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->selling_price ?? $product->price }}">
                                    {{ $product->name }} (Stock: {{ $product->quantity }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive pos-table-container">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="bg-primary text-white sticky-top">
                            <tr>
                                <th class="ps-3" style="width: 45%;">Product Description</th>
                                <th class="text-center" style="width: 15%;">QTY</th>
                                <th class="text-end" style="width: 15%;">RPU (Price)</th>
                                <th class="text-end" style="width: 15%;">Subtotal</th>
                                <th class="text-center pe-3" style="width: 10%;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="cart_body" class="bg-white"></tbody>
                    </table>
                </div>
                <div class="shortcut-bar text-light p-2 text-center small">
                    <span class="me-3"><kbd class="bg-primary">F1</kbd> Product Search</span>
                    <span class="me-3"><kbd class="bg-success">F3</kbd> Paid Amount</span>
                    <span><kbd class="bg-warning text-dark">Enter</kbd> Submit Sale</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-12 p-3 pos-right-panel">
        <div class="card border-0 shadow-sm h-100 bg-white">
            <div class="card-body p-3 d-flex flex-column justify-content-between">
                
                <div>
                    <div class="pos-digital-screen text-center py-3 rounded mb-3 shadow-sm">
                        <div class="text-uppercase small tracking-wider font-weight-bold text-muted">Total Payable</div>
                        <div class="display-6 font-weight-bold">৳ <span id="digital_total_display">0.00</span></div>
                    </div>

                    <div class="setvalue mb-2">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-1 py-2 text-secondary">
                                <span>Total Item Types</span>
                                <span class="badge bg-dark rounded-pill fs-6" id="total_items">0</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-1 py-2 text-secondary">
                                <span>Subtotal</span>
                                <span class="font-weight-bold text-dark fs-6">৳ <span id="total_amount">0.00</span></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-1 py-2 text-secondary">
                                <span>Govt Tax / Vat</span>
                                <span class="font-weight-bold text-muted">৳ 0.00</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-2 py-3 bg-danger-light rounded mt-1 border-start border-danger border-3">
                                <span><h5 class="font-weight-bold text-danger mb-0 fs-5">Grand Total</h5></span>
                                <span class="mb-0 text-danger font-weight-bold fs-4">৳ <span id="grand_total">0.00</span></span>
                            </li>
                        </ul>
                    </div>

                    <div class="p-2 rounded mb-3" style="background-color: #fef08a; border: 1px solid #eab308;">
                        <div class="row align-items-center g-2">
                            <div class="col-5">
                                <span class="font-weight-bold text-dark small"><i class="fa fa-tag me-1"></i> Discount:</span>
                            </div>
                            <div class="col-7">
                                <div class="input-group input-group-sm">
                                    <input type="number" id="discount_input" class="form-control font-weight-bold text-end" value="0" min="0">
                                    <select id="discount_type" class="form-select form-select-sm font-weight-bold" style="max-width: 65px;">
                                        <option value="flat">৳</option>
                                        <option value="percent">%</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 mb-3" style="background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                        <div class="row align-items-center g-2 mb-3">
                            <div class="col-5">
                                <h6 class="mb-0 font-weight-bold text-success"><i class="fa fa-money-bill-wave me-1"></i> Paid Amt:</h6>
                            </div>
                            <div class="col-7">
                                <input type="number" id="paid_amount_input" class="form-control form-control-lg text-end font-weight-bold text-success pos-input-paid fs-5" placeholder="0.00">
                            </div>
                        </div>
                        <div class="row align-items-center g-2">
                            <div class="col-5">
                                <h6 class="mb-0 font-weight-bold text-danger"><i class="fa fa-exclamation-circle me-1"></i> Due / Return:</h6>
                            </div>
                            <div class="col-7 text-end">
                                <h4 id="due_amount_display" class="mb-0 text-danger font-weight-bold fs-5">৳ 0.00</h4>
                            </div>
                        </div>
                    </div>

                    <label class="form-label font-weight-bold text-secondary small uppercase tracking-wider mb-2">Mode of Payment</label>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><div class="payment-method-card text-center p-2 rounded shadow-sm active" data-method="cash"><div class="small font-weight-bold">CASH</div></div></div>
                        <div class="col-6"><div class="payment-method-card text-center p-2 rounded shadow-sm" data-method="card"><div class="small font-weight-bold">CARD</div></div></div>
                    </div>
                </div>

                <button type="button" class="btn btn-submit btn-warning text-dark btn-lg w-100 py-3 font-weight-bold shadow"><i class="fa fa-print me-2"></i> Print & Submit Sale</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="create_customer_modal" tabindex="-1" aria-labelledby="createCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title text-white mb-0" id="createCustomerModalLabel"><i class="fa fa-user-plus me-2"></i>Add New Customer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="quickCustomerForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-secondary">Customer Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Enter customer name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-secondary">Phone / Mobile Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="Enter mobile number">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-secondary">Address (Optional)</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Enter address"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4" id="saveCustomerBtn">Save & Select</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // 🎯 প্রোডাক্ট সিলেক্টর Select2
    $('#product_selector').select2({
        placeholder: "Type Medicine/Product Name...",
        allowClear: true
    });
      // 🎯 কাস্টমার Select2 ফিক্স (ড্রপডাউনের উইডথ কন্টেইনারের ভেতরে লক করা)
        $('#customer_id').select2({
         placeholder: "Search or Select Customer...",
         allowClear: false,
         width: '100%', // উইডথ ১০০% করে দিন
         dropdownParent: $('#customer_id').parent() // এটি ড্রপডাউনকে তার নিজের বক্সের বাইরে ছড়াতে দেবে না
         });
    $('.payment-method-card').on('click', function() {
        $('.payment-method-card').removeClass('active');
        $(this).addClass('active');
    });

    // প্রোডাক্ট সিলেক্ট ও কার্ট অ্যাডমিশন
    $('#product_selector').on('select2:select', function(e) {
        let productId = $(this).val();
        let selectedOption = $(this).find('option:selected');
        let productName = selectedOption.text().split('(')[0].trim();
        let productPrice = parseFloat(selectedOption.data('price')) || 0;

        if (productId) {
            if ($('#item_' + productId).length > 0) {
                alert('This product is already in the cart!');
                $(this).val('').trigger('change');
                return;
            }

            let html = `
                <tr id="item_${productId}">
                    <td class="ps-3 font-weight-bold text-dark">${productName}</td>
                    <td class="text-center">
                        <input type="number" class="form-control qty-input font-weight-bold text-center mx-auto" value="1" min="1" style="width: 80px;">
                    </td>
                    <td class="unit-price text-end">${productPrice.toFixed(2)}</td>
                    <td class="subtotal font-weight-bold text-primary text-end">${productPrice.toFixed(2)}</td>
                    <td class="text-center">
                        <a href="javascript:void(0);" class="delete-item text-danger"><i class="fa fa-trash"></i></a>
                    </td>
                </tr>`;
            $('#cart_body').append(html);
            calculateTotal();
            $(this).val('').trigger('change'); 
        }
    });

    $(document).on('input change', '.qty-input', function() {
        let qty = parseInt($(this).val()) || 0;
        let price = parseFloat($(this).closest('tr').find('.unit-price').text()) || 0;
        $(this).closest('tr').find('.subtotal').text((qty * price).toFixed(2));
        calculateTotal();
    });

    $(document).on('click', '.delete-item', function() {
        $(this).closest('tr').remove();
        calculateTotal();
    });

    $(document).on('input change', '#discount_input, #discount_type, #paid_amount_input', function() {
        calculateTotal();
    });

    // ক্যালকুলেশন ইঞ্জিন কোর লজিক
    function calculateTotal() {
        let subtotal = 0;
        let count = 0;
        $('.subtotal').each(function() { 
            subtotal += parseFloat($(this).text()) || 0; 
            count++;
        });
        
        let discountVal = parseFloat($('#discount_input').val()) || 0;
        let discountType = $('#discount_type').val();
        let totalDiscount = 0;

        if (discountType === 'percent') {
            totalDiscount = (subtotal * discountVal) / 100;
        } else {
            totalDiscount = discountVal;
        }

        let grandTotal = subtotal - totalDiscount;
        if(grandTotal < 0) grandTotal = 0;

        let paidAmount = parseFloat($('#paid_amount_input').val()) || 0;
        let dueAmount = grandTotal - paidAmount;

        $('#total_amount').text(subtotal.toFixed(2));
        $('#grand_total, #digital_total_display').text(grandTotal.toFixed(2));
        $('#total_items').text(count);
        
        if(dueAmount > 0) {
            $('#due_amount_display').text('৳ ' + dueAmount.toFixed(2)).removeClass('text-success').addClass('text-danger');
        } else {
            $('#due_amount_display').text('৳ ' + Math.abs(dueAmount).toFixed(2) + ' (Return)').removeClass('text-danger').addClass('text-success');
        }
    }

    // সেলস সাবমিশন অবজেক্ট
    $(document).on('click', '.btn-submit', function() {
        let items = [];
        $('#cart_body tr').each(function() {
            items.push({
                product_id: $(this).attr('id').replace('item_', ''),
                qty: $(this).find('.qty-input').val(),
                price: $(this).find('.unit-price').text()
            });
        });

        if (items.length === 0) { return alert('Cart is empty!'); }

        let submitBtn = $(this);
        submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-2"></i> Processing...');

        $.ajax({
            url: "{{ route('sales.store') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                customer_id: $('#customer_id').val(),
                subtotal: $('#total_amount').text(),
                discount: $('#discount_input').val() || 0,
                discount_type: $('#discount_type').val(),
                total_amount: $('#grand_total').text(),
                paid_amount: $('#paid_amount_input').val() || 0,
                payment_method: $('.payment-method-card.active').data('method'),
                items: items
            },
            success: function(response) {
                if(response.status == 'success') {
                    var printUrl = "{{ url('/sales/print') }}/" + response.sale_id;
                    window.open(printUrl, '_blank');
                    
                    setTimeout(function() {
                        location.reload();
                    }, 500);
                } else {
                    alert('Error: ' + response.message);
                    submitBtn.prop('disabled', false).html('<i class="fa fa-print me-2"></i> Print & Submit Sale');
                }
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON ? xhr.responseJSON.message : 'Something went wrong!';
                alert('Submission Failed: ' + errorMsg);
                submitBtn.prop('disabled', false).html('<i class="fa fa-print me-2"></i> Print & Submit Sale');
            }
        });
    });

    // কাস্টমার ফর্ম দ্রুত সাবমিট করার Ajax লজিক
    $('#quickCustomerForm').on('submit', function(e) {
        e.preventDefault();

        let formData = $(this).serialize();
        let saveBtn = $('#saveCustomerBtn');
        saveBtn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: "{{ route('customers.storeQuick') }}", 
            method: "POST",
            data: formData,
            success: function(response) {
                if(response.status === 'success' || response.customer) {
                    let customer = response.customer;
                    
                    let newOption = new Option(customer.name, customer.id, true, true);
                    $('#customer_id').append(newOption).trigger('change');
                    
                    $('#quickCustomerForm')[0].reset();
                    $('#create_customer_modal').modal('hide');
                    alert('Customer Added and Selected Successfully!');
                } else {
                    alert('Error: ' + (response.message || 'Could not save customer.'));
                }
                saveBtn.prop('disabled', false).text('Save & Select');
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to save customer.';
                alert('Error: ' + errorMsg);
                saveBtn.prop('disabled', false).text('Save & Select');
            }
        });
    });
});
</script>
@endpush