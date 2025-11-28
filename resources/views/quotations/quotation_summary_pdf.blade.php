<!-- resources/views/quotations/quotation_summary_pdf.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Quotation</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { background:rgb(135, 107, 174); color: #fff; padding: 10px 0; text-align: center; font-size: 22px; font-weight: bold; }
        .company-logo { width: 100px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .table th, .table td { border: 1px solid #888; padding: 6px; text-align: left; }
        .table th { background: #f2f2f2; }
        .price-table th, .price-table td { text-align: center; }
        .section-title { background: #f2f2f2; font-weight: bold; padding: 8px; }
        .totals-table td { border: none; }
        .red-header { background: #d32f2f; color: black; text-align: center; font-weight: bold; }
        .footer { margin-top: 30px; text-align: center; color: #d32f2f; font-weight: bold; }
        .small { font-size: 10px; }
    </style>
</head>
<body>
@php
    // Determine which client data to use (client table vs staff_client_entries table)
    $clientData = $quotation->staffClientEntry ?? $quotation->client;
@endphp
    <!-- Logo and Lived Dream Centered -->
    <table style="width:100%; margin-bottom: 16px;">
        <tr>
            <td style="text-align:center;">
                <img src="{{ public_path('img/WhatsApp Image 2025-02-21 at 12.10.11 1.png') }}" alt="" style="height:2rem; vertical-align:middle; margin-right:10px;">
                <span style="font-size:22px; font-weight:bold; vertical-align:middle;">Lived Dream</span>
            </td>
        </tr>
    </table>

    <!-- Quotation Heading Centered with Spacing -->
    <div style="background:#d32f2f; color:#fff; text-align:center; font-size:22px; font-weight:bold; padding:12px 0; margin-bottom:20px;">
        Quotation
    </div>

    <!-- Company & Quotation Info Table (as is) -->
    <table class="table" style="margin-bottom:0;">
        <tr>
            <td style="width:60%">
                <strong>Company Name:</strong> {{ $companyName ?? 'Lived Dream' }}<br>
                <strong>Date:</strong> {{ $quotation->created_at ? $quotation->created_at->format('d/m/Y') : '' }}
            </td>
            <td style="width:40%">
                <strong>Quote No:</strong> {{ $quotation->id ?? '' }}<br>
              
            </td>
        </tr>
    </table>

    <!-- Bill To Heading Centered with Spacing -->
    <div style="text-align:center; font-weight:bold; background:#f2f2f2; margin:24px 0 8px 0; padding:6px 0;">
        Bill To
    </div>

    <!-- Bill To -->
    <table class="table" style="margin-bottom:0;">
        <tr>
            <td><strong>Name:</strong> {{ $clientData->name ?? '' }}</td>
            <td><strong>Phone No.:</strong> {{ $clientData->phone ?? '' }}</td>
        </tr>
        <tr>
            <td><strong>Address:</strong> {{ $clientData->address ?? '' }}</td>
            <td><strong>Email ID:</strong> {{ $clientData->email ?? '' }}</td>
        </tr>
        <!-- <tr>
            <td><strong>GSTIN:</strong> {{ $clientData->gst_number ?? '' }}</td>
            <td></td>
        </tr> -->
    </table>

    <!-- Price Description Heading Centered with Spacing -->
    <div style="text-align:center; font-weight:bold; background:#f2f2f2; margin:24px 0 8px 0; padding:6px 0;">
        Price Description
    </div>

    <!-- Price Description -->
    <table class="table price-table">
        <thead>
            <tr class="red-header">
                <th>SL No.</th>
                <th>Description</th>
                <th>Unit</th>
                <th>Quantity</th>
                <th>Price/Unit</th>
                <th>GST (%)</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $i => $item)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $item->product->name ?? '' }}</td>
                <td>{{ $item->product->unit ?? '' }}</td>
                <td>{{ $item->quantity ?? '' }}</td>
                <td>{{ $item->unit_price ?? '' }}</td>
                <td>{{ $item->product->gst_percentage ?? '' }}</td>
                <td>{{ $item->amount ?? '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals -->
    <!-- <table class="table totals-table" style="width:100%; margin-bottom:0;">
        <tr>
            <td style="width:60%; vertical-align:top;">
                <strong>Grand Total (in words):</strong> {{ $amountInWords ?? '' }}
            </td>
            <td style="width:40%;">
                <table style="width:100%;">
                    
                    <tr>
                        <td>Sub Total:</td>
                        <td>{{ $quotation->subtotal ?? '' }}</td>
                    </tr>
                    <tr>
                        <td>Discount:</td>
                        <td>{{ $quotation->discount ?? '' }}</td>
                    </tr>
                   
                    <tr>
                        <td><strong>Grand Total:</strong></td>
                        <td><strong>{{ $quotation->total_amount ?? '' }}</strong></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table> -->

    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; margin: 16px 0;">
        <div style="font-weight: bold; margin-bottom: 4px;">
            Grand Total (in words): {{ $amountInWords ?? '' }}
        </div>
        <div style="font-weight: bold;">
            Grand Total: {{ $quotation->total_amount ?? '' }}
        </div>
    </div>

   

    <!-- Product Details Section (matching HTML summary layout) -->
    <div class="section-title">Product Details</div>
    @foreach($quotation->items as $item)
        <table class="table" style="margin-bottom: 10px;">
            <tr><td class="label">Product Name</td><td>{{ $item->product->name ?? 'N/A' }}</td></tr>
            <tr><td class="label">Product Code</td><td>{{ $item->product->product_code ?? 'N/A' }}</td></tr>
            <tr><td class="label">Required Quantity</td><td>{{ $item->quantity ?? 'N/A' }}</td></tr>
            <tr><td class="label">Unit Price</td><td>{{ $item->unit_price ?? 'N/A' }}</td></tr>
            <tr><td class="label">Amount</td><td>{{ $item->amount ?? 'N/A' }}</td></tr>
            <tr><td class="label">Installation Area</td><td>{{ $item->installation_area ?? ($item->product->installation_area ?? 'N/A') }}</td></tr>
            <tr><td class="label">Area (Zone)</td><td>{{ $item->zone->zones ?? ($quotation->zone->zones ?? 'N/A') }}</td></tr>
            <tr><td class="label">Service Type</td><td>{{ $quotation->service_type ?? 'N/A' }}</td></tr>
            @if($item->adhesives && count($item->adhesives))
                @foreach($item->adhesives as $adh)
                    <tr><td class="label">Adhesive Name</td><td>{{ $adh->adhesive->name ?? 'N/A' }}</td></tr>
                    <tr><td class="label">Required Quantity</td><td>{{ $adh->units ?? 'N/A' }}</td></tr>
                    <tr><td class="label">Unit Price</td><td>{{ $adh->unit_price ?? 'N/A' }}</td></tr>
                    <tr><td class="label">Amount</td><td>{{ $adh->amount ?? 'N/A' }}</td></tr>
                @endforeach
            @else
                <tr><td class="label">Adhesive Name</td><td>N/A</td></tr>
                <tr><td class="label">Required Quantity</td><td>N/A</td></tr>
                <tr><td class="label">Unit Price</td><td>N/A</td></tr>
                <tr><td class="label">Amount</td><td>N/A</td></tr>
            @endif
        </table>
    @endforeach

    @php
        $latestPayment = $quotation->payments->sortByDesc('created_at')->first();
        $paymentDescription = $quotation->payment_description ?? ($latestPayment->payment_description ?? null);
        $paidAmount = $quotation->payments->sum('amount');
        $unpaidAmount = max(0, $quotation->total_amount - $paidAmount);
        $isPaid = $unpaidAmount == 0;
    @endphp
    @if($paymentDescription || $paidAmount > 0)
    <div style="margin-bottom: 20px;">
        <div class="section-title">Payment Details</div>
        <table class="table" style="margin-bottom:0;">
            <tr>
                <td><strong>Payment Description</strong></td>
                <td>{{ $paymentDescription }}</td>
            </tr>
            <tr>
                <td><strong>Status</strong></td>
                <td>
                    @if($paidAmount == $quotation->total_amount)
                        Paid
                    @elseif($paidAmount > 0)
                        Advanced
                    @else
                        Unpaid
                    @endif
                </td>
            </tr>
            <tr>
                <td><strong>Paid Amount</strong></td>
                <td>₹{{ number_format($paidAmount, 2) }}</td>
            </tr>
            @if($paidAmount < $quotation->total_amount)
            <tr>
                <td><strong>Unpaid Amount</strong></td>
                <td>₹{{ number_format($unpaidAmount, 2) }}</td>
            </tr>
            @endif
            <tr>
                <td><strong>Advance Payment</strong></td>
                <td>₹{{ number_format($quotation->advance_payment, 2) }}</td>
            </tr>
          
            @if($quotation->remark)
            <tr>
                <td><strong>Remark</strong></td>
                <td>{{ $quotation->remark }}</td>
            </tr>
            @endif
        </table>
    </div>
    @endif


    <!-- Terms & Conditions -->
    <div class="section-title">Terms & Conditions</div>
    <div class="small">
        {{ $terms ?? 'Your terms and conditions go here.' }}
    </div>

    <!-- Declaration & Signature -->
    <table class="table" style="margin-top:10px;">
        <tr>
            <td style="width:70%;">
                <strong>Declaration:</strong><br>
                {{ $declaration ?? 'We declare that this quotation shows the actual price of the goods described and that all particulars are true and correct.' }}
            </td>
            <td style="width:30%; text-align:center;">
                <strong>Seal & Signature</strong>
            </td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="footer">
        Thanks for business with us!!! Please visit us again !!!
    </div>
   
</body>
</html>
