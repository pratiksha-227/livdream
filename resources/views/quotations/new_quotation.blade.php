@php
    $isCustomer = auth()->check() && (int)auth()->user()->usertype === 3;
@endphp

@extends($isCustomer ? 'layouts.customer-nav' : 'layouts.nav')

@section('content')<style>
    /* Main Container and Layout */
    /* .container-fluid {
        min-height: 100vh;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .card {
        border-radius: 1rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        border: none;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.15);
    }
    
    .card-body {
        background: #ffffff;
        position: relative;
    }
     */
    /* Header Styling */
    h2 {
        font-size: 2.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, #007bff, #0056b3);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }
    
    h5 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #495057;
        position: relative;
        padding-bottom: 0.5rem;
    }
    
    h5::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: linear-gradient(135deg, #007bff, #0056b3);
        border-radius: 2px;
    }
    
    /* Form Elements */
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.75rem;
        font-size: 1rem;
    }
    
    .form-select, .form-control {
        border: 2px solid #e9ecef;
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: #ffffff;
    }
    
    .form-select:focus, .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        background-color: #ffffff;
    }
    
    .form-select:hover, .form-control:hover {
        border-color: #007bff;
    }
    
    /* Radio Button Styling */
    .form-check {
        margin-bottom: 1rem;
        padding: 1rem;
        /* border: 2px solid #e9ecef;
        border-radius: 0.75rem; */
        transition: all 0.3s ease;
        cursor: pointer;
        background-color: #ffffff;
        justify-content: start;
        gap: 10%;
    }
    
    .form-check:hover {
        border-color: #007bff;
        box-shadow: 0 0.25rem 0.5rem rgba(0, 123, 255, 0.1);
        transform: translateY(-1px);
    }
    
    .form-check-input:checked + .form-check-label {
        color: #007bff;
        font-weight: 600;
        
    }
    
    .form-check:has(.form-check-input:checked) {
        border-color: #007bff;
        background-color: rgba(0, 123, 255, 0.05);
        box-shadow: 0 0.25rem 0.5rem rgba(0, 123, 255, 0.15);
    }
    
    .form-check-label {
        cursor: pointer;
        font-weight: 500;
        color: #495057;
        display: flex;
        align-items: center;
        margin-bottom: 0;
        
    }
    
    .form-check-label i {
        font-size: 1.1rem;
        margin-right: 0.5rem;
    }
    
    /* Button Styling */
    .btn-primary {
        background: linear-gradient(135deg, #007bff, #0056b3);
        border: none;
        border-radius: 0.75rem;
        padding: 0.75rem 2rem;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 0.25rem 0.5rem rgba(0, 123, 255, 0.3);
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #0056b3, #004085);
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 123, 255, 0.4);
    }
    
    .btn-primary:active {
        transform: translateY(0);
        box-shadow: 0 0.25rem 0.5rem rgba(0, 123, 255, 0.3);
    }
    
    .btn-outline-primary {
        border: 2px solid #007bff;
        color: #007bff;
        border-radius: 0.5rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-outline-primary:hover {
        background-color: #007bff;
        border-color: #007bff;
        transform: translateY(-1px);
        box-shadow: 0 0.25rem 0.5rem rgba(0, 123, 255, 0.3);
    }
    
    /* Input Group Styling */
    .input-group .form-control {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
    
    .input-group .btn {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }
    
    /* Alert Styling */
    .alert-warning {
        background-color: #fff3cd;
        border: 1px solid #ffeaa7;
        color: #856404;
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        margin-top: 0.5rem;
    }
    
    .text-danger {
        color: #dc3545 !important;
        font-weight: 500;
    }
    
    .text-muted {
        color: #6c757d !important;
        font-size: 0.9rem;
    }
    
    /* Spacing and Layout */
    .mb-4 {
        margin-bottom: 2rem !important;
    }
    
    .mt-4 {
        margin-top: 2rem !important;
    }
    
    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem;
        }
        
        h2 {
            font-size: 2rem;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .form-check {
            padding: 0.75rem;
            margin-bottom: 0.75rem;
        }
        
        .btn-primary {
            width: 100%;
            padding: 1rem;
            font-size: 1rem;
        }
        
        .col-md-6 {
            margin-bottom: 0.5rem;
        }
    }
    
    @media (max-width: 576px) {
        .container-fluid {
            padding: 0.5rem;
        }
        
        h2 {
            font-size: 1.75rem;
        }
        
        .card-body {
            padding: 1rem;
        }
        
        .form-check {
            padding: 0.5rem;
        }
        
        .form-check-label {
            font-size: 0.9rem;
        }
        
        .form-select, .form-control {
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
        }
    }
    
    /* Form elements without animation */
    .form-select, .form-control, .form-check {
        /* No animation */
    }
    
    /* Loading state for detect location button */
    .btn-outline-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    /* Success state for detected location */
    .btn-success {
        background: linear-gradient(135deg, #28a745, #1e7e34);
        border-color: #28a745;
    }
    
    .btn-success:hover {
        background: linear-gradient(135deg, #1e7e34, #155724);
        border-color: #1e7e34;
    }
    
    /* Custom scrollbar for select elements */
    .form-select::-webkit-scrollbar {
        width: 8px;
    }
    
    .form-select::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    .form-select::-webkit-scrollbar-thumb {
        background: #007bff;
        border-radius: 4px;
    }
    
    .form-select::-webkit-scrollbar-thumb:hover {
        background: #0056b3;
    }
    
    /* Enhanced Category Grid Styles */
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .category-card {
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
        cursor: pointer;
        border: 2px solid transparent;
        position: relative;
        overflow: hidden;
        height: 200px;
        display: flex;
        flex-direction: column;
        padding: 0;
    }
    
    .category-card:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        border-color: #007bff;
    }
    
    .category-card.selected {
        border-color: #007bff;
        background: linear-gradient(135deg, rgba(0, 123, 255, 0.1), rgba(0, 86, 179, 0.05));
        box-shadow: 0 0.5rem 1rem rgba(0, 123, 255, 0.2);
    }
    
    .category-card.selected::after {
        content: '✓';
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 24px;
        height: 24px;
        background: #007bff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.8rem;
        font-weight: bold;
        z-index: 2;
    }
    
    .category-image {
        width: 100%;
        height: 100%;
        border-radius: 1rem;
        overflow: hidden;
        position: relative;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .category-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .category-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #007bff, #0056b3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }
    
    .category-name {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
        color: white;
        font-size: 1.2rem;
        font-weight: bold;
        text-align: center;
        padding: 2rem 1rem 1rem;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .category-description {
        display: none;
    }
    
    .category-actions {
        display: none;
    }
    
    /* Ecommerce Product Grid */
    .product-grid {
        display: none;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }
    
    .product-card {
        background: #ffffff;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        cursor: pointer;
        border: 2px solid transparent;
        position: relative;
    }
    
    .product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        border-color: #28a745;
    }
    
    .product-card.selected {
        border-color: #28a745;
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.1), rgba(30, 126, 52, 0.05));
        box-shadow: 0 0.5rem 1rem rgba(40, 167, 69, 0.2);
    }
    
    .product-card .selected-indicator {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 24px;
        height: 24px;
        background: #28a745;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.8rem;
    }
    
    .product-card.selected .selected-indicator {
        display: flex;
    }
    
    .discount-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: #dc3545;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        z-index: 2;
    }
    
    .out-of-stock-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        border-radius: 1rem;
        z-index: 3;
    }
    
    .product-image {
        width: 100%;
        height: 180px;
        background: #f8f9fa;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        color: #6c757d;
        font-size: 2rem;
        overflow: hidden;
        position: relative;
    }
    
    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 0.5rem;
    }
    
    .product-brand {
        font-size: 0.8rem;
        color: #6c757d;
        font-weight: 500;
        margin-bottom: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .product-name {
        font-size: 1rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .product-description {
        color: #6c757d;
        font-size: 0.85rem;
        margin-bottom: 0.75rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .product-rating {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }
    
    .product-rating .fas.fa-star,
    .product-rating .fas.fa-star-half-alt {
        color: #ffc107;
        font-size: 0.9rem;
    }
    
    .product-rating .far.fa-star {
        color: #e9ecef;
        font-size: 0.9rem;
    }
    
    .rating-text {
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    .product-price-section {
        margin-bottom: 0.75rem;
    }
    
    .product-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: #007bff;
        margin-bottom: 0.25rem;
    }
    
    .price-unit {
        font-size: 0.8rem;
        color: #6c757d;
        font-weight: 400;
    }
    
    .original-price {
        font-size: 0.9rem;
        color: #6c757d;
        text-decoration: line-through;
        font-weight: 500;
    }
    
    .product-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.25rem;
        margin-bottom: 1rem;
    }
    
    .product-tag {
        background: #e9ecef;
        color: #495057;
        padding: 0.2rem 0.4rem;
        border-radius: 0.25rem;
        font-size: 0.7rem;
        font-weight: 500;
    }
    
    .product-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: auto;
    }
    
    .add-to-cart-btn {
        background: linear-gradient(135deg, #28a745, #1e7e34);
        border: none;
        border-radius: 0.5rem;
        padding: 0.6rem 1rem;
        color: white;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.3s ease;
        flex: 1;
        cursor: pointer;
    }
    
    .add-to-cart-btn:hover:not(.disabled) {
        background: linear-gradient(135deg, #1e7e34, #155724);
        transform: translateY(-1px);
    }
    
    .add-to-cart-btn.disabled {
        background: #6c757d;
        cursor: not-allowed;
        opacity: 0.6;
    }
    
    .quick-view-btn {
        background: #6c757d;
        border: none;
        border-radius: 0.5rem;
        padding: 0.6rem;
        color: white;
        transition: all 0.3s ease;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 45px;
    }
    
    .quick-view-btn:hover {
        background: #5a6268;
        transform: translateY(-1px);
    }
    
    /* Search and Filter */
    .search-filter-container {
        background: #ffffff;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }
    
    .search-box {
        position: relative;
        margin-bottom: 1rem;
    }
    
    .search-box input {
        padding-left: 3rem;
    }
    
    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }
    
    /* Back to Categories Button */
    .back-btn {
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }
    
    .back-btn:hover {
        background: #5a6268;
        transform: translateY(-1px);
    }

    /* Ecommerce Product Cards */
    .ecommerce-product-card {
        background: #ffffff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        cursor: pointer;
        border: 1px solid #f0f0f0;
        position: relative;
    }

    .ecommerce-product-card:hover {
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }

    .ecommerce-product-card:hover img {
        /* No transform effect */
    }

    .product-image-container {
        position: relative;
        width: 100%;
        height: 200px;
        overflow: hidden;
        background: #f8f9fa;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .add-to-cart-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .ecommerce-product-card:hover .add-to-cart-overlay {
        opacity: 1;
    }

    .add-to-cart-btn {
        background: #007bff;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .add-to-cart-btn:hover {
        background: #0056b3;
    }

    .add-to-cart-btn:disabled {
        background: #6c757d;
        cursor: not-allowed;
        transform: none;
    }

    .stock-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .stock-badge.in-stock {
        background: #28a745;
        color: white;
    }

    .stock-badge.out-of-stock {
        background: #dc3545;
        color: white;
    }

    .product-info {
        padding: 20px;
    }

    .product-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: #007bff;
        margin-bottom: 5px;
    }

    .product-price .original-price {
        font-size: 0.9rem;
        color: #6c757d;
        text-decoration: line-through;
        margin-left: 10px;
    }

    .floating {
        /* No floating animation */
    }
    
    /* Cart Badge Animation */
    .animate-pulse {
        animation: pulse 0.5s ease-in-out;
    }
    
    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.2);
            background-color: #28a745;
        }
        100% {
            transform: scale(1);
        }
    }
