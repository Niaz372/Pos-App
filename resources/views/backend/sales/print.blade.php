<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $sale->invoice_no ?? 'N/A' }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #444; margin: 0; padding: 20px; background-color: #fafafa; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); font-size: 14px; line-height: 24px; color: #444; background: #fff; }
        .invoice-box table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        .invoice-box table td { padding: 8px; vertical-align: top; }
        
        .invoice-box table tr.top table td.title { font-size: 35px; font-weight: bold; color: #1e3a8a; line-height: 40px; }
        .invoice-box table tr.information table td { padding-bottom: 25px; padding-top: 15px; }
        
        /* আইটেম টেবিল স্টাইল */
        .items-table { width: 100%; margin-top: 20px; margin-bottom: 20px; }
        .items-table th { background: #f1f5f9; color: #1e293b; border-bottom: 2px solid #cbd5e1; font-weight: bold; padding: 10px 8px; text-align: left; }
        .items-table td { border-bottom: 1px solid #f1f5f9; padding: 10px 8px; }
        
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; display: inline-block; }
        .bg-success { background: #d4edda; color: #155724; }
        .bg-danger { background: #f8d7da; color: #721c24; }
        
        /* সামারি সেকশন */
        .summary-container { float: right; width: 280px; margin-top: 10px; }
        .summary-container table tr td { padding: 5px 0; }
        .summary-container table tr td:last-child { text-align: right; font-weight: 600; }
        .clear-fix { clear: both; }

        /* 🚀 থার্মাল প্রিন্টারের জন্য স্পেশাল সিএসএস ওভাররাইড */
        @media print { 
            @page {
                size: 80mm auto; /* 🎯 থার্মাল পেপার রোল সাইজ ফিক্সড (80mm) */
                margin: 0;
            }
            body { 
                background: none; 
                padding: 0; 
                margin: 0;
                color: #000;
                font-size: 12px; /* থার্মাল প্রিন্টের জন্য উপযুক্ত ফন্ট সাইজ */
            }
            .invoice-box { 
                border: none; 
                box-shadow: none; 
                padding: 5mm; 
                width: 74mm; /* রোল উইডথ অ্যাডজাস্টমেন্ট */
                max-width: 100%;
            }
            .invoice-box table tr.top table td.title { 
                font-size: 22px; 
                line-height: 26px; 
            }
            .invoice-box table tr.information table td {
                padding-bottom: 10px;
                padding-top: 5px;
            }
            /* দুই পাশের কলামগুলোকে থার্মাল পেপারে উপর-নিচ করা হলো */
            .invoice-box table tr.top table td,
            .invoice-box table tr.information table td {
                display: block;
                width: 100% !important;
                text-align: left !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            .items-table { margin-top: 10px; margin-bottom: 10px; }
            .items-table th { padding: 5px 2px; font-size: 11px; background: none; border-bottom: 1px solid #000; }
            .items-table td { padding: 6px 2px; font-size: 11px; border-bottom: 1px dashed #ccc; }
            
            .summary-container { 
                float: none; 
                width: 100%; 
                margin-top: 10px; 
                border-top: 1px solid #000;
            }
            .summary-container table { width: 100%; }
            
            .no-print { display: none; } 
            .badge { padding: 0; background: none; color: #000; font-size: 12px; }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2">
                    <table style="width: 100%;">
                        <tr>
                            <td class="title">
                                @if(file_exists(public_path('backend/assets/img/logo.png')))
                                    <img src="{{ asset('backend/assets/img/logo.png') }}" style="max-width:120px;">
                                @else
                                    <span style="font-size: 24px; color: #2563eb; font-weight: bold;">Code World BD</span>
                                @endif
                            </td>
                            <td style="text-align: right; padding-top: 10px;">
                                <strong>Invoice #: {{ $sale->invoice_no ?? 'N/A' }}</strong><br>
                                Date: {{ isset($sale->sale_date) ? \Carbon\Carbon::parse($sale->sale_date)->format('d M, Y') : \Carbon\Carbon::now()->format('d M, Y') }}<br>
                                Status: <span class="badge {{ ($sale->paid_amount >= $sale->total_amount) ? 'bg-success' : 'bg-danger' }}">
                                    {{ ($sale->paid_amount >= $sale->total_amount) ? 'PAID' : 'DUE' }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="information">
                <td colspan="2">
                    <table style="width: 100%;">
                        <tr>
                            <td>
                                <strong style="color: #1e3a8a;">From:</strong><br>
                                <strong>Code World BD</strong><br>
                                Feni, Bangladesh<br>
                                Phone: +8801XXXXXXXXX
                            </td>
                            <td style="text-align: right;">
                                <strong style="color: #1e3a8a;">To:</strong><br>
                                {{ $sale->customer->name ?? 'Walk-in Customer' }}<br>
                                {{ $sale->customer->phone ?? 'N/A' }}<br>
                                {{ $sale->customer->email ?? '' }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 8%;">SL</th>
                    <th style="width: 47%;">Medicine Name</th>
                    <th style="width: 10%; text-align: center;">Qty</th>
                    <th style="width: 15%; text-align: right;">Price</th>
                    <th style="width: 20%; text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @if($sale->items && $sale->items->count() > 0)
                    @foreach($sale->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td> 
                            <td>
                                <strong>{{ $item->product->name ?? 'Product Deleted' }}</strong>
                            </td>
                            <td style="text-align: center;">{{ $item->qty }}</td>
                            <td style="text-align: right;">{{ number_format($item->unit_price, 2) }}</td>
                            <td style="text-align: right;">
                                {{ number_format(($item->qty * $item->unit_price), 2) }}
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" style="text-align: center;">
                            Details Unavailable
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

        <div class="summary-container">
            <table>
                <tr>
                    <td style="color: #666;">Subtotal:</td>
                    <td>৳ {{ number_format($sale->subtotal ?? $sale->total_amount, 2) }}</td>
                </tr>
                
                @if(isset($sale->discount) && $sale->discount > 0)
                <tr>
                    <td style="color: #dc2626;">Discount {{ ($sale->discount_type ?? '') == 'percent' ? '('.$sale->discount.'%)' : '' }}:</td>
                    <td style="color: #dc2626;">- ৳ {{ number_format($sale->discount_amount ?? $sale->discount, 2) }}</td>
                </tr>
                @endif
                
                <tr style="border-top: 1px solid #cbd5e1;">
                    <td style="font-size: 14px; font-weight: bold; color: #1e3a8a;">Grand Total:</td>
                    <td style="font-size: 14px; font-weight: bold; color: #1e3a8a;">৳ {{ number_format($sale->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td style="color: #16a34a; font-weight: 500;">Paid Amount:</td>
                    <td style="color: #16a34a;">৳ {{ number_format($sale->paid_amount, 2) }}</td>
                </tr>

                {{-- 🎯 কন্ডিশনাল চেঞ্জ/ফেরত এবং ডিউ এমাউন্ট ডাইনামিক হিসাব --}}
                @if($sale->paid_amount > $sale->total_amount)
                    <tr style="border-top: 1px dashed #16a34a;">
                        <td style="font-weight: bold; color: #17a2b8;">Change Amount (ফেরত):</td>
                        <td style="color: #17a2b8;">৳ {{ number_format(($sale->paid_amount - $sale->total_amount), 2) }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 500; color: #dc2626;">Due Amount:</td>
                        <td style="color: #dc2626;">৳ 0.00</td>
                    </tr>
                @else
                    <tr style="border-top: 1px dashed #e2e8f0;">
                        <td style="font-weight: 500; color: #dc2626;">Due Amount:</td>
                        <td style="color: #dc2626;">৳ {{ number_format(($sale->total_amount - $sale->paid_amount), 2) }}</td>
                    </tr>
                @endif
            </table>
        </div>
        
        <div class="clear-fix"></div>

        <div style="text-align: center; margin-top: 25px; border-top: 1px solid #f1f5f9; padding-top: 15px;">
            <p style="font-style: italic; color: #666; margin-bottom: 10px; font-size: 12px;">Thank you for your business!</p>
            <button class="no-print" onclick="window.print()" style="padding: 10px 24px; background-color: #2563eb; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                Print Invoice
            </button>
        </div>
    </div>
</body>
</html>