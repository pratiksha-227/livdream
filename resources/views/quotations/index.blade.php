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
@endphp

@extends($layout)

@section('content')
<div class="container-fluid px-3 px-md-4 py-3 py-md-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3 mb-md-4 gap-2 gap-sm-0">
                <h2 class="mb-0 fs-4 fs-md-3">Quotation List</h2>
                <a href="{{ route('quotations.create_quotation') }}" class="btn btn-primary btn-sm btn-md-auto">
                    <i class="fa fa-plus"></i> Create Quotation
                </a>
            </div>

            @if($quotations->count() > 0)
                <div class="card shadow-sm mb-3 mb-md-4">
                    <div class="card-body p-2 p-md-3">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Quotation </th>
                                        <!-- <th>Client</th> -->
                                        <th>Created By</th>
                                        <th>Service Type</th>
                                        <th>Status</th>
                                        <th>Total Amount</th>
                                        <th>Payment Status</th>
                                        <th>Remaining Amount</th>
                                        <th>Created Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($quotations as $quotation)
                                    @php
                                        $latestPayment = $quotation->payments()->latest()->first();
                                        $totalPaid = $quotation->payments->sum('amount');
                                        $remainingAmount = $quotation->total_amount - $totalPaid;
                                        $paymentStatus = $remainingAmount <= 0 ? 'Paid' : ($totalPaid > 0 ? 'Partial' : 'Unpaid');
                                        
                                        // Determine which client data to use (staff_client_entries vs clients table)
                                        $clientData = $quotation->staffClientEntry ?? $quotation->client;
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $quotation->id }}</strong>
                                        </td>
                                        <!-- <td>
                                            @if($clientData)
                                                {{ $clientData->name }}
                                            @else
                                                <span class="text-muted">No client assigned</span>
                                            @endif
                                        </td> -->
                                        <td>
                                            @php
                                                $createdBy = null;
                                                $userType = '';
                                                $userName = '';
                                                
                                                // Check creator first
                                                if($quotation->creator) {
                                                    $createdBy = $quotation->creator;
                                                } elseif($quotation->user) {
                                                    $createdBy = $quotation->user;
                                                } elseif($quotation->client) {
                                                    $createdBy = $quotation->client;
                                                }
                                                
                                                if($createdBy) {
                                                    // Handle different user types
                                                    if(isset($createdBy->usertype)) {
                                                        // Admin/Employee/Customer from web guard
                                                        switch($createdBy->usertype) {
                                                            case 1:
                                                                $userType = 'Admin';
                                                                $userName = $createdBy->name ?? $createdBy->username ?? 'Admin';
                                                                break;
                                                            case 2:
                                                                $userType = 'Employee';
                                                                $userName = $createdBy->name ?? $createdBy->username ?? 'Employee';
                                                                break;
                                                            case 3:
                                                                $userType = 'Customer';
                                                                $userName = $createdBy->name ?? $createdBy->username ?? 'Customer';
                                                                break;
                                                            default:
                                                                $userType = 'User';
                                                                $userName = $createdBy->name ?? $createdBy->username ?? 'User';
                                                        }
                                                    } elseif(isset($createdBy->name)) {
                                                        // Client from client guard
                                                        $userType = 'Client';
                                                        $userName = $createdBy->name;
                                                    } else {
                                                        $userType = 'Unknown';
                                                        $userName = 'Unknown User';
                                                    }
                                                } else {
                                                    $userType = 'System';
                                                    $userName = 'System Generated';
                                                }
                                            @endphp
                                            <div>
                                                <strong>{{ $userName }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $userType }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $quotation->service_type ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $quotation->status === 'accepted' ? 'success' : ($quotation->status === 'rejected' ? 'danger' : ($quotation->status === 'confirmed' ? 'warning' : 'primary')) }}">
                                                {{ ucfirst($quotation->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>₹{{ number_format($quotation->total_amount ?? 0, 2) }}</strong>
                                        </td>
                                        <td>
                                            @if($paymentStatus === 'Paid')
                                                <span class="badge bg-success">{{ $paymentStatus }}</span>
                                            @elseif($paymentStatus === 'Partial')
                                                <span class="badge bg-warning">{{ $paymentStatus }}</span>
                                                <small class="d-block text-muted">₹{{ number_format($totalPaid, 2) }} paid</small>
                                            @else
                                                <span class="badge bg-danger">{{ $paymentStatus }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($remainingAmount > 0)
                                                <span class="text-danger fw-bold">₹{{ number_format($remainingAmount, 2) }}</span>
                                            @else
                                                <span class="text-success fw-bold">₹0.00</span>
                                            @endif
                                        </td>
                                        <td>{{ $quotation->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('quotations.show', $quotation->id) }}" class="btn btn-sm btn-outline-info">
                                                    <i class="fa fa-eye"></i> View
                                                </a>
                                                <!-- @if($quotation->status === 'draft')
                                                <a href="{{ route('quotations.product_cart') }}" class="btn btn-sm btn-outline-secondary">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                @endif -->
                                                @if($quotation->status === 'confirmed' && $remainingAmount > 0)
                                                    <a href="{{ route('quotations.advanced_payment') }}?quotation_id={{ $quotation->id }}" 
                                                   class="btn btn-sm btn-outline-success">
                                                    <i class="fa fa-credit-card"></i> Pay
                                                </a>
                                                @endif
                                                

                                                <!-- @if($quotation->status === 'confirmed')
                                                <a href="{{ route('quotations.quatations_summary', $quotation->id) }}" class="btn btn-sm btn-outline-success">
                                                    <i class="fa fa-file-pdf"></i> Summary
                                                </a>
                                                @endif -->
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row g-2 g-md-3 mt-3 mt-md-4">
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <div class="card bg-primary text-white h-100 shadow-sm">
                            <div class="card-body p-2 p-md-3 text-center">
                                <h6 class="card-title mb-1 mb-md-2 fs-6 fs-md-5">Total</h6>
                                <h4 class="mb-0 fs-5 fs-md-4">{{ $quotations->count() }}</h4>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <div class="card bg-warning text-white h-100 shadow-sm">
                            <div class="card-body p-2 p-md-3 text-center">
                                <h6 class="card-title mb-1 mb-md-2 fs-6 fs-md-5">Draft</h6>
                                <h4 class="mb-0 fs-5 fs-md-4">{{ $quotations->where('status', 'draft')->count() }}</h4>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <div class="card bg-info text-white h-100 shadow-sm">
                            <div class="card-body p-2 p-md-3 text-center">
                                <h6 class="card-title mb-1 mb-md-2 fs-6 fs-md-5">Confirmed</h6>
                                <h4 class="mb-0 fs-5 fs-md-4">{{ $quotations->where('status', 'confirmed')->count() }}</h4>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <div class="card bg-success text-white h-100 shadow-sm">
                            <div class="card-body p-2 p-md-3 text-center">
                                <h6 class="card-title mb-1 mb-md-2 fs-6 fs-md-5">Paid</h6>
                                <h4 class="mb-0 fs-5 fs-md-4">{{ $quotations->filter(function($q) { return $q->payments->sum('amount') >= $q->total_amount; })->count() }}</h4>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <div class="card bg-danger text-white h-100 shadow-sm">
                            <div class="card-body p-2 p-md-3 text-center">
                                <h6 class="card-title mb-1 mb-md-2 fs-6 fs-md-5">Unpaid</h6>
                                <h4 class="mb-0 fs-5 fs-md-4">{{ $quotations->filter(function($q) { return $q->payments->sum('amount') == 0; })->count() }}</h4>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <div class="card bg-secondary text-white h-100 shadow-sm">
                            <div class="card-body p-2 p-md-3 text-center">
                                <h6 class="card-title mb-1 mb-md-2 fs-6 fs-md-5">Partial</h6>
                                <h4 class="mb-0 fs-5 fs-md-4">{{ $quotations->filter(function($q) { $paid = $q->payments->sum('amount'); return $paid > 0 && $paid < $q->total_amount; })->count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

            @else
                <div class="text-center py-4 py-md-5">
                    <i class="fa fa-file-text-o fa-2x fa-md-3x text-muted mb-3 mb-md-4"></i>
                    <h4 class="text-muted mb-2 mb-md-3">No quotations found</h4>
                    <p class="text-muted mb-3 mb-md-4">You haven't created any quotations yet.</p>
                    <a href="{{ route('quotations.create_quotation') }}" class="btn btn-primary btn-sm btn-md-auto">
                        <i class="fa fa-plus"></i> Create Your First Quotation
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Table styling */
    .table th {
        border-top: none;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .table td {
        font-size: 0.875rem;
        vertical-align: middle;
    }
    
    /* Button group spacing */
    .btn-group .btn {
        margin-right: 2px;
    }
    
    /* Card styling with responsive improvements */
    .card {
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transition: box-shadow 0.15s ease-in-out;
    }
    
    .card:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    /* Badge styling */
    .badge {
        font-size: 0.75rem;
    }
    
    /* Responsive text sizing */
    .btn-sm {
        font-size: 0.8rem;
    }
    
    /* Mobile optimizations */
    @media (max-width: 575.98px) {
        .table-responsive {
            border-radius: 0.375rem;
        }
        
        .card-body {
            padding: 0.75rem;
        }
        
        .fs-5 {
            font-size: 1rem !important;
        }
        
        .fs-6 {
            font-size: 0.875rem !important;
        }
    }
    
    /* Tablet optimizations */
    @media (min-width: 576px) and (max-width: 991.98px) {
        .card-body {
            padding: 1rem;
        }
    }
    
    /* Desktop optimizations */
    @media (min-width: 992px) {
        .container-fluid {
            max-width: 1400px;
        }
    }
</style>
@endpush
@endsection 