</style>


<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="fw-bold text-primary text-center mb-4">Create New Quotation</h2>

            <div class="card border-0 shadow-sm hover-lift">
                <div class="card-body p-4">
                    <h5 class="text-primary mb-4 d-flex justify-content-start">Project Details</h5>
                    
                    <form action="{{ route('quotations.save_new_quotation') }}" method="POST">
                        @csrf
                        <!-- Category Selection -->
                        <div class="mb-4" id="categorySelectionStep">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="form-label fw-bold text-dark mb-0">Select Categories<span class="text-danger">*</span></label>
                            </div>
                            <div class="category-grid">
                                @foreach($categories as $category)
                                    <div class="category-card" data-category-id="{{ $category->id }}" data-category-name="{{ $category->name }}">
                                        <div class="category-image">
                                            @php
                                                $imgUrl = null;
                                                if (!empty($category->image)) {
                                                    $rawPath = ltrim($category->image, '/');
                                                    
                                                    if (preg_match('/^https?:\/\//i', $rawPath)) {
                                                        $imgUrl = $rawPath;
                                                    } else {
                                                        // Try multiple possible paths
                                                        $possiblePaths = [
                                                            'storage/' . $rawPath,
                                                            $rawPath,
                                                            'storage/categories/' . $rawPath,
                                                            'categories/' . $rawPath,
                                                        ];
                                                        
                                                        foreach ($possiblePaths as $path) {
                                                            if (file_exists(public_path($path))) {
                                                                $imgUrl = asset($path);
                                                                break;
                                                            }
                                                        }
                                                        
                                                        // If no file found, use the default storage path
                                                        if (!$imgUrl) {
                                                            $imgUrl = asset('storage/' . $rawPath);
                                                        }
                                                    }
                                                }
                                            @endphp
                                            @if($imgUrl)
                                                <img src="{{ $imgUrl }}" alt="{{ $category->name }}" class="category-img" 
                                                     onerror="console.log('Image failed:', '{{ $imgUrl }}'); this.style.display='none'; this.nextElementSibling?.classList.remove('d-none');"
                                                     onload="console.log('Image loaded:', '{{ $imgUrl }}');">
                                                <div class="category-icon d-none">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                            @else
                                                <div class="category-icon">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                            @endif
                                            <div class="category-name">{{ $category->name }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <input type="hidden" name="service_type" id="service_type" required>
                            <div class="invalid-feedback">
                                Please select at least one category
                            </div>
                        </div>

                        <!-- Zone selection is handled in navbar -->
                        <div class="mt-4 text-center">
                            <button type="submit" class="btn btn-primary" id="continueBtn">Continue to Product Selection</button>
                        </div>
                    </form>

                        @php 
                            $isCustomer = auth()->check() && (int)auth()->user()->usertype === 3;
                            $isAdmin = auth()->check() && (int)auth()->user()->usertype === 1;
                            $isEmployee = auth()->check() && (int)auth()->user()->usertype === 2;
                        @endphp
                        
                        @if(isset($ecommerceProducts) && $ecommerceProducts->count() > 0)
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="form-label fw-bold text-dark mb-0">Featured Products</label>
                                    <a href="{{ route('common.ecommerce') }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-th-large me-1"></i>View All Products
                                    </a>
                                </div>
                                
                                <div class="row g-4">
                                    @foreach($ecommerceProducts as $product)
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="ecommerce-product-card floating">
                                                <!-- Product Image -->
                                                <div class="product-image-container">
                                                    @if($product->images->isNotEmpty() && $product->images->first()->image_path)
                                                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                                             alt="{{ $product->name }}" 
                                                             class="product-image">
                                                    @else
                                                        <div class="product-image" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); display: flex; align-items: center; justify-content: center; color: #6c757d;">
                                                            <i class="fas fa-image fa-3x"></i>
                                                        </div>
                                                    @endif

                                                    <!-- Add to Cart Overlay -->
                                                    <div class="add-to-cart-overlay">
                                                        @if($product->stock_available)
                                                            <button type="button" class="add-to-cart-btn" data-product-id="{{ $product->id }}" data-quantity="1">
                                                                <i class="fas fa-shopping-cart me-2"></i>
                                                                ADD TO Cart
                                                            </button>
                                                        @else
                                                            <button type="button" class="add-to-cart-btn" disabled style="background: #6c757d; cursor: not-allowed;">
                                                                <i class="fas fa-ban me-2"></i>
                                                                Currently Unavailable
                                                            </button>
                                                        @endif
                                                    </div>
                                                    
                                                    <!-- Stock Status Badge -->
                                                    @if($product->stock_available)
                                                        <div class="stock-badge in-stock">
                                                            In Stock
                                                        </div>
                                                    @elseif($product->out_of_stock)
                                                        <div class="stock-badge out-of-stock">
                                                            Out of Stock
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- Product Details -->
                                                <div class="product-info">
                                                    <!-- Product Title -->
                                                    <h5 class="product-title">
                                                        {{ $product->name }}
                                                    </h5>
                                                    
                                                    <!-- Price with Zone Detection -->
                                                    <div class="product-price">
                                                        @php
                                                            $selectedZoneId = session('selected_zone_id');
                                                            $zonePrice = null;
                                                            if ($selectedZoneId) {
                                                                $zonePrice = $product->zonePrices->firstWhere('zone_id', $selectedZoneId);
                                                            }
                                                            $displayPrice = $zonePrice ? $zonePrice->selling_price : ($product->selling_price ?? 0);
                                                            $displayDiscount = $zonePrice ? $zonePrice->discount_price : ($product->discount_price ?? 0);
                                                        @endphp
                                                        <span>Rs. {{ number_format($displayPrice, 2) }}</span>
                                                        @if($displayDiscount && $displayDiscount < $displayPrice)
                                                            <span class="original-price">Rs. {{ number_format($displayDiscount, 2) }}</span>
                                                        @endif
                                                        @if($zonePrice)
                                                           
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                
                                <!-- Show All Products Button -->
                                <!-- <div class="text-center mt-4">
                                    <a href="{{ route('common.ecommerce') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-sm">
                                        <i class="fas fa-shopping-bag me-2"></i>
                                        SHOW ALL PRODUCTS
                                    </a>
                                </div> -->
                            </div>
                        </div>
                        @endif
                           
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Login Required Modal -->
<div class="modal fade" id="loginPromptModal" tabindex="-1" aria-labelledby="loginPromptLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="loginPromptLabel">Login Required</h5>
      </div>
      <div class="modal-body">
        You must login as a customer to continue. Do you want to login now?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
        <button type="button" class="btn btn-primary" id="loginYesBtn">Yes</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')

