
@extends($layout)

@section('content')

<h2 class="mb-3">Product List</h2>



<div class="container-fluid">
    <div class="row">
        <!-- Main Content -->
        <div class="col-12">
            <!-- Back button -->
            
           
            <!-- Selected Filters -->
            @php
                $firstItem = $products->first();
                $serviceType = $firstItem && $firstItem->category ? $firstItem->category->name : null;
                $selectedCategories = request('category') ? explode(',', request('category')) : [];
                $selectedZoneId = request('zone');
                $selectedZone = $zones->firstWhere('id', $selectedZoneId);
            @endphp
            @if($selectedCategories || $selectedZoneId)
                <div class="alert alert-info d-flex align-items-center mb-3" style="background: #e3f6fc;">
                    <strong class="me-2">Current Quotation Settings:</strong>
                    @if($selectedCategories)
                        @foreach($selectedCategories as $categoryName)
                            <span class="badge bg-primary me-2">
                                Category: {{ $categoryName }}
                            </span>
                        @endforeach
                    @endif
                    @if($selectedZone)
                        <span class="badge bg-secondary">
                            Zone: {{ $selectedZone->zones }}
                        </span>
                    @endif
                </div>
            @endif

            @if(session('previous_service_type') || session('previous_zone'))
            <div class="alert alert-secondary mb-3">
                <div>
                    <strong>Previous Search:</strong>
                    @if(session('previous_service_type'))
                        <span class="badge bg-primary me-2">
                            Service Type: {{ $categories->firstWhere('id', session('previous_service_type'))->name ?? 'Unknown' }}
                        </span>
                    @endif
                    @if(session('previous_zone'))
                        <span class="badge bg-success me-2">
                            Zone: {{ $zones->firstWhere('id', session('previous_zone'))->zones ?? 'Unknown' }}
                        </span>
                    @endif
                </div>
            </div>
            @endif

            <!-- Search & Filter -->
            <div class="border-0 shadow-sm mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <!-- Search -->
                    <div class="input-group" style="max-width: 300px;">
                        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" class="form-control border-start-0" id="searchInput" placeholder="Search by name, ID, or service type">
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button class="btn d-flex align-items-center justify-content-center" id="filterBtn">
                            <i class="fa-solid fa-filter"></i> 
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="" style="">
                <div class="row" id="productGrid">
                    @forelse($products as $product)
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex">
                            <div class="card w-100 h-100 d-flex flex-column justify-content-between">
                                <!-- Image container -->
                                <div class="d-flex align-items-start justify-content-center" style="height: 180px; ">
                                    @if($product->images->isNotEmpty() && $product->images->first()->image_path)
                                        <img class="img-fluid" src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="Product Image" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center bg-light w-100 h-100" style="height: 100%;">
                                            <i class="fas fa-image text-muted fa-2x"></i>
                                        </div>
                                    @endif
                                </div>
                                <!-- Content container -->
                                <div class="d-flex flex-column flex-grow-1 justify-content-between p-2">
                                    @php
                                        // Safely convert all potentially problematic fields
                                        $productName = is_array($product->name) ? 'Product Name Error' : (string)$product->name;
                                        $productCode = is_array($product->product_code) ? '--' : ($product->product_code ?? '--');
                                        // Convert to boolean and handle potential array values
                                        $stockAvailable = is_array($product->stock_available) ? false : (bool)$product->stock_available;
                                        $outOfStock = is_array($product->out_of_stock) ? false : (bool)$product->out_of_stock;
                                        $backOrder = is_array($product->back_order) ? false : (bool)$product->back_order;
                                        $selectedZoneId = request('zone');
                                        $zonePriceForSelectedZone = $product->zonePrices->firstWhere('zone_id', $selectedZoneId);
                                        $variationZonePrices = collect();
                                        if ($selectedZoneId) {
                                            $variationZonePrices = $product->variations
                                                ->flatMap(function($variation) use ($selectedZoneId) {
                                                    return $variation->zonePrices->where('zone_id', (int)$selectedZoneId);
                                                })
                                                ->pluck('price')
                                                ->filter(function($p){ return is_numeric($p) && $p > 0; });
                                        }
                                        $variationMinPrice = $variationZonePrices->min();
                                        $price = $variationMinPrice ?? ($zonePriceForSelectedZone->price ?? ($product->selling_price ?? 'N/A'));
                                        $colorVariations = $product->variations()->where('variation_type', 'color')->get();
                                        $colorCount = $colorVariations->count();
                                    @endphp
                                    <div class="text-start">
                                        <h6 class="mb-1">{{ $productName }}</h6>
                                        <p class="mb-1">{{ $productCode }}</p>
                                        @if ($stockAvailable)
                                            <span class="badge bg-success mb-1">{{ __('Stock Available') }}</span>
                                        @elseif ($outOfStock)
                                            <span class="badge bg-danger mb-1">{{ __('Out of Stock') }}</span>
                                        @elseif ($backOrder)
                                            <span class="badge bg-info text-dark mb-1">{{ __('Backorder Available') }}</span>
                                        @else
                                            <span class="badge bg-secondary mb-1">{{ __('Stock Unknown') }}</span>
                                        @endif
                                        <div class="d-flex justify-content-between">
                                            <p>
                                                {{ $product->length ?? 0 }}{{ $product->unit ?? '' }} 
                                                X 
                                                {{ $product->width ?? 0 }}{{ $product->unit ?? '' }}
                                            </p>
                                            <p>
                                                <i class="fa-solid fa-shield-alt fa-xs" style="color: #B197FC;"></i>
                                                {{ $product->warranty_period ?? 0 }} {{ $product->warranty_type ?? 'Years' }}
                                            </p>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label>Price</label>
                                            <p>{{ $price }}</p>
                                        </div>
                                        @if($colorCount > 0)
                                            <div class="d-flex align-items-center justify-content-between mt-2">
                                                <label class="form-label mb-0" style="font-size: 12px; font-weight: 600;">Color:</label>
                                                <img src="{{ asset('img/color-palette (1).png') }}" alt="Color Palette" style="width: 35px; height: 35px;">
                                            </div>
                                        @endif
                                    </div>
                                    <a 
                                        href="{{ $outOfStock ? '#' : route('quotations.product_details', ['id' => $product->id, 'zone' => request('zone')]) }}" 
                                        class="btn btn-primary w-100 mt-2{{ $outOfStock ? ' disabled' : '' }}" 
                                        @if($outOfStock) tabindex="-1" aria-disabled="true" @endif
                                    >
                                        <i class="fa fa-shopping-cart me-1"></i> View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i class="fa-solid fa-box-open fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No products found matching your criteria</h5>
                            <p class="text-muted">Try adjusting your filters or search terms</p>
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="col-12">
                <div class="row mb-3">
                    <div class="col d-flex justify-content-end">
                        <button class="btn btn-secondary" style=" max-width: 150px;" onclick="window.history.back();">
                            <i class="fa fa-arrow-left me-1"></i> Back
                        </button>
                    </div>
                </div>
    <!-- ...rest of your content... -->
        </div>
    </div>
