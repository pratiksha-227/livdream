@extends($layout)

@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        --warning-gradient: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        --danger-gradient: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);
        --info-gradient: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);
        --light-gradient: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        --shadow-light: 0 4px 15px rgba(0,0,0,0.1);
        --shadow-medium: 0 8px 25px rgba(0,0,0,0.15);
        --shadow-heavy: 0 15px 40px rgba(0,0,0,0.2);
        --border-radius: 15px;
        --transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    .page-header {
        background: var(--primary-gradient);
        color: white;
        padding: 4rem 0 3rem;
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
    }

    .page-header .container {
        position: relative;
        z-index: 2;
    }

    .stats-section {
        background: white;
        border-radius: var(--border-radius);
        padding: 2rem;
        margin-top: -2rem;
        box-shadow: var(--shadow-medium);
        position: relative;
        z-index: 3;
    }

    .stat-card {
        text-align: center;
        padding: 1.5rem 1rem;
        border-radius: var(--border-radius);
        background: var(--light-gradient);
        transition: var(--transition);
        border: 2px solid transparent;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-medium);
        border-color: #667eea;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: #6c757d;
        font-weight: 500;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-section {
        background: white;
        border-radius: var(--border-radius);
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-light);
        border: 1px solid #e9ecef;
    }

    .search-box {
        border-radius: 25px;
        border: 2px solid #e9ecef;
        transition: var(--transition);
        padding: 0.75rem 1.25rem;
        font-size: 1rem;
    }

    .search-box:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        outline: none;
    }

    .filter-btn {
        font-weight: 500;
        transition: var(--transition);
    }

    .filter-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-medium);
        color: white;
    }

    .filter-btn-secondary:hover {
        background: #6c757d;
        color: white;
        transform: translateY(-2px);
    }

    .product-card {
        transition: var(--transition);
        border: none;
        box-shadow: var(--shadow-light);
        border-radius: var(--border-radius);
        overflow: hidden;
        background: white;
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
        transform: scaleX(0);
        transition: var(--transition);
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-heavy);
    }

    .product-card:hover::before {
        transform: scaleX(1);
    }

    .product-image {
        height: 220px;
        object-fit: cover;
        width: 100%;
        transition: var(--transition);
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .product-placeholder {
        height: 220px;
        background: var(--light-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-size: 3rem;
        position: relative;
        overflow: hidden;
    }

    .product-placeholder::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.3) 50%, transparent 70%);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }

    .category-badge {
        background: var(--primary-gradient);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: var(--shadow-light);
    }

    .price-tag {
        background: var(--success-gradient);
        color: white;
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-weight: 700;
        font-size: 1rem;
        box-shadow: var(--shadow-light);
    }

    .stock-badge {
        font-size: 0.75rem;
        padding: 0.4rem 0.8rem;
        border-radius: 15px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stock-available {
        background: var(--success-gradient);
        color: white;
    }

    .stock-out {
        background: var(--danger-gradient);
        color: white;
    }

    .stock-backorder {
        background: var(--warning-gradient);
        color: white;
    }

    .stock-unknown {
        background: #6c757d;
        color: white;
    }

    .add-to-cart-btn {
        background: var(--primary-gradient);
        border: none;
        border-radius: 25px;
        padding: 0.75rem 1.5rem;
        color: white;
        font-weight: 600;
        transition: var(--transition);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
    }

    .add-to-cart-btn:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-medium);
        color: white;
    }

    .add-to-cart-btn:disabled {
        background: #6c757d;
        transform: none;
        box-shadow: none;
    }

    .product-specs {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1rem;
        margin: 1rem 0;
    }

    .spec-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid #e9ecef;
    }

    .spec-item:last-child {
        border-bottom: none;
    }

    .spec-label {
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: 500;
    }

    .spec-value {
        font-weight: 600;
        color: #495057;
    }

    .no-results {
        text-align: center;
        padding: 5rem 2rem;
        color: #6c757d;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-light);
    }

    .no-results i {
        font-size: 5rem;
        margin-bottom: 1.5rem;
        opacity: 0.3;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .active-filters {
        background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
        border: 1px solid #bbdefb;
        border-radius: var(--border-radius);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .filter-tag {
        background: var(--primary-gradient);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        margin: 0.25rem;
        display: inline-block;
    }

    .filter-tag i {
        margin-right: 0.5rem;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .section-subtitle {
        font-size: 1.2rem;
        color: #6c757d;
        margin-bottom: 2rem;
        font-weight: 400;
    }

    .floating-action {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        z-index: 1000;
        background: var(--primary-gradient);
        color: white;
        border: none;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        box-shadow: var(--shadow-heavy);
        transition: var(--transition);
        cursor: pointer;
    }

    .floating-action:hover {
        transform: scale(1.1);
        box-shadow: 0 20px 50px rgba(102, 126, 234, 0.4);
    }

    .products-grid {
        margin-top: 2rem;
    }

    .product-card .card-body {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .product-card .card-body .flex-grow-1 {
        flex: 1;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 2rem 0 1.5rem;
        }
        
        .stats-section {
            margin-top: -1rem;
            padding: 1rem;
        }
        
        .stat-number {
            font-size: 2rem;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .floating-action {
            bottom: 1rem;
            right: 1rem;
            width: 50px;
            height: 50px;
        }
        
        /* Force 2 cards per row on tablets and mobile */
        .col-12.col-md-6.col-lg-4.col-xl-3 {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }
</style>

<!-- Page Title Section -->
<div class="container mt-4 mb-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="display-6 fw-bold mb-2">
                        <i class="fas fa-shopping-bag me-3 text-primary"></i>Ecommerce Products
                    </h1>
                    <p class="text-muted mb-0">Browse our comprehensive range of premium ecommerce products</p>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge bg-primary px-3 py-2 rounded-pill">
                        <i class="fas fa-box me-2"></i>{{ $products->total() ?? $products->count() }} Products
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Filter Section -->
    <div class="filter-section">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" class="form-control search-box border-start-0" id="searchInput" 
                           placeholder="Search products by name, code, or category...">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="d-flex gap-2 justify-content-lg-end mt-3 mt-lg-0">
                    <button class="btn btn-outline-primary filter-btn" id="filterBtn">
                        <i class="fas fa-filter me-2"></i>
                    </button>
                    <!-- <button class="btn btn-outline-secondary filter-btn" id="clearFilters">
                        <i class="fas fa-refresh me-2"></i>Reset
                    </button> -->
                </div>
            </div>
        </div>
    </div>

    <!-- Active Filters Display -->
    @if(request('category') || request('zone') || request('stock_available') || request('back_order'))
        <div class="active-filters">
            <div class="d-flex align-items-center flex-wrap">
                <i class="fas fa-filter me-2 text-primary"></i>
                <strong class="me-3">Active Filters:</strong>
                @if(request('category'))
                    <span class="filter-tag">
                        <i class="fas fa-tag"></i>{{ request('category') }}
                    </span>
                @endif
                @if(request('zone'))
                    <span class="filter-tag">
                        <i class="fas fa-map-marker-alt"></i>{{ $zones->firstWhere('id', request('zone'))->zones ?? 'Unknown Zone' }}
                    </span>
                @endif
                @if(request('stock_available'))
                    <span class="filter-tag">
                        <i class="fas fa-check-circle"></i>In Stock
                    </span>
                @endif
                @if(request('back_order'))
                    <span class="filter-tag">
                        <i class="fas fa-clock"></i>Back Order
                    </span>
                @endif
                <a href="{{ route('common.ecommerce') }}" class="btn btn-sm btn-outline-danger ms-auto">
                    <i class="fas fa-times me-1"></i>Clear All Filters
                </a>
            </div>
        </div>
    @endif

    <!-- Debug Info -->
    <div class="alert alert-info mb-3">
        <strong>Debug Info:</strong> 
        Total Products: {{ $products->total() ?? $products->count() }} | 
        Current Page: {{ $products->currentPage() ?? 1 }} |
        Per Page: {{ $products->perPage() ?? 12 }}
    </div>

    <!-- Products Grid -->
    <div class="row products-grid" id="productsGrid">
        @forelse($products as $product)
            <div class="col-12 col-md-6 col-lg-4 col-xl-3 mb-4">
                <div class="card product-card h-100">
                    <!-- Product Image -->
                    <div class="position-relative overflow-hidden">
                        @if($product->images->isNotEmpty() && $product->images->first()->image_path)
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                 alt="{{ $product->name }}" 
                                 class="product-image">
                        @else
                            <div class="product-placeholder">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                        
                        <!-- Category Badge -->
                        @if($product->category)
                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="category-badge">
                                    {{ $product->category->name }}
                                </span>
                            </div>
                        @endif
                        
                        <!-- Stock Badge -->
                        <div class="position-absolute top-0 end-0 m-2">
                            @if($product->stock_available)
                                <span class="stock-badge stock-available">
                                    <i class="fas fa-check-circle me-1"></i>Available
                                </span>
                            @elseif($product->out_of_stock)
                                <span class="stock-badge stock-out">
                                    <i class="fas fa-times-circle me-1"></i>Out of Stock
                                </span>
                            @elseif($product->back_order)
                                <span class="stock-badge stock-backorder">
                                    <i class="fas fa-clock me-1"></i>Back Order
                                </span>
                            @else
                                <span class="stock-badge stock-unknown">
                                    <i class="fas fa-question-circle me-1"></i>Unknown
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="card-body d-flex flex-column p-3">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-2 fw-bold">{{ $product->name }}</h5>
                            <p class="text-muted small mb-3">
                                <i class="fas fa-barcode me-1"></i>{{ $product->product_code ?? 'N/A' }}
                            </p>
                            
                            <!-- Product Specifications -->
                            <div class="product-specs">
                                <div class="spec-item">
                                    <span class="spec-label">
                                        <i class="fas fa-ruler-combined me-1"></i>Dimensions
                                    </span>
                                    <span class="spec-value">{{ $product->length ?? 0 }}{{ $product->unit ?? '' }} × {{ $product->width ?? 0 }}{{ $product->unit ?? '' }}</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-label">
                                        <i class="fas fa-shield-alt me-1"></i>Warranty
                                    </span>
                                    <span class="spec-value">{{ $product->warranty_period ?? 0 }} {{ $product->warranty_type ?? 'Years' }}</span>
                                </div>
                                @if($product->company)
                                <div class="spec-item">
                                    <span class="spec-label">
                                        <i class="fas fa-building me-1"></i>Brand
                                    </span>
                                    <span class="spec-value">{{ $product->company->name ?? 'N/A' }}</span>
                                </div>
                                @endif
                            </div>
                            
                            <!-- Price Section -->
                            @php
                                $selectedZoneId = request('zone') ?? session('selected_zone_id');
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
                            @endphp
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted fw-bold">Starting from:</span>
                                <span class="price-tag">₹{{ $price }}</span>
                            </div>
                        </div>
                        
                        <!-- Action Button -->
                        <div class="mt-auto">
                            @if($product->out_of_stock)
                                <button class="btn btn-secondary w-100" disabled style="cursor: not-allowed;">
                                    <i class="fas fa-ban me-2"></i>Currently Unavailable
                                </button>
                            @else
                                <button class="btn add-to-cart-btn w-100" onclick="addToCart({{ $product->id }}, 1)">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="no-results">
                    <i class="fas fa-shopping-bag"></i>
                    <h4>No Products Found</h4>
                    <p class="mb-4">We couldn't find any products matching your criteria. Try adjusting your filters or search terms.</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('common.ecommerce') }}" class="btn btn-primary">
                            <i class="fas fa-refresh me-2"></i>View All Products
                        </a>
                        <button class="btn btn-outline-primary" id="clearFiltersFromEmpty">
                            <i class="fas fa-filter me-2"></i>Clear Filters
                        </button>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
    
    <!-- Back Button -->
    <div class="row mt-4">
        <div class="col-12">
            <button class="btn btn-outline-secondary" onclick="window.history.back();">
                <i class="fas fa-arrow-left me-2"></i>Back
            </button>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<button class="floating-action" id="scrollToTop" title="Scroll to Top">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- Filter Sidebar -->
<div id="filterSidebar" class="position-fixed bg-white shadow-lg p-4" style="right: -350px; top: 0; height: 100vh; width: 350px; transition: 0.3s; z-index: 1050;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Filter Options</h5>
        <button class="btn btn-sm btn-outline-secondary" id="closeFilter">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <hr>
    
    <form action="{{ route('common.ecommerce') }}" method="GET" id="filterForm">
        <!-- Category Filter -->
        <div class="mb-4">
            <h6 class="fw-bold mb-3">
                <i class="fas fa-tags me-2"></i>Product Categories
            </h6>
            @foreach($categories as $category)
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="category" value="{{ $category->name }}" 
                           id="category{{ $category->id }}" {{ request('category') == $category->name ? 'checked' : '' }}>
                    <label class="form-check-label" for="category{{ $category->id }}">
                        {{ $category->name }}
                    </label>
                </div>
            @endforeach
        </div>
        
        <!-- Zone Filter -->
        <div class="mb-4">
            <h6 class="fw-bold mb-3">
                <i class="fas fa-map-marker-alt me-2"></i>Service Zones
            </h6>
            @foreach($zones as $zone)
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="zone" value="{{ $zone->id }}" 
                           id="zone{{ $zone->id }}" {{ request('zone') == $zone->id ? 'checked' : '' }}>
                    <label class="form-check-label" for="zone{{ $zone->id }}">
                        {{ $zone->zones }}
                    </label>
                </div>
            @endforeach
        </div>
        
        <!-- Stock Filter -->
        <div class="mb-4">
            <h6 class="fw-bold mb-3">
                <i class="fas fa-warehouse me-2"></i>Availability
            </h6>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="stock_available" value="1" 
                       id="stockAvailable" {{ request('stock_available') ? 'checked' : '' }}>
                <label class="form-check-label" for="stockAvailable">
                    <span class="badge bg-success me-2">Available</span>In Stock
                </label>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="back_order" value="1" 
                       id="backOrder" {{ request('back_order') ? 'checked' : '' }}>
                <label class="form-check-label" for="backOrder">
                    <span class="badge bg-warning me-2">Back Order</span>Available on Order
                </label>
            </div>
        </div>
        
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter me-2"></i>Apply Filters
            </button>
            <a href="{{ route('common.ecommerce') }}" class="btn btn-outline-secondary">
                <i class="fas fa-times me-2"></i>Clear All
            </a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterBtn = document.getElementById('filterBtn');
    const closeFilter = document.getElementById('closeFilter');
    const searchInput = document.getElementById('searchInput');
    const clearFilters = document.getElementById('clearFilters');
    const clearFiltersFromEmpty = document.getElementById('clearFiltersFromEmpty');
    const scrollToTop = document.getElementById('scrollToTop');
    
    // Filter sidebar toggle
    if (filterBtn) {
        filterBtn.addEventListener('click', function () {
            document.getElementById('filterSidebar').style.right = '0';
        });
    }

    if (closeFilter) {
        closeFilter.addEventListener('click', function () {
            document.getElementById('filterSidebar').style.right = '-350px';
        });
    }
    
    // Clear filters
    if (clearFilters) {
        clearFilters.addEventListener('click', function () {
            window.location.href = '{{ route("common.ecommerce") }}';
        });
    }

    if (clearFiltersFromEmpty) {
        clearFiltersFromEmpty.addEventListener('click', function () {
            window.location.href = '{{ route("common.ecommerce") }}';
        });
    }

    // Search functionality with debouncing
    let searchTimeout;
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const searchTerm = this.value.toLowerCase().trim();
                const cards = document.querySelectorAll('.product-card');
                let visibleCount = 0;
                
                cards.forEach(card => {
                    const title = card.querySelector('.card-title').textContent.toLowerCase();
                    const code = card.querySelector('.text-muted').textContent.toLowerCase();
                    const category = card.querySelector('.category-badge')?.textContent.toLowerCase() || '';
                    const brand = card.querySelector('.spec-value')?.textContent.toLowerCase() || '';
                    
                    const matches = title.includes(searchTerm) || 
                                  code.includes(searchTerm) || 
                                  category.includes(searchTerm) ||
                                  brand.includes(searchTerm);
                    
                    const cardContainer = card.closest('.col-12');
                    if (matches) {
                        cardContainer.style.display = '';
                        visibleCount++;
                    } else {
                        cardContainer.style.display = 'none';
                    }
                });
                
                // Show/hide no results message
                const noResults = document.querySelector('.no-results');
                if (visibleCount === 0 && searchTerm.length > 0) {
                    if (!noResults) {
                        const grid = document.getElementById('productsGrid');
                        grid.innerHTML = `
                            <div class="col-12">
                                <div class="no-results">
                                    <i class="fas fa-shopping-bag"></i>
                                    <h4>No Results Found</h4>
                                    <p class="mb-4">No products match your search term "${searchTerm}". Try different keywords or clear your search.</p>
                                    <button class="btn btn-outline-primary" onclick="document.getElementById('searchInput').value=''; location.reload();">
                                        <i class="fas fa-times me-2"></i>Clear Search
                                    </button>
                                </div>
                            </div>
                        `;
                    }
                } else if (visibleCount > 0 && noResults) {
                    location.reload();
                }
            }, 300);
        });
    }

    // Scroll to top functionality
    if (scrollToTop) {
        scrollToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Show/hide scroll to top button
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollToTop.style.display = 'block';
            } else {
                scrollToTop.style.display = 'none';
            }
        });
        
        // Initially hide the button
        scrollToTop.style.display = 'none';
    }
    
    // Close sidebar when clicking outside
    document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('filterSidebar');
        const filterBtn = document.getElementById('filterBtn');
        
        if (!sidebar.contains(e.target) && !filterBtn.contains(e.target)) {
            sidebar.style.right = '-350px';
        }
    });

    // Add loading animation to cards
    const cards = document.querySelectorAll('.product-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Add hover effects to stat cards
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Animate numbers in stat cards
    const statNumbers = document.querySelectorAll('.stat-number');
    statNumbers.forEach(stat => {
        const finalNumber = parseInt(stat.textContent);
        let currentNumber = 0;
        const increment = finalNumber / 50;
        
        const timer = setInterval(() => {
            currentNumber += increment;
            if (currentNumber >= finalNumber) {
                stat.textContent = finalNumber;
                clearInterval(timer);
            } else {
                stat.textContent = Math.floor(currentNumber);
            }
        }, 30);
    });
});