@endpush

@push('scripts')
<script>
    (function(){
        const isCustomer = {{ auth()->check() && (int)auth()->user()->usertype === 3 ? 'true' : 'false' }};
        const isAdmin = {{ auth()->check() && (int)auth()->user()->usertype === 1 ? 'true' : 'false' }};
        const isEmployee = {{ auth()->check() && (int)auth()->user()->usertype === 2 ? 'true' : 'false' }};
        const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
        const btn = document.getElementById('continueBtn');
        
        // Enhanced functionality for category selection
        let selectedCategories = [];
        
        // Initialize category selection
        const categoryCards = document.querySelectorAll('.category-card');
        categoryCards.forEach(card => {
            card.addEventListener('click', function() {
                toggleCategorySelection(this);
            });
        });
        
        // Load product counts for each category
        loadProductCounts();
        
        // Load cart count on page load
        loadCartCount();
        
        function toggleCategorySelection(categoryCard) {
            categoryCard.classList.toggle('selected');
            const categoryId = categoryCard.dataset.categoryId;
            const categoryName = categoryCard.dataset.categoryName;
            
            if (categoryCard.classList.contains('selected')) {
                selectedCategories.push({ id: categoryId, name: categoryName });
            } else {
                selectedCategories = selectedCategories.filter(cat => cat.id !== categoryId);
            }
            
            // Update hidden service_type field
            const serviceTypeField = document.getElementById('service_type');
            if (serviceTypeField) {
                serviceTypeField.value = selectedCategories.map(cat => cat.name).join(', ');
            }
            
            // Update debug display
            const debugCategories = document.getElementById('debugCategories');
            if (debugCategories) {
                debugCategories.textContent = selectedCategories.length > 0 ? 
                    selectedCategories.map(cat => cat.name).join(', ') : 'None Selected';
            }
            
            // For admin/employee, show product section if categories are selected
            if ((isAdmin || isEmployee) && selectedCategories.length > 0) {
                showProductSection();
            }
        }
        
        function loadProductCounts() {
            // Mock product counts - replace with actual API call
            const productCountElements = document.querySelectorAll('.product-count');
            productCountElements.forEach(element => {
                const categoryId = element.dataset.category;
                // Simulate loading
                setTimeout(() => {
                    element.textContent = Math.floor(Math.random() * 20) + 5; // Random count between 5-25
                }, 500);
            });
        }
        
        function showProductSection() {
            const productSection = document.getElementById('productSection');
            if (productSection) {
                productSection.style.display = 'block';
                productSection.scrollIntoView({ behavior: 'smooth' });
                loadProducts();
            }
        }
        
        // Initialize enhanced filtering
        function initializeFilters() {
            const productSearch = document.getElementById('productSearch');
            const categoryFilter = document.getElementById('categoryFilter');
            const priceFilter = document.getElementById('priceFilter');
            const inStockOnly = document.getElementById('inStockOnly');
            const onSaleOnly = document.getElementById('onSaleOnly');
            const sortBy = document.getElementById('sortBy');
            
            if (productSearch) productSearch.addEventListener('input', applyFilters);
            if (categoryFilter) categoryFilter.addEventListener('change', applyFilters);
            if (priceFilter) priceFilter.addEventListener('change', applyFilters);
            if (inStockOnly) inStockOnly.addEventListener('change', applyFilters);
            if (onSaleOnly) onSaleOnly.addEventListener('change', applyFilters);
            if (sortBy) sortBy.addEventListener('change', applyFilters);
        }
        
        function applyFilters() {
            const searchTerm = document.getElementById('productSearch')?.value.toLowerCase() || '';
            const categoryFilter = document.getElementById('categoryFilter')?.value || '';
            const priceFilter = document.getElementById('priceFilter')?.value || '';
            const inStockOnly = document.getElementById('inStockOnly')?.checked || false;
            const onSaleOnly = document.getElementById('onSaleOnly')?.checked || false;
            
            filteredProducts = allProducts.filter(product => {
                if (searchTerm && !product.name.toLowerCase().includes(searchTerm) && 
                    !product.description.toLowerCase().includes(searchTerm)) return false;
                if (categoryFilter && product.category !== categoryFilter) return false;
                if (inStockOnly && !product.inStock) return false;
                if (onSaleOnly && product.discount <= 0) return false;
                return true;
            });
            
            displayProducts(filteredProducts);
        }
        
        // function loadProducts() {
        //     const productGrid = document.getElementById('productGrid');
        //     if (!productGrid) return;
            
        //     // Show loading state
        //     productGrid.innerHTML = '<div class="col-12 text-center p-4"><i class="fas fa-spinner fa-spin me-2"></i>Loading products...</div>';
            
        //     // Enhanced ecommerce products data - replace with actual API call
        //     setTimeout(() => {
        //         const mockProducts = [
        //             // Flooring Products
        //             {
        //                 id: 1,
        //                 name: 'Premium Oak Hardwood Flooring',
        //                 description: 'High-quality oak hardwood flooring with natural grain patterns. Perfect for living rooms and bedrooms.',
        //                 price: '$45.99',
        //                 originalPrice: '$55.99',
        //                 unit: 'per sqft',
        //                 category: 'Flooring',
        //                 brand: 'Luxury Floors',
        //                 rating: 4.8,
        //                 reviews: 124,
        //                 image: 'fas fa-th-large',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 18,
        //                 tags: ['Premium', 'Hardwood', 'Oak']
        //             },
        //             {
        //                 id: 2,
        //                 name: 'Laminate Flooring - Modern Gray',
        //                 description: 'Durable laminate flooring with water-resistant coating. Easy installation and maintenance.',
        //                 price: '$28.99',
        //                 originalPrice: '$35.99',
        //                 unit: 'per sqft',
        //                 category: 'Flooring',
        //                 brand: 'StyleMax',
        //                 rating: 4.6,
        //                 reviews: 89,
        //                 image: 'fas fa-th-large',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 19,
        //                 tags: ['Laminate', 'Water-Resistant', 'Gray']
        //             },
        //             {
        //                 id: 3,
        //                 name: 'Vinyl Plank Flooring',
        //                 description: 'Premium vinyl plank flooring with realistic wood texture. Perfect for kitchens and bathrooms.',
        //                 price: '$22.99',
        //                 originalPrice: '$28.99',
        //                 unit: 'per sqft',
        //                 category: 'Flooring',
        //                 brand: 'AquaShield',
        //                 rating: 4.7,
        //                 reviews: 156,
        //                 image: 'fas fa-th-large',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 21,
        //                 tags: ['Vinyl', 'Waterproof', 'Kitchen']
        //             },
                    
        //             // Paint Products
        //             {
        //                 id: 4,
        //                 name: 'Premium Interior Paint - Eggshell',
        //                 description: 'High-quality interior paint with excellent coverage and washable finish. Available in 50+ colors.',
        //                 price: '$39.99',
        //                 originalPrice: '$49.99',
        //                 unit: 'per gallon',
        //                 category: 'Paint',
        //                 brand: 'ColorMax Pro',
        //                 rating: 4.9,
        //                 reviews: 203,
        //                 image: 'fas fa-paint-brush',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 20,
        //                 tags: ['Interior', 'Eggshell', 'Washable']
        //             },
        //             {
        //                 id: 5,
        //                 name: 'Exterior Weather Shield Paint',
        //                 description: 'Weather-resistant exterior paint with UV protection. 15-year warranty against fading.',
        //                 price: '$54.99',
        //                 originalPrice: '$64.99',
        //                 unit: 'per gallon',
        //                 category: 'Paint',
        //                 brand: 'WeatherGuard',
        //                 rating: 4.8,
        //                 reviews: 167,
        //                 image: 'fas fa-paint-brush',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 15,
        //                 tags: ['Exterior', 'UV Protection', 'Weather-Resistant']
        //             },
        //             {
        //                 id: 6,
        //                 name: 'Primer & Sealer Combo',
        //                 description: 'High-adhesion primer and sealer for optimal paint coverage. Reduces number of coats needed.',
        //                 price: '$24.99',
        //                 originalPrice: '$29.99',
        //                 unit: 'per gallon',
        //                 category: 'Paint',
        //                 brand: 'BaseCoat Pro',
        //                 rating: 4.5,
        //                 reviews: 98,
        //                 image: 'fas fa-paint-brush',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 17,
        //                 tags: ['Primer', 'Sealer', 'High-Adhesion']
        //             },
                    
        //             // Ceiling Products
        //             {
        //                 id: 7,
        //                 name: 'Acoustic Ceiling Tiles - White',
        //                 description: 'Sound-absorbing ceiling tiles for noise reduction. Easy installation with hidden grid system.',
        //                 price: '$12.99',
        //                 originalPrice: '$15.99',
        //                 unit: 'per tile',
        //                 category: 'Ceiling',
        //                 brand: 'SoundBlock',
        //                 rating: 4.6,
        //                 reviews: 145,
        //                 image: 'fas fa-square',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 19,
        //                 tags: ['Acoustic', 'Sound-Absorbing', 'White']
        //             },
        //             {
        //                 id: 8,
        //                 name: 'Decorative Ceiling Medallion',
        //                 description: 'Elegant plaster ceiling medallion for chandeliers. Adds architectural interest to any room.',
        //                 price: '$89.99',
        //                 originalPrice: '$109.99',
        //                 unit: 'each',
        //                 category: 'Ceiling',
        //                 brand: 'Elegance Home',
        //                 rating: 4.7,
        //                 reviews: 67,
        //                 image: 'fas fa-circle',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 18,
        //                 tags: ['Decorative', 'Plaster', 'Chandelier']
        //             },
                    
        //             // Bathroom Products
        //             {
        //                 id: 9,
        //                 name: 'Modern Bathroom Vanity Set',
        //                 description: 'Complete bathroom vanity with marble countertop, double sink, and soft-close drawers.',
        //                 price: '$899.99',
        //                 originalPrice: '$1199.99',
        //                 unit: 'set',
        //                 category: 'Bathroom',
        //                 brand: 'Luxury Bath',
        //                 rating: 4.9,
        //                 reviews: 78,
        //                 image: 'fas fa-bath',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 25,
        //                 tags: ['Vanity', 'Marble', 'Double Sink']
        //             },
        //             {
        //                 id: 10,
        //                 name: 'Rainfall Shower Head Set',
        //                 description: 'Premium rainfall shower head with adjustable settings. Chrome finish with massage jets.',
        //                 price: '$149.99',
        //                 originalPrice: '$199.99',
        //                 unit: 'set',
        //                 category: 'Bathroom',
        //                 brand: 'AquaFlow',
        //                 rating: 4.8,
        //                 reviews: 134,
        //                 image: 'fas fa-shower',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 25,
        //                 tags: ['Rainfall', 'Adjustable', 'Chrome']
        //             },
        //             {
        //                 id: 11,
        //                 name: 'Smart Toilet with Bidet',
        //                 description: 'High-tech toilet with built-in bidet, heated seat, and automatic flush. Touch-free operation.',
        //                 price: '$1299.99',
        //                 originalPrice: '$1599.99',
        //                 unit: 'each',
        //                 category: 'Bathroom',
        //                 brand: 'TechToilet',
        //                 rating: 4.9,
        //                 reviews: 45,
        //                 image: 'fas fa-toilet',
        //                 actualImage: null,
        //                 inStock: false,
        //                 discount: 19,
        //                 tags: ['Smart', 'Bidet', 'Heated Seat']
        //             },
                    
        //             // Kitchen Products
        //             {
        //                 id: 12,
        //                 name: 'Stainless Steel Kitchen Sink',
        //                 description: 'Commercial-grade stainless steel kitchen sink with sound-deadening pads. Undermount installation.',
        //                 price: '$299.99',
        //                 originalPrice: '$399.99',
        //                 unit: 'each',
        //                 category: 'Kitchen',
        //                 brand: 'ChefPro',
        //                 rating: 4.7,
        //                 reviews: 112,
        //                 image: 'fas fa-sink',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 25,
        //                 tags: ['Stainless Steel', 'Undermount', 'Sound-Deadening']
        //             },
        //             {
        //                 id: 13,
        //                 name: 'Quartz Countertop Slab',
        //                 description: 'Premium quartz countertop with antimicrobial properties. Available in multiple colors and patterns.',
        //                 price: '$89.99',
        //                 originalPrice: '$109.99',
        //                 unit: 'per sqft',
        //                 category: 'Kitchen',
        //                 brand: 'StoneCraft',
        //                 rating: 4.8,
        //                 reviews: 189,
        //                 image: 'fas fa-square',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 18,
        //                 tags: ['Quartz', 'Antimicrobial', 'Premium']
        //             },
        //             {
        //                 id: 14,
        //                 name: 'Smart Kitchen Faucet',
        //                 description: 'Touchless kitchen faucet with voice control and temperature display. Saves water and energy.',
        //                 price: '$449.99',
        //                 originalPrice: '$599.99',
        //                 unit: 'each',
        //                 category: 'Kitchen',
        //                 brand: 'SmartFlow',
        //                 rating: 4.6,
        //                 reviews: 89,
        //                 image: 'fas fa-faucet',
        //                 actualImage: null,
        //                 inStock: true,
        //                 discount: 25,
        //                 tags: ['Touchless', 'Voice Control', 'Smart']
        //             }
        //         ];
                
        //         allProducts = mockProducts;
        //         filteredProducts = [...mockProducts];
        //         displayProducts(mockProducts);
        //         initializeFilters();
        //     }, 1000);
        // }
        
        function displayProducts(products) {
            const productGrid = document.getElementById('productGrid');
            if (!productGrid) return;
            
            productGrid.innerHTML = '';
            
            products.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                productCard.dataset.productId = product.id;
                
                // Create star rating HTML
                const starRating = createStarRating(product.rating);
                
                // Create discount badge if applicable
                const discountBadge = product.discount > 0 ? 
                    `<div class="discount-badge">-${product.discount}%</div>` : '';
                
                // Create out of stock overlay
                const outOfStockOverlay = !product.inStock ? 
                    `<div class="out-of-stock-overlay">Out of Stock</div>` : '';
                
                // Create tags
                const tagsHtml = product.tags.map(tag => 
                    `<span class="product-tag">${tag}</span>`
                ).join('');
                
                productCard.innerHTML = `
                    <div class="selected-indicator">✓</div>
                    ${discountBadge}
                    ${outOfStockOverlay}
                    <div class="product-image">
                        ${product.actualImage ? 
                            `<img src="${product.actualImage}" alt="${product.name}">` : 
                            `<i class="${product.image}"></i>`
                        }
                    </div>
                    <div class="product-brand">${product.brand}</div>
                    <div class="product-name">${product.name}</div>
                    <div class="product-description">${product.description}</div>
                    <div class="product-rating">
                        ${starRating}
                        <span class="rating-text">${product.rating} (${product.reviews} reviews)</span>
                    </div>
                    <div class="product-price-section">
                        <div class="product-price">${product.price} <small class="price-unit">${product.unit}</small></div>
                        ${product.originalPrice ? `<div class="original-price">${product.originalPrice}</div>` : ''}
                    </div>
                    <div class="product-tags">${tagsHtml}</div>
                    <div class="product-actions">
                        <button type="button" class="add-to-cart-btn ${!product.inStock ? 'disabled' : ''}" 
                                onclick="addToCart(${product.id})" ${!product.inStock ? 'disabled' : ''}>
                            <i class="fas fa-cart-plus me-1"></i>${product.inStock ? 'Add to Cart' : 'Out of Stock'}
                        </button>
                        <button type="button" class="quick-view-btn" onclick="quickView(${product.id})">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                `;
                
                productCard.addEventListener('click', function(e) {
                    if (!e.target.classList.contains('add-to-cart-btn') && 
                        !e.target.classList.contains('quick-view-btn') &&
                        !e.target.closest('.add-to-cart-btn') &&
                        !e.target.closest('.quick-view-btn')) {
                        toggleProductSelection(this, product);
                    }
                });
                
                productGrid.appendChild(productCard);
            });
        }
        
        function createStarRating(rating) {
            const fullStars = Math.floor(rating);
            const hasHalfStar = rating % 1 !== 0;
            const emptyStars = 5 - Math.ceil(rating);
            
            let starsHtml = '';
            
            // Full stars
            for (let i = 0; i < fullStars; i++) {
                starsHtml += '<i class="fas fa-star"></i>';
            }
            
            // Half star
            if (hasHalfStar) {
                starsHtml += '<i class="fas fa-star-half-alt"></i>';
            }
            
            // Empty stars
            for (let i = 0; i < emptyStars; i++) {
                starsHtml += '<i class="far fa-star"></i>';
            }
            
            return starsHtml;
        }
        
        function quickView(productId) {
            // Quick view functionality
            alert(`Quick view for product ${productId}`);
        }
        
        // Function to add products to quotation cart
        function addToQuotationCart(button, productId, quantity = 1) {
            console.log('=== DEBUG: addToQuotationCart called ===');
            console.log('Product ID:', productId);
            console.log('Quantity:', quantity);
            console.log('Button:', button);
            
            if (!button) {
                console.error('Button not found!');
                return;
            }
            
            const originalText = button.innerHTML;
            console.log('Original button text:', originalText);
            
            // Show loading state
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...';
            button.disabled = true;
            
            // Prepare data for AJAX request
            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('product_id', productId);
            formData.append('product_quantity', quantity);
            
            // Add service type (if categories are selected)
            const serviceTypeField = document.getElementById('service_type');
            if (serviceTypeField && serviceTypeField.value) {
                formData.append('service_type', serviceTypeField.value);
            }
            
            // Add zone ID from navbar session
            const navbarZoneId = {{ session('selected_zone_id') ?? 'null' }};
            console.log('Navbar zone ID:', navbarZoneId);
            if (navbarZoneId) {
                formData.append('zone_id', navbarZoneId);
            }
            
            // Debug FormData contents
            console.log('FormData contents:');
            for (let [key, value] of formData.entries()) {
                console.log(key, value);
            }
            
            const ajaxUrl = '{{ route("quotations.add_to_cart") ?? "#" }}';
            console.log('AJAX URL:', ajaxUrl);
            
            // Make AJAX request
            fetch(ajaxUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('Response received:', response);
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    // Check if login is required
                    if (data.requires_login) {
                        button.innerHTML = '<i class="fas fa-sign-in-alt me-2"></i>Login Required';
                        button.style.background = '#ffc107';
                        
                        // Show login notification
                        showNotification(data.message || 'Please login to proceed with checkout.', 'warning');
                        
                        // Reset button after 3 seconds and redirect to login
                        setTimeout(() => {
                            button.innerHTML = originalText;
                            button.style.background = '';
                            button.disabled = false;
                            
                            // Show login modal or redirect
                            const modal = new bootstrap.Modal(document.getElementById('loginPromptModal'));
                            modal.show();
                        }, 3000);
                    } else {
                        // Normal success case
                        button.innerHTML = '<i class="fas fa-check me-2"></i>Added to Quotation';
                        button.style.background = '#28a745';
                        
                        // Show success toast/notification
                        showNotification(data.message || 'Product added to quotation successfully!', 'success');
                        
                        // Update cart count if available
                        updateQuotationCount(data.cart_count || 0);
                        
                        // Reset button after 2 seconds
                        setTimeout(() => {
                            button.innerHTML = originalText;
                            button.style.background = '';
                            button.disabled = false;
                        }, 2000);
                    }
                } else {
                    throw new Error(data.message || 'Failed to add product to quotation');
                }
            })
            .catch(error => {
                console.error('=== DEBUG: AJAX Error ===');
                console.error('Error details:', error);
                console.error('Error message:', error.message);
                console.error('Error stack:', error.stack);
                
                button.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Error';
                button.style.background = '#dc3545';
                
                showNotification(error.message || 'Failed to add product to quotation', 'error');
                
                // Reset button after 2 seconds
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.style.background = '';
                    button.disabled = false;
                }, 2000);
            });
        }
        
        // Function to show notifications
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            let alertClass, iconClass;
            
            switch(type) {
                case 'success':
                    alertClass = 'alert-success';
                    iconClass = 'check-circle';
                    break;
                case 'warning':
                    alertClass = 'alert-warning';
                    iconClass = 'exclamation-triangle';
                    break;
                case 'error':
                    alertClass = 'alert-danger';
                    iconClass = 'exclamation-triangle';
                    break;
                default:
                    alertClass = 'alert-info';
                    iconClass = 'info-circle';
            }
            
            notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
            notification.style.cssText = `
                top: 20px;
                right: 20px;
                z-index: 9999;
                min-width: 300px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                border-radius: 8px;
            `;
            notification.innerHTML = `
                <i class="fas fa-${iconClass} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            // Add to document
            document.body.appendChild(notification);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }
        
        // Function to update quotation count
        function updateQuotationCount(count) {
            console.log('=== DEBUG: Updating cart count ===');
            console.log('Cart count:', count);
            
            // Update all possible cart badge selectors
            const cartBadgeSelectors = [
                '#cartBadge',           // Main navbar cart badge
                '.cart-badge',          // Customer navbar cart badge  
                '.quotation-count',     // Any quotation count elements
                '.cart-count',          // Any cart count elements
                '#cart-count',          // Alternative cart count ID
                '.navbar-cart-count'    // Additional navbar cart count
            ];
            
            cartBadgeSelectors.forEach(selector => {
                const badges = document.querySelectorAll(selector);
                badges.forEach(badge => {
                    if (badge) {
                        console.log('Updating badge:', selector, 'with count:', count);
                        badge.textContent = count;
                        badge.style.display = count > 0 ? 'inline' : 'none';
                        
                        // Add animation for visual feedback
                        if (count > 0) {
                            badge.classList.add('animate-pulse');
                            setTimeout(() => {
                                badge.classList.remove('animate-pulse');
                            }, 1000);
                        }
                    }
                });
            });
            
            // Also update any cart text that shows item count
            const cartTexts = document.querySelectorAll('.cart-text, .cart-info');
            cartTexts.forEach(text => {
                if (text && count > 0) {
                    text.textContent = `Cart (${count})`;
                }
            });
            
            // Store in localStorage for persistence
            localStorage.setItem('quotation_cart_count', count);
            
            // Trigger custom event for other scripts to listen
            window.dispatchEvent(new CustomEvent('cartCountUpdated', { 
                detail: { count: count } 
            }));
            
            console.log('Cart count update completed');
        }
        
        // Make updateQuotationCount globally available
        window.updateQuotationCount = updateQuotationCount;
        window.updateCartCount = updateQuotationCount; // Alias for backward compatibility
        
        // Function to load cart count on page load
        function loadCartCount() {
            // First, show saved count for immediate feedback
            const savedCount = localStorage.getItem('quotation_cart_count');
            if (savedCount && parseInt(savedCount) > 0) {
                updateQuotationCount(parseInt(savedCount));
            }
            
            // Then fetch actual count from server
            fetch('{{ route("quotations.cart_count") }}', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.cart_count !== undefined) {
                    console.log('Loaded cart count from server:', data.cart_count);
                    updateQuotationCount(data.cart_count);
                }
            })
            .catch(error => {
                console.error('Error loading cart count:', error);
                // Keep using localStorage value on error
            });
        }
        
        function toggleProductSelection(productCard, product) {
            productCard.classList.toggle('selected');
            
            if (productCard.classList.contains('selected')) {
                selectedProducts.push(product);
            } else {
                selectedProducts = selectedProducts.filter(p => p.id !== product.id);
            }
            
            // Enable/disable proceed button
            const proceedBtn = document.getElementById('proceedToSummary');
            if (proceedBtn) {
                proceedBtn.disabled = selectedProducts.length === 0;
            }
        }
        
        function addToCart(productId) {
            const product = selectedProducts.find(p => p.id === productId);
            if (product) {
                // Add to cart logic here
                alert(`Added ${product.name} to cart!`);
                
                // Update cart badge
                const currentCount = parseInt(localStorage.getItem('cartCount') || '0');
                localStorage.setItem('cartCount', (currentCount + 1).toString());
                
                // Update navbar cart badge
                if (typeof updateCartBadge === 'function') {
                    updateCartBadge();
                }
            }
        }
        
        // Product search functionality
        const productSearch = document.getElementById('productSearch');
        if (productSearch) {
            productSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const productCards = document.querySelectorAll('.product-card');
                
                productCards.forEach(card => {
                    const productName = card.querySelector('.product-name').textContent.toLowerCase();
                    const productDesc = card.querySelector('.product-description').textContent.toLowerCase();
                    
                    if (productName.includes(searchTerm) || productDesc.includes(searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }

        if (btn) {
            btn.addEventListener('click', function(e){
                console.log('=== DEBUG: Continue button clicked ===');
                console.log('Selected categories:', selectedCategories);
                console.log('Is logged in:', isLoggedIn);
                console.log('Navbar zone ID:', {{ session('selected_zone_id') ?? 'null' }});
                
                // Check if categories are selected
                if (selectedCategories.length === 0) {
                    console.log('DEBUG: No categories selected - preventing submission');
                    e.preventDefault();
                    alert('Please select at least one category before continuing.');
                    return;
                }
                
                // Check if user is logged in
                if (!isLoggedIn) {
                    console.log('DEBUG: User not logged in - preventing submission');
                    e.preventDefault();
                    var modal = new bootstrap.Modal(document.getElementById('loginPromptModal'));
                    modal.show();
                    return;
                }
                
                // Get zone from navbar (session)
                const navbarZoneId = {{ session('selected_zone_id') ?? 'null' }};
                if (!navbarZoneId) {
                    console.log('DEBUG: No zone selected - preventing submission');
                    e.preventDefault();
                    alert('Please select your zone from the navbar before continuing.');
                    return;
                }
                
                console.log('DEBUG: All validations passed - allowing form submission');
                console.log('Form action:', document.querySelector('form').action);
                console.log('Service type value:', document.getElementById('service_type').value);
                
                // If all validations pass, allow form to submit normally
                // Don't prevent default - let the form submit
            });
        }
        
        // Handle Yes button in modal
        document.getElementById('loginYesBtn').onclick = function() {
            // Redirect to login page, but after login, redirect back to this page
            window.location.href = "{{ route('login.customer') }}?redirect={{ request()->fullUrl() }}";
        };
        
        // Add event delegation for add-to-cart buttons
        document.addEventListener('click', function(e) {
            if (e.target.closest('.add-to-cart-btn')) {
                e.preventDefault();
                e.stopPropagation();
                
                const button = e.target.closest('.add-to-cart-btn');
                const productId = button.getAttribute('data-product-id');
                const quantity = button.getAttribute('data-quantity') || 1;
                
                console.log('=== DEBUG: Button clicked via event delegation ===');
                console.log('Product ID:', productId);
                console.log('Quantity:', quantity);
                
                if (productId && !button.disabled) {
                    addToQuotationCart(button, productId, parseInt(quantity));
                }
            }
        });
    })();

</script>
@endpush





