</div>

<div id="filterSidebar" class="position-fixed bg-white shadow-lg p-4" style="right: -300px; top: 0; height: 100vh; width: 300px; transition: 0.3s;">
    <h5>Filter Options</h5>
    <hr>
    <form action="{{ route('quotations.product_list') }}" method="GET" id="filterForm">
        <div>
            <h6>Service Type</h6>
            @foreach($categories as $category)
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="service_type" value="{{ $category->id }}" id="category{{ $category->id }}"
                           {{ request('service_type') == $category->id ? 'checked' : '' }}>
                    <label class="form-check-label" for="category{{ $category->id }}">
                        {{ $category->name }}
                    </label>
                </div>
            @endforeach
        </div>
        
        <button type="submit" class="btn btn-primary mt-3 w-100">Apply</button>
        <button type="button" class="btn btn-light mt-2 w-100" id="closeFilter">Close</button>
    </form>
</div>



<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterBtn = document.getElementById('filterBtn');
    const closeFilter = document.getElementById('closeFilter');
    const searchInput = document.getElementById('searchInput');
    
    // Filter sidebar toggle
    if (filterBtn) {
        filterBtn.addEventListener('click', function () {
            document.getElementById('filterSidebar').style.right = '0';
        });
    }

    if (closeFilter) {
        closeFilter.addEventListener('click', function () {
            document.getElementById('filterSidebar').style.right = '-300px';
        });
    }

    // Search functionality
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const products = document.querySelectorAll('.product-card');
        
        products.forEach(product => {
            const title = product.querySelector('h6').textContent.toLowerCase();
            const id = product.querySelector('p').textContent.toLowerCase();
            const categoryName = product.dataset.categoryName.toLowerCase();
            
            if (title.includes(searchTerm) || 
                id.includes(searchTerm) || 
                categoryName.includes(searchTerm)) {
                product.style.display = '';
            } else {
                product.style.display = 'none';
            }
        });
    });
});
</script>

@endsection