@php
    // Determine which layout to use based on authentication guards
    $webGuardCheck = auth()->guard('web')->check();
    $clientGuardCheck = auth()->guard('client')->check();
    
    $isAdmin = false;
    $isEmployee = false;
    
    if ($webGuardCheck) {
        $user = auth()->guard('web')->user();
        if (isset($user->usertype)) {
            $isAdmin = $user->usertype === 1;
            $isEmployee = $user->usertype === 2;
        }
    }
    
    // Admin/Employee get admin navbar, everyone else (including client guard) gets customer navbar
    if ($isAdmin || $isEmployee) {
        $layout = 'layouts.nav';
    } else {
        $layout = 'layouts.customer-nav';
    }
    
    // Determine which client data to use (client table vs staff_client_entries table)
    $clientData = $quotation->staffClientEntry ?? $quotation->client;
@endphp

@extends($layout)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-text me-2 text-primary" style="font-size: 1.7rem;"></i>
                            <div>
                                <h4 class="mb-0 fw-bold">
                                    Quotation  {{ $quotation->id }} 
                                </h4>
                               
                            </div>
                        </div>
                        <!-- <span class="badge bg-{{ $quotation->status === 'accepted' ? 'success' : ($quotation->status === 'rejected' ? 'danger' : 'primary') }} fs-6 px-3 py-2">
                            {{ ucfirst($quotation->status) }}
                        </span> -->
                        <div class="d-flex gap-2">
                            @php
                                $totalPaid = $quotation->payments->sum('amount');
                                $remainingAmount = $quotation->total_amount - $totalPaid;
                            @endphp
                          
                            <a href="{{ route('quotations.download', $quotation->id) }}" class="btn btn-outline-danger">
                                <i class="fa fa-file-pdf-o me-1"></i> Download PDF
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Client Information -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-primary mb-0 text-start">Client Details</h5>
                            @if($quotation->staffClientEntry)
                                <span class="badge bg-info">
                                    <i class="fa fa-database"></i> Staff Entry
                                    @if($quotation->staffClientEntry->staff)
                                        - By: {{ $quotation->staffClientEntry->staff->name ?? $quotation->staffClientEntry->staff->username }}
                                        ({{ ucfirst($quotation->staffClientEntry->staff_type) }})
                                    @endif
                                </span>
                            @elseif($quotation->client)
                                <span class="badge bg-success">
                                    <i class="fa fa-user"></i> Customer Entry
                                </span>
                            @endif
                        </div>
                        
                        @if($clientData)
                        <div class="card bg-light border">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 text-start">
                                        <p class="mb-2"><strong>Name:</strong> {{ $clientData->name ?? 'N/A' }}</p>
                                        <p class="mb-2"><strong>Phone:</strong> {{ $clientData->phone ?? 'N/A' }}</p>
                                        <p class="mb-2"><strong>Email:</strong> {{ $clientData->email ?? 'N/A' }}</p>
                                        @if(!empty($clientData->whatsapp_number))
                                        <p class="mb-2"><strong>WhatsApp:</strong> {{ $clientData->whatsapp_number }}</p>
                                        @endif
                                    </div>
                                    <div class="col-md-6 text-start">
                                        <p class="mb-2"><strong>Address:</strong> {{ $clientData->address ?? 'N/A' }}</p>
                                        <p class="mb-2"><strong>City:</strong> {{ $clientData->city ?? 'N/A' }}</p>
                                        <p class="mb-2"><strong>Pincode:</strong> {{ $clientData->zip ?? 'N/A' }}</p>
                                        @if(!empty($clientData->company_name))
                                        <p class="mb-2"><strong>Company:</strong> {{ $clientData->company_name }}</p>
                                        @endif
                                        @if(!empty($clientData->gst_number))
                                        <p class="mb-0"><strong>GST Number:</strong> {{ $clientData->gst_number }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle"></i> No client data available for this quotation.
                        </div>
                        @endif
                    </div>
                    <!-- Project Details -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3 text-start">Project Details</h5>
                        <div class="row">
                            <div class="col-md-6 text-start">
                                <p><strong>Service Type:</strong> {{ $quotation->service_type }}</p>
                                <p><strong>Installation Area:</strong> {{ $quotation->installation_area }}</p>
                                <p><strong>Total Area:</strong> {{ $quotation->total_area }} sq.ft</p>
                            </div>
                            <div class="col-md-6 text-start">
                                <p><strong>Estimated Delivery:</strong> {{ $quotation->estimated_delivery_date ? $quotation->estimated_delivery_date->format('d/m/Y') : '-' }}</p>
                                <p><strong>Created Date:</strong> {{ $quotation->created_at ? $quotation->created_at->format('d/m/Y') : '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Products -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3 text-start">Products</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Adhesive</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($quotation->items as $item)
                                    <tr>
                                        <td>{{ $item->product->name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>₹{{ number_format($item->unit_price, 2) }}</td>
                                        <td>{{ $item->adhesive_quantity }} kg</td>
                                        <td>₹{{ number_format($item->total_price, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Adhesives (Detailed, per product, like summary PDF) -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3 text-start">Adhesive Details</h5>
                        @foreach($quotation->items as $item)
                            @if($item->adhesives && count($item->adhesives))
                                <div class="card mb-2" style="width:100%">
                                    <div class="card-header bg-light">
                                        <strong>Product:</strong> {{ $item->product->name ?? 'N/A' }}
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="table-responsive">
                                            <table class="table table-bordered mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Adhesive Name</th>
                                                        <th>Adhesive ID</th>
                                                        <th>Required Quantity</th>
                                                        <th>Unit Price</th>
                                                        <th>Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($item->adhesives as $adh)
                                                        <tr>
                                                            <td>{{ $adh->adhesive->name ?? 'N/A' }}</td>
                                                            <td>{{ $adh->adhesive->id ?? 'N/A' }}</td>
                                                            <td>{{ $adh->units ?? 'N/A' }}</td>
                                                            <td>{{ $adh->unit_price ?? 'N/A' }}</td>
                                                            <td>{{ $adh->amount ?? 'N/A' }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                 

                    <!-- Payment History -->
                    @if($quotation->payments->count() > 0)
                    <div class="mb-4">
                        <h5 class="text-primary mb-3 text-start">Payment History</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Payment Type</th>
                                        <th>Method</th>
                                        <th>Amount</th>
                                        <th>Total Amount</th>
                                        <th>Remaining After</th>
                                        <th>Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($quotation->payments->sortBy('created_at') as $payment)
                                    <tr>
                                        <td>{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $payment->payment_type === 'full' ? 'success' : ($payment->payment_type === 'partial' ? 'warning' : 'info') }}">
                                                {{ ucfirst($payment->payment_type) }}
                                            </span>
                                        </td>
                                        <td>{{ $payment->payment_description }}</td>
                                        <td class="fw-bold">₹{{ number_format($payment->amount, 2) }}</td>
                                        <td class="text-muted">₹{{ number_format($payment->total_amount, 2) }}</td>
                                        <td class="text-muted">₹{{ number_format($payment->remaining_amount, 2) }}</td>
                                        <td>
                                            @if($payment->remark)
                                                <small class="text-muted">{{ $payment->remark }}</small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Total Paid:</td>
                                        <td class="fw-bold text-success">₹{{ number_format($totalPaid, 2) }}</td>
                                        <td colspan="3"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- Cost Summary -->
                    <!-- <div class="mb-4">
                        <h5 class="text-primary mb-3">Cost Summary</h5>
                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Product Cost:</strong></td>
                                        <td class="text-end">₹{{ number_format($quotation->product_cost, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Labour Charge:</strong></td>
                                        <td class="text-end">₹{{ number_format($quotation->labour_charge, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Loading Charge:</strong></td>
                                        <td class="text-end">₹{{ number_format($quotation->loading_charge, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Transportation:</strong></td>
                                        <td class="text-end">₹{{ number_format($quotation->transportation_charge, 2) }}</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td><strong>Total Cost:</strong></td>
                                        <td class="text-end"><strong>₹{{ number_format($quotation->total_cost, 2) }}</strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div> -->

                    <!-- Payment Details -->
                                         <!-- Payment Summary -->
                     @php
                         $totalPaid = $quotation->payments->sum('amount');
                         $remainingAmount = $quotation->total_amount - $totalPaid;
                         $paymentStatus = $remainingAmount <= 0 ? 'Paid' : ($totalPaid > 0 ? 'Partial' : 'Unpaid');
                     @endphp
                     <div class="mb-4">
                         <h5 class="text-primary mb-3 text-start">Payment Summary</h5>
                         <div class="row">
                             <div class="col-md-6">
                                 <div class="card bg-light h-100">
                                     <div class="card-body d-flex flex-column">
                                         <div class="flex-grow-1">
                                             <p class="mb-2"><strong>Total Amount:</strong> ₹{{ number_format($quotation->total_amount, 2) }}</p>
                                             <p class="mb-2"><strong>Total Paid:</strong> ₹{{ number_format($totalPaid, 2) }}</p>
                                             <p class="mb-0"><strong>Remaining:</strong> 
                                                 @if($remainingAmount > 0)
                                                     <span class="text-danger fw-bold">₹{{ number_format($remainingAmount, 2) }}</span>
                                                 @else
                                                     <span class="text-success fw-bold">₹0.00</span>
                                                 @endif
                                             </p>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="card h-100 {{ $quotation->status === 'confirmed' && $remainingAmount > 0 ? 'bg-primary text-white' : ($paymentStatus === 'Paid' ? 'bg-success text-white' : 'bg-light') }}">
                                     <div class="card-body d-flex flex-column text-center">
                                         @if($quotation->status === 'confirmed' && $remainingAmount > 0)
                                             <h6 class="card-title mb-3">Make Payment</h6>
                                             <div class="flex-grow-1">
                                                 <p class="mb-3">Remaining amount to be paid</p>
                                             </div>
                                             <div class="mt-auto">
                                                <a href="{{ route('quotations.advanced_payment') }}?quotation_id={{ $quotation->id }}" class="btn btn-light btn-lg">
                                                    <i class="fa fa-credit-card me-2"></i>Pay ₹{{ number_format($remainingAmount, 2) }}
                                                </a>
                                            </div>
                                         @elseif($paymentStatus === 'Paid')
                                             <h6 class="card-title mb-3">Payment Complete</h6>
                                             <div class="flex-grow-1">
                                                 <p class="mb-0">All payments have been received</p>
                                             </div>
                                             <div class="mt-auto pt-3">
                                                 <i class="fa fa-check-circle fa-2x mb-2"></i>
                                             </div>
                                         @else
                                             <h6 class="card-title mb-3">Payment Status</h6>
                                             <div class="flex-grow-1">
                                                 <p class="mb-0">No payments made yet</p>
                                             </div>
                                             <div class="mt-auto pt-3">
                                                 <i class="fa fa-info-circle fa-2x mb-2 text-muted"></i>
                                             </div>
                                         @endif
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                </div>
             

                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('quotations.index') }}" class="btn btn-secondary">Back</a>
                        <div>
                            @if($quotation->status === 'draft')
                            <button type="button" class="btn btn-primary" onclick="window.print()">Print</button>
                            <a href="{{ route('quotations.payment_terms') }}" class="btn btn-success">Update Payment Terms</a>
                            @endif
                       
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('styles')
<style>
    @media print {
        .card-footer, .btn {
            display: none !important;
        }
    }
    .badge {
        font-size: 0.75rem;
    }
    .table th {
        font-weight: 600;
        background-color: #f8f9fa;
    }
    .card {
        border: 1px solid #dee2e6;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
</style>
@endpush
@endsection