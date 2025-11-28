@extends($layout)

@section('content')
@php
    // Determine which client data to use (client table vs staff_client_entries table)
    $clientData = $quotation->staffClientEntry ?? $quotation->client;
@endphp
<style>
    .quotation-summary-container {
        background: transparent;
        min-height: 100vh;
        padding: 2rem 0;
    }
    
    .summary-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        max-width: 900px;
        margin: 0 auto;
        overflow: hidden;
    }
    
    .summary-header {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        padding: 2rem;
        text-align: center;
        margin: -1px -1px 0 -1px;
    }
    
    .summary-header h2 {
        margin: 0;
        font-weight: 600;
        font-size: 1.8rem;
    }
    
    .summary-header p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
        font-size: 1rem;
    }
    
    .summary-body {
        padding: 2rem;
        width: 100%;
    }
    
    .summary-section {
        margin-bottom: 2rem;
        width: 100%;
    }
    
    .section-title {
        color: #2d3748;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .section-title i {
        color: #4facfe;
    }
    
    .info-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .info-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
    
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .info-row:last-child {
        border-bottom: none;
    }
    
    .info-label {
        color: #4a5568;
        font-weight: 500;
        margin: 0;
    }
    
    .info-value {
        color: #2d3748;
        font-weight: 600;
        margin: 0;
        text-align: right;
        max-width: 60%;
        word-wrap: break-word;
    }
    
    .product-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .product-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
    
    .product-title {
        color: #2d3748;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #4facfe;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .product-title i {
        color: #4facfe;
    }
    
    .total-amount {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 1rem;
        text-align: center;
    }
    
    .total-amount .info-row {
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
    }
    
    .total-amount .info-label {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.1rem;
    }
    
    .total-amount .info-value {
        color: white;
        font-size: 1.3rem;
        font-weight: 700;
    }
    
    .btn-group-custom {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
        flex-wrap: wrap;
    }
    
    .btn-custom {
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        border: none;
        min-width: 120px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        height: 44px;
    }
    
    .btn-primary-custom {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }
    
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(79, 172, 254, 0.3);
        color: white;
    }
    
    .btn-secondary-custom {
        background: #f7fafc;
        color: #4a5568;
        border: 2px solid #e2e8f0;
    }
    
    .btn-secondary-custom:hover {
        background: #edf2f7;
        border-color: #cbd5e0;
        transform: translateY(-2px);
        color: #2d3748;
    }
    
    .modal-content {
        border-radius: 15px;
        border: none;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }
    
    .modal-header {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        border-radius: 15px 15px 0 0;
        border: none;
    }
    
    .modal-title {
        font-weight: 600;
    }
    
    .list-group-item {
        border: none;
        border-bottom: 1px solid #e2e8f0;
        padding: 1rem 1.5rem;
        transition: all 0.3s ease;
    }
    
    .list-group-item:hover {
        background: #f8fafc;
    }
    
    .list-group-item:last-child {
        border-bottom: none;
    }
    
    .list-group-item a {
        text-decoration: none;
        color: #2d3748;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .list-group-item a:hover {
        color: #4facfe;
    }
    
    .date-info {
        background: rgba(79, 172, 254, 0.1);
        color: #4facfe;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        margin-bottom: 1rem;
        display: inline-block;
    }
    
    @media (max-width: 768px) {
        .quotation-summary-container {
            padding: 1rem 0;
        }
        
        .summary-body {
            padding: 1.5rem;
        }
        
        .summary-header {
            padding: 1.5rem;
        }
        
        .summary-header h2 {
            font-size: 1.5rem;
        }
        
        .btn-group-custom {
            flex-direction: column;
            align-items: center;
        }
        
        .btn-custom {
            width: 100%;
            max-width: 250px;
        }
        
        .info-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }
        
        .info-value {
            text-align: left;
            max-width: 100%;
        }
    }
</style>