// Add to cart functionality (same as dashboard)
function addToCart(productId, quantity = 1) {
    const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
    
    if (!isLoggedIn) {
        const goLogin = confirm('Please login to add products to your cart. Login now?');
        if (goLogin) {
            window.location.href = "{{ route('login.customer') }}";
        }
        return;
    }

    const zoneId = {{ session('selected_zone_id') ?? 'null' }};
    
    if (!zoneId) {
        alert('Please select your zone first from the sidebar.');
        return;
    }

    // Show loading state
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...';
    button.disabled = true;

    fetch('{{ route("ecommerce.add-to-cart") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity,
            zone_id: zoneId
        })
    })
    .then(response => {
        if (response.status === 401) {
            const goLogin = confirm('Your session has expired. Please login again to continue.');
            if (goLogin) {
                window.location.href = "{{ route('login.customer') }}";
            }
            return;
        }
        return response.json();
    })
    .then(data => {
        if (data && data.success) {
            showToast('Product added to cart successfully!', 'success');
            
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }
        } else if (data) {
            showToast('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while adding the product to cart.', 'error');
    })
    .finally(() => {
        button.innerHTML = originalText;
        button.disabled = false;
    });
}

// Toast notification function
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
    toast.style.cssText = 'top: 90px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
            ${message}
        </div>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
</script>

@endsection
