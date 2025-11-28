@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Homepage Settings</h1>
        <p class="text-muted">Configure categories and products to display on customer homepage</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('admin.homepage-settings.store') }}" method="POST" id="homepageSettingsForm">
        @csrf
        
        <div class="row">
            <!-- Featured Categories Section -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Featured Categories (Max 6)
                            <span class="badge bg-info ms-2" id="categoryCount">0/6</span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row" id="categoryGrid">
                            @foreach($categories as $category)
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <div class="category-selector-card" data-category-id="{{ $category->id }}">
                                        <div class="card h-100 category-card" style="cursor: pointer; transition: all 0.3s;">
                                            <div class="card-body text-center p-2">
                                                @if($category->image)
                                                    <img src="{{ asset('storage/categories/' . $category->image) }}" 
                                                         alt="{{ $category->name }}" 
                                                         class="img-fluid rounded mb-2" 
                                                         style="height: 80px; width: 100%; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded mb-2 d-flex align-items-center justify-content-center" 
                                                         style="height: 80px;">
                                                        <i class="fas fa-tools fa-2x text-muted"></i>
                                                    </div>
                                                @endif
                                                <h6 class="mb-0">{{ $category->name }}</h6>
                                                <small class="text-muted">{{ $category->id }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured Products Section -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Featured Products (Max 4)
                            <span class="badge bg-info ms-2" id="productCount">0/4</span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <input type="text" class="form-control" id="productSearch" placeholder="Search products...">
                        </div>
                        <div class="row" id="productGrid">
                            @foreach($products as $product)
                                <div class="col-12 mb-3">
                                    <div class="product-selector-card" data-product-id="{{ $product->id }}">
                                        <div class="card product-card" style="cursor: pointer; transition: all 0.3s;">
                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-8">
                                                        <h6 class="mb-1">{{ $product->name }}</h6>
                                                        <small class="text-muted">
                                                            Code: {{ $product->product_code }} | 
                                                            Company: {{ $product->company->name ?? 'N/A' }} |
                                                            Category: {{ $product->category->name ?? 'N/A' }}
                                                        </small>
                                                        <div class="mt-1">
                                                            <strong class="text-success">Rs. {{ number_format($product->selling_price, 2) }}</strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-4 text-end">
                                                        <span class="badge bg-success">In Stock</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Selected Items Display -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Selected Items</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Selected Categories:</h6>
                                <div id="selectedCategories" class="mb-3">
                                    <p class="text-muted">No categories selected</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6>Selected Products:</h6>
                                <div id="selectedProducts" class="mb-3">
                                    <p class="text-muted">No products selected</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="row">
            <div class="col-12 text-center">
                <button type="submit" class="btn btn-primary btn-lg px-5">
                    <i class="fas fa-save me-2"></i>Save Homepage Settings
                </button>
            </div>
        </div>

        <!-- Hidden inputs to store selected IDs -->
        <input type="hidden" name="featured_categories" id="featuredCategoriesInput" value="">
        <input type="hidden" name="featured_products" id="featuredProductsInput" value="">
    </form>
</div>

<style>
.category-card, .product-card {
    border: 2px solid #e3e6f0;
    transition: all 0.3s ease;
}

.category-card:hover, .product-card:hover {
    border-color: #4e73df;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.category-card.selected, .product-card.selected {
    border-color: #1cc88a;
    background-color: #f8f9fc;
}

.category-card.selected::after, .product-card.selected::after {
    content: '✓';
    position: absolute;
    top: 10px;
    right: 10px;
    background: #1cc88a;
    color: white;
    border-radius: 50%;
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
}

.category-selector-card, .product-selector-card {
    position: relative;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let selectedCategories = [];
    let selectedProducts = [];
    
    // Load existing settings if any
    @if($settings)
        selectedCategories = @json($settings->featured_categories ?? []);
        selectedProducts = @json($settings->featured_products ?? []);
        updateUI();
    @endif

    // Category selection
    document.querySelectorAll('.category-selector-card').forEach(card => {
        card.addEventListener('click', function() {
            const categoryId = parseInt(this.dataset.categoryId);
            
            if (selectedCategories.includes(categoryId)) {
                // Remove from selection
                selectedCategories = selectedCategories.filter(id => id !== categoryId);
            } else {
                // Add to selection (max 6)
                if (selectedCategories.length < 6) {
                    selectedCategories.push(categoryId);
                } else {
                    alert('Maximum 6 categories can be selected');
                    return;
                }
            }
            
            updateUI();
        });
    });

    // Product selection
    document.querySelectorAll('.product-selector-card').forEach(card => {
        card.addEventListener('click', function() {
            const productId = parseInt(this.dataset.productId);
            
            if (selectedProducts.includes(productId)) {
                // Remove from selection
                selectedProducts = selectedProducts.filter(id => id !== productId);
            } else {
                // Add to selection (max 4)
                if (selectedProducts.length < 4) {
                    selectedProducts.push(productId);
                } else {
                    alert('Maximum 4 products can be selected');
                    return;
                }
            }
            
            updateUI();
        });
    });

    // Product search
    document.getElementById('productSearch').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        document.querySelectorAll('.product-selector-card').forEach(card => {
            const productName = card.querySelector('h6').textContent.toLowerCase();
            const productCode = card.querySelector('small').textContent.toLowerCase();
            
            if (productName.includes(searchTerm) || productCode.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    function updateUI() {
        // Update category cards
        document.querySelectorAll('.category-selector-card').forEach(card => {
            const categoryId = parseInt(card.dataset.categoryId);
            const categoryCard = card.querySelector('.category-card');
            
            if (selectedCategories.includes(categoryId)) {
                categoryCard.classList.add('selected');
            } else {
                categoryCard.classList.remove('selected');
            }
        });

        // Update product cards
        document.querySelectorAll('.product-selector-card').forEach(card => {
            const productId = parseInt(card.dataset.productId);
            const productCard = card.querySelector('.product-card');
            
            if (selectedProducts.includes(productId)) {
                productCard.classList.add('selected');
            } else {
                productCard.classList.remove('selected');
            }
        });

        // Update counters
        document.getElementById('categoryCount').textContent = `${selectedCategories.length}/6`;
        document.getElementById('productCount').textContent = `${selectedProducts.length}/4`;

        // Update hidden inputs
        document.getElementById('featuredCategoriesInput').value = JSON.stringify(selectedCategories);
        document.getElementById('featuredProductsInput').value = JSON.stringify(selectedProducts);

        // Update selected items display
        updateSelectedItemsDisplay();
    }

    function updateSelectedItemsDisplay() {
        const selectedCategoriesDiv = document.getElementById('selectedCategories');
        const selectedProductsDiv = document.getElementById('selectedProducts');

        // Categories
        if (selectedCategories.length > 0) {
            selectedCategoriesDiv.innerHTML = selectedCategories.map(id => {
                const card = document.querySelector(`[data-category-id="${id}"]`);
                const name = card.querySelector('h6').textContent;
                return `<span class="badge bg-success me-2 mb-2">${name}</span>`;
            }).join('');
        } else {
            selectedCategoriesDiv.innerHTML = '<p class="text-muted">No categories selected</p>';
        }

        // Products
        if (selectedProducts.length > 0) {
            selectedProductsDiv.innerHTML = selectedProducts.map(id => {
                const card = document.querySelector(`[data-product-id="${id}"]`);
                const name = card.querySelector('h6').textContent;
                return `<span class="badge bg-success me-2 mb-2">${name}</span>`;
            }).join('');
        } else {
            selectedProductsDiv.innerHTML = '<p class="text-muted">No products selected</p>';
        }
    }

    // Form submission
    document.getElementById('homepageSettingsForm').addEventListener('submit', function(e) {
        if (selectedCategories.length === 0 && selectedProducts.length === 0) {
            e.preventDefault();
            alert('Please select at least one category or product for the homepage.');
            return;
        }
    });
});
</script>
@endsection