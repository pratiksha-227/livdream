@extends($layout)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12 d-flex justify-content-between align-items-center mb-3">
            <h1>My cart</h1>
            @if($quotations->count() > 0)
                @php 
                    $firstQuotation = $quotations->first();
                    $firstItem = $firstQuotation && $firstQuotation->items->first() ? $firstQuotation->items->first() : null;
                    $serviceType = $firstItem && $firstItem->product && $firstItem->product->category ? $firstItem->product->category->name : null;
                    $firstProduct = $firstItem && $firstItem->product ? $firstItem->product : null;
                    $zoneId = null;
                    if ($firstProduct && $firstProduct->zonePrices && $firstProduct->zonePrices->first()) {
                        $zoneId = $firstProduct->zonePrices->first()->zone_id ?? null;
                    }
                @endphp
                <a href="{{ route('quotations.product_list', ['category' => $serviceType, 'zone' => $zoneId]) }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Add New Product
                </a>
            @else
                <a href="{{ route('quotations.product_list') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Add New Product
                </a>
            @endif
        </div>
        
        @if($quotations->count() > 0 || $guestCart->count() > 0)
            @if($guestCart->count() > 0 && !auth()->guard('client')->check() && !auth()->guard('web')->check())
                <div class="alert alert-info mb-3">
                    <i class="fa fa-info-circle me-2"></i>
                    You have {{ $guestCart->count() }} item(s) in your cart. <a href="{{ route('login.customer') }}" class="alert-link">Please login</a> to proceed with checkout.
                </div>
                
                <!-- Guest Cart Items -->
                @if(!auth()->guard('client')->check() && !auth()->guard('web')->check())
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Guest Cart Items</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-4">
                                @foreach($guestCart as $guestItem)
                                    @php $product = $guestItem['product']; @endphp
                                    <div class="col-12 col-md-4">
                                        <div class="card position-relative shadow-sm h-100">
                                            @if($product && $product->images && $product->images->first() && $product->images->first()->image_path)
                                                <img class="card-img-top" src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="Product Image" style="height:180px;object-fit:cover;">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center bg-light" style="height:180px;">
                                                    <i class="fa-solid fa-image text-muted fs-1"></i>
                                                </div>
                                            @endif
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h6 class="card-title mb-0">{{ $product->name ?? 'N/A' }}</h6>
                                                </div>
                                                <div class="product-info-group">
                                                    <span>Category</span>
                                                    <p>{{ $product && $product->category ? $product->category->name : '-' }}</p>
                                                </div>
                                                <div class="product-info-group">
                                                    <span>Quantity</span>
                                                    <p>{{ $guestItem['quantity'] }}</p>
                                                </div>
                                                <div class="product-info-group">
                                                    <span>Unit Price</span>
                                                    <p><i class="fa-solid fa-indian-rupee-sign fa-2xs" style="color: #d0c8c8;"></i>{{ number_format($product->selling_price ?? 0, 0) }}</p>
                                                </div>
                                                <div class="product-info-group">
                                                    <span>Total</span>
                                                    <p><i class="fa-solid fa-indian-rupee-sign fa-2xs" style="color: #d0c8c8;"></i>{{ number_format(($product->selling_price ?? 0) * $guestItem['quantity'], 0) }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="text-center mt-3">
                                <a href="{{ route('login.customer') }}" class="btn btn-primary">
                                    <i class="fa fa-sign-in"></i> Login to Checkout
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            @endif
            
            @php
                $firstQuotation = $quotations->first();
                $firstItem = $firstQuotation && $firstQuotation->items->first() ? $firstQuotation->items->first() : null;
                $serviceType = $firstItem && $firstItem->product && $firstItem->product->category ? $firstItem->product->category->name : null;
                $firstProduct = $firstItem && $firstItem->product ? $firstItem->product : null;
                $zoneName = null;
                if ($firstProduct && $firstProduct->zonePrices && $firstProduct->zonePrices->first()) {
                    $zoneName = $firstProduct->zonePrices->first()->zone->zones ?? null;
                }
            @endphp
            <div class="alert alert-info mb-3">
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-info-circle me-2"></i>
                    <div>
                        <strong>Current Quotation Settings:</strong>
                        @if($serviceType)
                            <span class="badge bg-primary me-2">
                                Service Type: {{ $serviceType }}
                            </span>
                        @endif
                        @if($zoneName)
                            <span class="badge bg-secondary me-2">
                                Zone: {{ $zoneName }}
                            </span>
                        @endif
                      
                    </div>
                </div>
            </div>
        @endif
      
        <form id="confirmSelectedForm" action="{{ route('quotations.bulk_confirm') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Detailed Cart Items
                    </h5>
                </div>
                <div class="row g-4 p-3">
                    @forelse($quotations as $quotation)
                        @foreach($quotation->items as $item)
                            @php $product = $item->product ?? null; @endphp
                            <div class="col-12 col-md-4">
                                <div class="card position-relative shadow-sm h-100">
                                    <!-- Checkbox for bulk actions -->
                                    <input type="checkbox" name="selected_carts[]" value="{{ $quotation->id }}" class="form-check-input position-absolute" style="top: 10px; left: 10px;">
                                    <!-- 3-dot menu for single actions (no nested forms) -->
                            <div class="dropdown position-absolute" style="top: 10px; right: 15px;">
                                <button class="btn btn-light border-0 p-1" type="button" data-bs-toggle="dropdown" style="width: 20px; height: 30px;">
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end p-1" style="min-width: 120px;">
                                    <li>
                                        @if($product)
                                        <a href="{{ route('product.show', $product->id) }}" class="dropdown-item p-1 text-center text-primary">
                                            <i class="fa-solid fa-eye me-1"></i>View
                                        </a>
                                        @else
                                        <span class="dropdown-item p-1 text-center text-muted">No Product</span>
                                        @endif
                                    </li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <button type="button" class="dropdown-item p-1 text-center text-success" onclick="singleConfirm({{ $quotation->id }})">
                                            <i class="fa-solid fa-check me-1"></i>Confirm
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button" class="dropdown-item p-1 text-center text-danger" onclick="singleDelete({{ $quotation->id }})">
                                            <i class="fa-solid fa-trash me-1"></i>Delete
                                        </button>
                                    </li>
                                </ul>
                            </div>
                                    @if($product && $product->images && $product->images->first() && $product->images->first()->image_path)
                                        <img class="card-img-top" src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="Product Image" style="height:180px;object-fit:cover;">
                            @else
                                        <div class="d-flex align-items-center justify-content-center bg-light" style="height:180px;">
                                            <i class="fa-solid fa-image text-muted fs-1"></i>
                                        </div>
                            @endif
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0">{{ $product->name ?? 'N/A' }}</h6>
                                            <!-- <span class="badge bg-info" style="font-size: 10px;">Q#{{ $quotation->id }}</span> -->
                                        </div>
                                <div class="product-info-group">
                                    <span>Category</span>
                                            <p>{{ $product && $product->category ? $product->category->name : '-' }}</p>
                                </div>
                                <div class="product-info-group">
                                            <span>Installation area</span>
                                            <p>{{ $product->installation_area ?? '-' }}</p>
                                </div>
                                <!-- <div class="product-info-group">
                                    <span>Unit Price</span>
                                    <p><i class="fa-solid fa-indian-rupee-sign fa-2xs" style="color: #d0c8c8;"></i>{{ number_format($item->unit_price, 0) }}</p>
                                </div> -->
                                <!-- <div class="product-info-group">
                                    <span>Item Amount</span>
                                    @php
                                        $itemTotal = $item->amount ?? 0;
                                        $adhesiveTotal = 0;
                                        if ($item->adhesives) {
                                            foreach ($item->adhesives as $adhesive) {
                                                $adhesiveTotal += $adhesive->amount ?? 0;
                                            }
                                        }
                                        $totalItemAmount = $itemTotal + $adhesiveTotal;
                                    @endphp
                                    <p><i class="fa-solid fa-indian-rupee-sign fa-2xs" style="color: #d0c8c8;"></i>{{ number_format($totalItemAmount, 0) }}</p>
                                </div> -->
                                <div class="product-info-group">
                                    <span>Quotation Total</span>
                                    <p><i class="fa-solid fa-indian-rupee-sign fa-2xs" style="color: #d0c8c8;"></i>{{ number_format($quotation->total_amount ?? 0, 0) }}</p>
                                </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @empty
                        <div class="col-12 text-center text-muted py-5">
                            No products in your cart.
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa fa-user"></i> Confirm Order
                </button>
            </div>
        </form>

<script>
function singleConfirm(quotationId) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = "{{ route('quotations.bulk_confirm') }}";
    form.style.display = 'none';
    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = "{{ csrf_token() }}";
    form.appendChild(csrf);
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'selected_carts[]';
    input.value = quotationId;
    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
}
function singleDelete(quotationId) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = "{{ route('quotations.bulk_delete') }}";
    form.style.display = 'none';
    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = "{{ csrf_token() }}";
    form.appendChild(csrf);
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'selected_carts[]';
    input.value = quotationId;
    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
}
const confirmForm = document.getElementById('confirmSelectedForm');
if (confirmForm) {
    confirmForm.addEventListener('submit', function(e) {
        const checked = confirmForm.querySelectorAll('input[name="selected_carts[]"]:checked');
        if (checked.length === 0) {
            e.preventDefault();
            alert('Please select at least one quotation to confirm.');
        }
    });
}
</script>
@if(session('just_confirmed_ids') && count(session('just_confirmed_ids')) > 1)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.querySelector('form'); // Assumes your main form is the first <form> on the page
        form.action = "{{ route('quotations.save_assign_client_bulk') }}";
        // Remove any previous hidden quotation_ids
        form.querySelectorAll('input[name=\"quotation_ids[]\"]').forEach(e => e.remove());
        // Add hidden inputs for all confirmed quotation IDs
        @foreach(session('just_confirmed_ids') as $qid)
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'quotation_ids[]';
            input.value = "{{ $qid }}";
            form.appendChild(input);
        @endforeach
    });
</script>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@endsection