<div class="quotation-summary-container">
    <div class="container">
        <div class="summary-card">
            <div class="summary-header">
                <h2><i class="fas fa-file-invoice"></i> Quotation Summary</h2>
                <p>Review your quotation details before proceeding</p>
            </div>
            
            <div class="summary-body">
                <!-- Payment Success Message -->
                @if(request()->get('payment') === 'success')
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border: none; border-radius: 12px; margin-bottom: 1.5rem;">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Payment Successful!</strong> Your payment has been processed successfully. Thank you for your business!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
                    </div>
                @endif
                
                <!-- Date Information -->
                <div class="date-info">
                    <i class="fas fa-calendar-alt"></i>
                    <strong>Date:</strong> {{ now()->format('d/m/Y') }}
                </div>
                
                <!-- Quotation & Client Details Section -->
                <div class="summary-section">
                    <div class="section-title">
                        <i class="fas fa-user-circle"></i>
                        Quotation & Client Details
                    </div>
                    
                    <div class="info-card">
                        <div class="info-row">
                            <p class="info-label">Quotation ID</p>
                            <p class="info-value">{{ $quotation->id ?? 'N/A' }}</p>
                        </div>
                        <div class="info-row">
                            <p class="info-label">Client Name</p>
                            <p class="info-value">{{ $clientData->name ?? 'N/A' }}</p>
                        </div>
                        <div class="info-row">
                            <p class="info-label">Phone Number</p>
                            <p class="info-value">{{ $clientData->phone ?? 'N/A' }}</p>
                        </div>
                        <div class="info-row">
                            <p class="info-label">Email</p>
                            <p class="info-value">{{ $clientData->email ?? 'N/A' }}</p>
                        </div>
                        <div class="info-row">
                            <p class="info-label">Delivery Address</p>
                            <p class="info-value">{{ $clientData->address ?? 'N/A' }}</p>
                        </div>
                        <div class="info-row">
                            <p class="info-label">City</p>
                            <p class="info-value">{{ $clientData->city ?? 'N/A' }}</p>
                        </div>
                        <div class="info-row">
                            <p class="info-label">Pincode</p>
                            <p class="info-value">{{ $clientData->zip ?? 'N/A' }}</p>
                        </div>
                        <div class="info-row">
                            <p class="info-label">Service Type</p>
                            <p class="info-value">{{ $quotation->service_type ?? 'N/A' }}</p>
                        </div>
                        <div class="info-row">
                            <p class="info-label">Zone</p>
                            <p class="info-value">{{ $quotation->zone->zones ?? 'N/A' }}</p>
                        </div>
                        <div class="info-row">
                            <p class="info-label">Estimated Delivery Date</p>
                            <p class="info-value">{{ $quotation->estimated_delivery_date ? $quotation->estimated_delivery_date->format('d/m/Y') : 'N/A' }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Product Details Section -->
                <div class="summary-section">
                    <div class="section-title">
                        <i class="fas fa-boxes"></i>
                        Product Details
                    </div>
                    
                    @foreach($quotation->items as $item)
                        <div class="info-card">
                            <div class="product-title">
                                <i class="fas fa-cube"></i>
                                {{ $item->product->name ?? 'Product' }}
                            </div>
                            
                            <div class="info-row">
                                <p class="info-label">Product Code</p>
                                <p class="info-value">{{ $item->product->product_code ?? 'N/A' }}</p>
                            </div>
                            <div class="info-row">
                                <p class="info-label">Required Quantity</p>
                                <p class="info-value">{{ $item->quantity ?? 'N/A' }}</p>
                            </div>
                            <div class="info-row">
                                <p class="info-label">Unit Price</p>
                                <p class="info-value">₹{{ number_format($item->unit_price ?? 0, 2) }}</p>
                            </div>
                            <div class="info-row">
                                <p class="info-label">Amount</p>
                                <p class="info-value">₹{{ number_format($item->amount ?? 0, 2) }}</p>
                            </div>
                            <div class="info-row">
                                <p class="info-label">Installation Area</p>
                                <p class="info-value">{{ $item->installation_area ?? ($item->product->installation_area ?? 'N/A') }}</p>
                            </div>
                            <div class="info-row">
                                <p class="info-label">Area (Zone)</p>
                                <p class="info-value">{{ $item->zone->zones ?? ($quotation->zone->zones ?? 'N/A') }}</p>
                            </div>
                            <div class="info-row">
                                <p class="info-label">Service Type</p>
                                <p class="info-value">{{ $quotation->service_type ?? 'N/A' }}</p>
                            </div>
                            
                            @if($item->adhesives && count($item->adhesives))
                                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                                    <h6 style="color: #4facfe; font-weight: 600; margin-bottom: 0.75rem;">
                                        <i class="fas fa-tools"></i> Adhesives
                                    </h6>
                                    @foreach($item->adhesives as $adh)
                                        <div class="info-row" style="padding-left: 1rem;">
                                            <p class="info-label">{{ $adh->adhesive->name ?? 'Adhesive' }}</p>
                                            <p class="info-value">{{ $adh->units ?? 'N/A' }} units</p>
                                        </div>
                                        <div class="info-row" style="padding-left: 1rem;">
                                            <p class="info-label">Unit Price</p>
                                            <p class="info-value">₹{{ number_format($adh->unit_price ?? 0, 2) }}</p>
                                        </div>
                                        <div class="info-row" style="padding-left: 1rem;">
                                            <p class="info-label">Amount</p>
                                            <p class="info-value">₹{{ number_format($adh->amount ?? 0, 2) }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                                    <p style="color: #a0aec0; font-style: italic; margin: 0;">
                                        <i class="fas fa-info-circle"></i> No adhesives required for this product
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                    
                    <!-- Total Amount -->
                    <div class="total-amount">
                        <div class="info-row">
                            <p class="info-label">Total Amount</p>
                            <p class="info-value">₹{{ number_format($quotation->total_amount ?? 0, 2) }}</p>
                        </div>
                    </div>
                </div>
                <!--  -->
                <!-- Action Buttons -->
                <div class="btn-group-custom">
                    <a href="{{ route('quotations.client_details', $quotation->id) }}" class="btn-custom btn-secondary-custom">
                        <i class="fas fa-arrow-left"></i>
                        Back
                    </a>
                    <button type="button" class="btn-custom btn-secondary-custom" data-bs-toggle="modal" data-bs-target="#shareModal">
                        <i class="fas fa-share"></i>
                        Share
                    </button>
                    <a href="{{ route('quotations.payment_terms') }}" class="btn-custom btn-primary-custom">
                        <i class="fas fa-check"></i>
                        Confirm
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Share Modal -->
        <div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="shareModalLabel">Share Quotation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <ul class="list-group">
                            <li class="list-group-item">
                                <a href="{{ route('quotations.download', $quotation->id) }}">
                                    📄 Download PDF
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="{{ route('quotations.share', $quotation->id) }}">
                                    ✉️ Share via Email
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="https://wa.me/?text={{ urlencode('Please find your quotation here: ' . asset('storage/quotations/quotation_' . $quotation->id . '.pdf')) }}" target="_blank">
                                    🟢 Share via WhatsApp (as link)
                                </a>
                                <br>
                                <small class="text-muted">To send the actual PDF file, download it first and attach it in WhatsApp.</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@endsection