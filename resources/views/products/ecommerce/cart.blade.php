@php
    $layout = (auth()->check() && auth()->user()->usertype == 3)
        ? 'layouts.customer-nav'
        : 'layouts.nav';
@endphp
@extends($layout)

@section('content')
<style>
:root {
    --primary-color: #2c5530;
    --secondary-color: #ff6b35;
    --accent-blue: #007bff;
    --light-gray: #f8f9fa;
    --white: #ffffff;
    --shadow: 0 4px 15px rgba(0,0,0,0.08);
    --shadow-hover: 0 12px 30px rgba(0,0,0,0.15);
}

.cart-container {
    background: #ffffff;
    min-height: 100vh;
    padding: 2rem 0;
}

.cart-header {
    background: transparent;
    border-radius: 0;
    padding: 1rem 0;
    margin-bottom: 2rem;
    box-shadow: none;
    border: none;
}

.cart-header h1 {
    color: #333333;
    font-weight: 600;
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.cart-header p {
    color: #666666;
    font-size: 1rem;
    margin-bottom: 0;
}

.cart-item {
    background: var(--white);
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.cart-item:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.cart-image {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.product-info h6 {
    color: #333333;
    font-weight: 500;
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
}

.zone-badge {
    background: #f8f9fa;
    color: #666666;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 400;
    display: inline-block;
    margin-top: 0.5rem;
    border: 1px solid #e9ecef;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.quantity-btn {
    width: 30px;
    height: 30px;
    border-radius: 4px;
    border: 1px solid #ddd;
    background: var(--white);
    color: #666;
    font-weight: 500;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    cursor: pointer;
}

.quantity-btn:hover {
    background: #f8f9fa;
    border-color: #999;
}

.quantity-input {
    width: 50px;
    text-align: center;
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 0.25rem;
    font-weight: 500;
    color: #333;
    background: var(--white);
}

.quantity-input:focus {
    border-color: #007bff;
    outline: none;
}

.price-display {
    text-align: right;
}

.price-display .price {
    color: #333333;
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 0.25rem;
}

.price-display .total {
    color: #666666;
    font-weight: 500;
    font-size: 0.9rem;
}

.action-buttons {
    display: flex;
    gap: 0.75rem;
    margin-top: 1rem;
}

.btn-modern {
    border-radius: 4px;
    padding: 0.5rem 1rem;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.2s ease;
    border: 1px solid #ddd;
    background: var(--white);
    color: #666;
}

.btn-update {
    background: #007bff;
    color: white;
    border-color: #007bff;
}

.btn-update:hover {
    background: #0056b3;
    border-color: #0056b3;
    color: white;
}

.btn-remove {
    background: #dc3545;
    color: white;
    border-color: #dc3545;
}

.btn-remove:hover {
    background: #c82333;
    border-color: #c82333;
    color: white;
}

.summary-card {
    background: var(--white);
    border-radius: 8px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
    position: sticky;
    top: 2rem;
}

.summary-card h5 {
    color: #333333;
    font-weight: 600;
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #e9ecef;
}

.summary-row:last-child {
    border-bottom: none;
    font-weight: 600;
    font-size: 1.1rem;
    color: #333333;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid #e9ecef;
}

.summary-label {
    color: #666666;
    font-weight: 400;
}

.summary-value {
    color: #333333;
    font-weight: 500;
}

.btn-checkout {
    background: #333333;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    font-size: 1rem;
    width: 100%;
    margin-bottom: 0.75rem;
    transition: all 0.2s ease;
}

.btn-checkout:hover {
    background: #555555;
    color: white;
}

.btn-clear {
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 0.5rem 1rem;
    font-weight: 500;
    width: 100%;
    transition: all 0.2s ease;
}

.btn-clear:hover {
    background: #c82333;
    color: white;
}

.empty-cart {
    text-align: center;
    padding: 3rem 2rem;
    background: var(--white);
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
}

.empty-cart i {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 1.5rem;
}

.empty-cart h3 {
    color: #333333;
    font-weight: 600;
    margin-bottom: 1rem;
}

.empty-cart p {
    color: #666666;
    font-size: 1rem;
    margin-bottom: 1.5rem;
}

.btn-continue {
    background: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    margin: 0.25rem;
    transition: all 0.2s ease;
}

.btn-continue:hover {
    background: #0056b3;
    color: white;
}

.btn-store {
    background: #333333;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    margin: 0.25rem;
    transition: all 0.2s ease;
}

.btn-store:hover {
    background: #555555;
    color: white;
}

/* Mobile First Responsive Design */

/* Extra Small devices (phones, 576px and down) */
@media (max-width: 575.98px) {
    .cart-container {
        padding: 0.5rem 0;
    }
    
    .cart-header {
        padding: 0.5rem 0;
        margin-bottom: 1rem;
        text-align: center;
    }
    
    .cart-header h1 {
        font-size: 1.5rem;
        margin-bottom: 0.25rem;
    }
    
    .cart-header p {
        font-size: 0.9rem;
    }
    
    .cart-header .col-12.col-md-4 {
        margin-top: 1rem;
    }
    
    .cart-header .d-flex {
        flex-direction: column !important;
        gap: 0.5rem !important;
    }
    
    .btn-continue, .btn-store {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
        margin: 0;
        width: 100%;
        max-width: 200px;
        margin: 0 auto;
    }
    
    .cart-item {
        padding: 1rem;
        margin-bottom: 0.75rem;
    }
    
    .cart-item .row {
        flex-direction: column;
        text-align: center;
    }
    
    .cart-item .col-md-3,
    .cart-item .col-md-4,
    .cart-item .col-md-2,
    .cart-item .col-md-3 {
        margin-bottom: 1rem;
    }
    
    .cart-image {
        width: 80px;
        height: 80px;
        margin: 0 auto;
    }
    
    .product-info {
        text-align: center;
    }
    
    .product-info h6 {
        font-size: 1rem;
    }
    
    .zone-badge {
        font-size: 0.75rem;
        padding: 0.2rem 0.4rem;
    }
    
    .quantity-controls {
        justify-content: center;
        margin: 0.5rem 0;
    }
    
    .quantity-btn {
        width: 28px;
        height: 28px;
        font-size: 0.9rem;
    }
    
    .quantity-input {
        width: 45px;
        font-size: 0.9rem;
    }
    
    .price-display {
        text-align: center;
    }
    
    .price-display .price {
        font-size: 1rem;
    }
    
    .price-display .total {
        font-size: 0.85rem;
    }
    
    .action-buttons {
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .btn-modern {
        padding: 0.4rem 0.8rem;
        font-size: 0.85rem;
    }
    
    .summary-card {
        padding: 1rem;
        position: relative;
        top: 0;
        margin-top: 1.5rem;
    }
    
    .summary-card h5 {
        font-size: 1rem;
        text-align: center;
    }
    
    .summary-row {
        padding: 0.5rem 0;
        font-size: 0.9rem;
    }
    
    .summary-row:last-child {
        font-size: 1rem;
    }
    
    .btn-checkout {
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
    }
    
    .btn-clear {
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
    }
    
    .empty-cart {
        padding: 2rem 1rem;
    }
    
    .empty-cart i {
        font-size: 3rem;
    }
    
    .empty-cart h3 {
        font-size: 1.2rem;
    }
    
    .empty-cart p {
        font-size: 0.9rem;
    }
}

/* Small devices (landscape phones, 576px and up) */
@media (min-width: 576px) and (max-width: 767.98px) {
    .cart-container {
        padding: 1rem 0;
    }
    
    .cart-header {
        padding: 1rem 0;
        margin-bottom: 1.5rem;
    }
    
    .cart-header h1 {
        font-size: 1.75rem;
    }
    
    .cart-item {
        padding: 1.25rem;
        margin-bottom: 1rem;
    }
    
    .cart-image {
        width: 90px;
        height: 90px;
    }
    
    .summary-card {
        padding: 1.25rem;
        position: relative;
        top: 0;
        margin-top: 1.5rem;
    }
    
    .cart-header .d-flex {
        flex-direction: row !important;
        gap: 0.75rem !important;
    }
    
    .btn-continue, .btn-store {
        padding: 0.6rem 1.25rem;
        width: auto;
        max-width: none;
    }
}

/* Medium devices (tablets, 768px and up) */
@media (min-width: 768px) and (max-width: 991.98px) {
    .cart-container {
        padding: 1.5rem 0;
    }
    
    .cart-header {
        padding: 1.5rem 0;
        margin-bottom: 2rem;
    }
    
    .cart-header h1 {
        font-size: 2rem;
    }
    
    .cart-item {
        padding: 1.5rem;
        margin-bottom: 1.25rem;
    }
    
    .cart-image {
        width: 100px;
        height: 100px;
    }
    
    .summary-card {
        padding: 1.5rem;
        position: sticky;
        top: 1rem;
    }
    
    .cart-header .d-flex {
        flex-direction: row !important;
        gap: 1rem !important;
    }
    
    .btn-continue, .btn-store {
        padding: 0.75rem 1.5rem;
        width: auto;
        max-width: none;
    }
}

/* Large devices (desktops, 992px and up) */
@media (min-width: 992px) and (max-width: 1199.98px) {
    .cart-container {
        padding: 2rem 0;
    }
    
    .cart-header {
        padding: 2rem 0;
        margin-bottom: 2rem;
    }
    
    .cart-header h1 {
        font-size: 2.25rem;
    }
    
    .cart-item {
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .cart-image {
        width: 110px;
        height: 110px;
    }
    
    .summary-card {
        padding: 2rem;
        position: sticky;
        top: 2rem;
    }
}

/* Extra large devices (large desktops, 1200px and up) */
@media (min-width: 1200px) {
    .cart-container {
        padding: 2rem 0;
    }
    
    .cart-header {
        padding: 2rem 0;
        margin-bottom: 2rem;
    }
    
    .cart-header h1 {
        font-size: 2.5rem;
    }
    
    .cart-item {
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .cart-image {
        width: 120px;
        height: 120px;
    }
    
    .summary-card {
        padding: 2rem;
        position: sticky;
        top: 2rem;
    }
}

/* Landscape orientation adjustments */
@media (orientation: landscape) and (max-height: 600px) {
    .cart-container {
        padding: 0.5rem 0;
    }
    
    .cart-header {
        padding: 0.5rem 0;
        margin-bottom: 1rem;
    }
    
    .cart-header h1 {
        font-size: 1.5rem;
    }
    
    .cart-item {
        padding: 0.75rem;
        margin-bottom: 0.5rem;
    }
    
    .summary-card {
        padding: 1rem;
    }
}

/* High DPI displays */
@media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
    .cart-image {
        image-rendering: -webkit-optimize-contrast;
        image-rendering: crisp-edges;
    }
}

/* Print styles */
@media print {
    .cart-container {
        background: white !important;
        padding: 0 !important;
    }
    
    .cart-header .col-md-4,
    .action-buttons,
    .btn-checkout,
    .btn-clear {
        display: none !important;
    }
    
    .cart-item {
        break-inside: avoid;
        box-shadow: none !important;
        border: 1px solid #000 !important;
    }
    
    .summary-card {
        position: static !important;
        box-shadow: none !important;
        border: 1px solid #000 !important;
    }
}
</style>

<div class="cart-container">
    <div class="container">
        <!-- Cart Header -->
        <div class="cart-header">
            <div class="row align-items-center">
                <div class="col-12 col-md-8">
                    <h1>
                        <i class="fas fa-shopping-cart me-3"></i>Shopping Cart
                    </h1>
                </div>
                <div class="col-12 col-md-4 text-md-end text-center mt-3 mt-md-0">
                    <div class="d-flex flex-column flex-md-row gap-2 justify-content-center justify-content-md-end">
                        <a href="{{ route('customer.dashboard') }}" class="btn-continue">
                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                    </a>
                        <a href="{{ route('common.ecommerce') }}" class="btn-store">
                            <i class="fas fa-store me-2"></i>Browse Store
                    </a>
                    </div>
            </div>
        </div>
    </div>

    @if(count($cart) > 0)
        <div class="row">
            <!-- Cart Items -->
            <div class="col-lg-8">
                    <div class="mb-4">
                        <h4 class="text-primary fw-bold mb-3">
                            <i class="fas fa-shopping-bag me-2"></i>Your Items ({{ count($cart) }})
                        </h4>
                    </div>
                    
                        @foreach($cart as $key => $item)
                        <div class="cart-item">
                                <div class="row align-items-center">
                                    <!-- Product Image -->
                                <div class="col-md-3">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['product_name'] }}" class="cart-image">
                                    </div>
                                    
                                    <!-- Product Details -->
                                    <div class="col-md-4">
                                    <div class="product-info">
                                        <h6>{{ $item['product_name'] }}</h6>
                                        @if(isset($item['variation_name']) && $item['variation_name'])
                                            <p class="text-muted small mb-2">Variation: {{ $item['variation_name'] }}</p>
                                        @endif
                                        <span class="zone-badge">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            {{ $zones->firstWhere('id', $item['zone_id'])->zones ?? 'Unknown Zone' }}
                                        </span>
                                    </div>
                                    </div>
                                    
                                <!-- Quantity Controls -->
                                    <div class="col-md-2">
                                    <label class="form-label small fw-bold text-muted">Quantity</label>
                                    <div class="quantity-controls">
                                        <button class="quantity-btn" onclick="updateQuantity('{{ $key }}', {{ $item['quantity'] - 1 }})">-</button>
                                        <input type="number" 
                                               class="quantity-input" 
                                               value="{{ $item['quantity'] }}" 
                                               min="1" 
                                               data-cart-key="{{ $key }}"
                                               onchange="updateQuantity('{{ $key }}', this.value)">
                                        <button class="quantity-btn" onclick="updateQuantity('{{ $key }}', {{ $item['quantity'] + 1 }})">+</button>
                                    </div>
                                </div>
                                
                                <!-- Price Display -->
                                <div class="col-md-3">
                                    <div class="price-display">
                                        <div class="price">₹{{ number_format($item['price'], 2) }}</div>
                                        <div class="total">Total: ₹{{ number_format($item['total'], 2) }}</div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="action-buttons">
                                <button class="btn-modern btn-update" onclick="updateCartItem('{{ $key }}')">
                                    <i class="fas fa-sync-alt me-2"></i>Update Item
                                </button>
                                <button class="btn-modern btn-remove" onclick="removeFromCart('{{ $key }}')">
                                    <i class="fas fa-trash me-2"></i>Remove Item
                                </button>
                                </div>
                            </div>
                        @endforeach
            </div>
            
            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="summary-card">
                        <h5>
                        <i class="fas fa-receipt me-2"></i>Order Summary
                    </h5>
                    
                        <div class="summary-row">
                            <span class="summary-label">Subtotal ({{ count($cart) }} items):</span>
                            <span class="summary-value">₹{{ number_format($total, 2) }}</span>
                    </div>
                    
                        
                        <div class="summary-row">
                            <span class="summary-label">Total:</span>
                            <span class="summary-value">₹{{ number_format($total, 2) }}</span>
                    </div>
                    
                        <button class="btn-checkout" onclick="proceedToCheckout()">
                            <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                        </button>
                        <button class="btn-clear" onclick="clearCart()">
                            <i class="fas fa-trash me-2"></i>Clear Cart
                        </button>
                </div>
            </div>
        </div>
    @else
        <!-- Empty Cart -->
        <div class="row justify-content-center">
                <div class="col-md-8">
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                        <h3>Your cart is empty</h3>
                        <p>Looks like you haven't added any items to your cart yet. Start shopping to fill it up!</p>
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <a href="{{ route('customer.dashboard') }}" class="btn-continue">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                            <a href="{{ route('common.ecommerce') }}" class="btn-store">
                                <i class="fas fa-store me-2"></i>Browse Store
                        </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        </div>
</div>

<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mb-0">Processing your request...</p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function updateQuantity(cartKey, quantity) {
    if (quantity < 1) {
        quantity = 1;
        document.querySelector(`input[data-cart-key="${cartKey}"]`).value = 1;
    }
}

function updateCartItem(cartKey) {
    const quantity = document.querySelector(`input[data-cart-key="${cartKey}"]`).value;
    
    showLoading();
    
    fetch('{{ route("ecommerce.update-cart") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            cart_key: cartKey,
            quantity: parseInt(quantity)
        })
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            location.reload();
        } else {
            showToast('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading();
        console.error('Error:', error);
        showToast('An error occurred while updating the cart.', 'error');
    });
}

function removeFromCart(cartKey) {
    if (!confirm('Are you sure you want to remove this item from your cart?')) {
        return;
    }
    
    showLoading();
    
    fetch('{{ route("ecommerce.remove-from-cart") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            cart_key: cartKey
        })
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            location.reload();
        } else {
            showToast('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading();
        console.error('Error:', error);
        showToast('An error occurred while removing the item.', 'error');
    });
}

function clearCart() {
    if (!confirm('Are you sure you want to clear your entire cart?')) {
        return;
    }
    
    showLoading();
    
    fetch('{{ route("ecommerce.clear-cart") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            location.reload();
        } else {
            showToast('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading();
        console.error('Error:', error);
        showToast('An error occurred while clearing the cart.', 'error');
    });
}

function proceedToCheckout() {
    showToast('Checkout functionality will be implemented soon!', 'info');
    // Here you would implement the actual checkout process
}

function showLoading() {
    const modal = new bootstrap.Modal(document.getElementById('loadingModal'));
    modal.show();
}

function hideLoading() {
    const modal = bootstrap.Modal.getInstance(document.getElementById('loadingModal'));
    if (modal) {
        modal.hide();
    }
}

function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
            ${message}
        </div>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
</script>
@endpush
