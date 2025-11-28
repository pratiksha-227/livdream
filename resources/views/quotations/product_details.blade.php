
@extends($layout)

@section('content')

<div class="d-flex flex-column flex-xl-row gap-4 custom-flex-lg">
    <!-- Left Section -->
    <div class="w-100 w-lg-50" style="width:50%;">
        <div class="d-flex flex-column align-items-center">
            @if($product->images->isNotEmpty() && $product->images->first()->image_path)
                <img id="productimg" src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name ?? 'Product Image' }}" class="rounded shadow-sm hover-lift" style="max-width:300px; max-height:300px; width:auto; height:auto;">
            @else
                <img id="productimg" src="{{ asset('images/default.png') }}" alt="Default Image" class="rounded shadow-sm hover-lift" style="max-width:300px; max-height:300px; width:auto; height:auto;">
            @endif
            @php
                $colorVariations = $product->variations()->where('variation_type', 'color')->get();
                // Remove duplicates based on variation_value
                $colorVariations = $colorVariations->unique('variation_value');
                $selectedZoneId = request('zone');
                // Initial price should not consider variations until user selects one
                $zonePriceForSelectedZone = $selectedZoneId ? optional($product->zonePrices->firstWhere('zone_id', (int)$selectedZoneId))->price : null;
                $initialPrice = $zonePriceForSelectedZone ?? ($product->selling_price ?? 0);
                // Build safe variations payload for JS
                $variationsData = $colorVariations->map(function($v){
                    return [
                        'value' => $v->variation_value,
                        'base_price' => $v->variation_price ?? null,
                        'zone_prices' => $v->zonePrices->map(function($zp){
                            return [ 'zone_id' => (int)$zp->zone_id, 'price' => (float)$zp->price ];
                        })->values()->toArray()
                    ];
                })->values()->toArray();
            @endphp
            @if($colorVariations->isNotEmpty())
                <div class="mt-3">
                    <!-- <strong>Available Colors:</strong> -->
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        @foreach($colorVariations as $variation)
                            <span class="badge bg-light text-dark border color-badge" 
                                  style="cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px;"
                                  data-color="{{ $variation->variation_value }}">
                                <span style="display:inline-block; width:18px; height:18px; border-radius:50%; border:1px solid #ccc; background: {{ $variation->variation_value }};"></span>
                                {{ $variation->variation_value }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
            <button class="btn btn-outline-primary mt-3 hover-lift" onclick="toggleSampleImages()">
                <i class="fas fa-images me-2"></i>View Sample Image
            </button>
            
            <div id="sampleImagesContainer" class="mt-3 text-center">
                @if($product->sampleImages && $product->sampleImages->isNotEmpty())
                    @foreach($product->sampleImages as $sample)
                        @if($sample->image_path)
                            <img src="{{ asset('storage/' . $sample->image_path) }}" 
                                alt="Sample Image" 
                                class="rounded shadow-sm hover-lift" 
                                style="max-width:300px; max-height:300px; width:auto; height:auto; margin-bottom: 10px;">
                        @endif
                    @endforeach
                @else
                    <p class="text-muted">No sample images available</p>
                @endif
            </div> 

            <button class="btn btn-outline-info mt-3 hover-lift" onclick="toggleApplicationArea()">
                <i class="fas fa-map-marker-alt me-2"></i>Show Application Area
            </button>

            <div id="applicationAreaContainer" class="mt-3">
                <div class="card card-body p-3">
                    @php
                        $applicationAreaNames = [];
                        if ($product->application_area !== null && $product->application_area !== '' && !is_array($product->application_area)) {
                            $applicationAreaIds = json_decode($product->application_area, true);
                            if (is_array($applicationAreaIds)) {
                                foreach ($applicationAreaIds as $areaId) {
                                    $area = $application_areas->firstWhere('id', $areaId);
                                    if ($area) {
                                        $applicationAreaNames[] = $area->name;
                                    }
                                }
                            }
                        }
                        $applicationAreaDisplay = !empty($applicationAreaNames) ? implode(', ', $applicationAreaNames) : '--';
                    @endphp
                    
                    <div class="application-info">
                        <h6 class="text-primary mb-3">Application Area</h6>
                        <div class="alert alert-info">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <strong>Installation Area:</strong> {{ $applicationAreaDisplay }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm hover-lift p-4 mt-3" style="width:50%">
            <h5 class="text-primary mb-3">Product Details</h5>
            <div class="d-flex justify-content-between mb-2">
                <strong>Product Code:</strong> 
                <span id="productid" class="text-muted">{{ $product->product_code ?? '--' }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <strong>Size:</strong> 
                <span id="productSize" class="text-muted">
                    @if($product->length && $product->width)
                        {{ $product->length }}{{ $product->unit ?? 'm' }} X {{ $product->width }}{{ $product->unit ?? 'm' }}
                    @else
                        --
                    @endif
                </span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <strong>Warranty:</strong> 
                <span id="warranty" class="text-muted">
                    @if($product->warranty_period)
                        {{ $product->warranty_period }} {{ $product->warranty_type ?? 'Years' }}
                    @else
                        --
                    @endif
                </span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <strong>Price:</strong> 
                <div class="text-end">
                    <span id="price" class="text-primary fw-bold">
                        ₹{{ number_format($initialPrice, 2) }} per unit
                    </span>
                    @if($selectedZoneId && $zonePriceForSelectedZone)
                        <div class="mt-1">
                            <small class="text-success">
                                <i class="fas fa-map-marker-alt me-1"></i>Zone #{{ $selectedZoneId }} Price
                            </small>
                        </div>
                    @endif
                </div>
            </div>
            
            
        </div>

       
    </div>

    <!-- Right Section -->
    <div class="card border-0 shadow-sm hover-lift w-100 w-lg-50 p-4" style="width:50%;">
        <div>
            <h5 class="text-primary mb-3">Calculate Area</h5>
            <div class="d-flex gap-3 justify-content-between">
                <div class="d-flex flex-column align-items-start w-100">
                    <label class="form-label fw-bold">Width (ft)</label>
                    <input type="number" id="widthInput" class="form-control" placeholder="00" min="0" step="0.01">
                </div>
                <div class="d-flex flex-column align-items-start w-100">
                    <label class="form-label fw-bold">Height (ft)</label>
                    <input type="number" id="heightInput" class="form-control" placeholder="00" min="0" step="0.01">
                </div>
            </div>
            <input type="number" id="totalAreaInput" class="form-control mt-3" placeholder="Total Area (sq.ft)" readonly>
        </div>
        
        <div class="card border-0 shadow-sm mt-4 mb-4 w-100">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Product</td>
                        <td id="productQuantity">0</td>
                        <td id="productAmount">₹0.00</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="adhesive-display">
                                <span id="selectedAdhesiveText" class="adhesive-text" style="cursor: pointer; color: #007bff; text-decoration: underline;" 
                                      data-bs-toggle="collapse" 
                                      data-bs-target="#adhesiveDropdown" 
                                      aria-expanded="false" 
                                      aria-controls="adhesiveDropdown">
                                    Select Adhesive <i class="fas fa-chevron-down ms-1"></i>
                                </span>
                                <div id="selectedAdhesiveInfo" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span id="selectedAdhesiveName" class="fw-bold"></span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary ms-2" 
                                                onclick="changeAdhesive()">
                                            <i class="fas fa-edit"></i> Change
                                        </button>
                                    </div>
                                    <small id="selectedAdhesiveCompany" class="text-muted"></small>
                                </div>
                            </div>
                            
                            <!-- Adhesive Dropdown -->
                            <div class="collapse mt-2" id="adhesiveDropdown">
                                <div class="card card-body p-2" style="max-height: 200px; overflow-y: auto;">
                                    @if($adhesives->isNotEmpty())
                                        <div class="mb-2">
                                            <input type="text" class="form-control form-control-sm" 
                                                   id="adhesiveSearch" 
                                                   placeholder="Search adhesives...">
                                        </div>
                                        <div class="adhesive-list">
                                            @foreach($adhesives as $adhesive)
                                                <div class="adhesive-item d-flex justify-content-between align-items-center p-2 border-bottom" 
                                                     data-adhesive-id="{{ $adhesive->id }}"
                                                     data-adhesive-name="{{ $adhesive->name }}"
                                                     data-adhesive-price="{{ $adhesive->selling_price }}"
                                                     data-adhesive-company="{{ $adhesive->company->name ?? 'Unknown' }}"
                                                     data-adhesive-unit="{{ $adhesive->quantity_unit ?? 'g' }}"
                                                     data-adhesive-quantity="{{ $adhesive->quantity ?? 0 }}">
                                                    <input type="checkbox" class="adhesive-checkbox me-2">
                                                    <div>
                                                        <strong>{{ $adhesive->name }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $adhesive->company->name ?? 'Unknown Company' }}</small>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="badge bg-primary">₹{{ number_format($adhesive->selling_price ?? 0, 2) }}</span>
                                                        <br>
                                                        <small class="text-muted">{{ $adhesive->quantity ?? 0 }} {{ $adhesive->quantity_unit ?? 'units' }}</small>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-3">
                                            <i class="fas fa-info-circle text-muted mb-2" style="font-size: 2rem;"></i>
                                            <p class="text-muted mb-0">No adhesives assigned to this product</p>
                                            <small class="text-muted">Please contact administrator to assign adhesives</small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td id="adhesiveQuantity">0</td>
                        <td id="adhesiveAmount">₹0.00</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- Adhesive breakdown section -->
        <div id="adhesiveBreakdown" class="mb-3" style="font-size: 0.95rem; color: #444;"></div>
        
        <!-- <div class="card border-0 shadow-sm p-4 mt-3 d-flex flex-column w-100 mb-4">
            <h5 class="text-primary mb-3">Transportation Details</h5>
           
            <div class="d-flex justify-content-between align-items-start mb-3">
                <label class="form-label fw-bold">Estimated Delivery Date</label>
                <span class="text-muted">
                    @if($product->estimate_delivery_duration)
                        {{ $product->estimate_delivery_duration }} {{ $product->estimate_delivery_type ?? '' }}
                    @else
                        --
                    @endif
                </span>
            </div>
        </div> -->
        
        <div class="card border-0 shadow-sm d-flex flex-column mt-3 w-100 p-4">
            <div class="form-check mb-3">
                <label class="form-check-label">
                    <input type="checkbox" class="form-check-input" id="includeGst" checked>
                    Include GST (On Product)
                </label>
                <span class="text-muted ms-2" id="gstDisplay">{{ intval($product->gst_percentage ?? 0) }}%</span>
            </div>
            
            <div class="d-flex justify-content-between align-items-center">
                <label class="form-label fw-bold mb-0">Total Cost</label>
                <span id="totalCost" class="text-primary fw-bold fs-5">₹0.00</span>
            </div>
        </div>
    </div>
</div>

<div style="display:flex;flex-direction:row;gap:40%;justify-content:center;align-items:center;margin-top:2%;margin-bottom:2%">
    <a href="{{ route('quotations.product_list') }}" class="btn btn-primary " style="width:15%">Back</a>
     <form id="addToCartForm" action="{{ route('quotations.add_to_cart') }}" method="POST" style="display:inline; width:15%">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="product_quantity" id="cartProductQuantity" value="1">
        <input type="hidden" name="adhesives" id="cartAdhesives" value="">
        <button type="button" class="btn btn-primary w-100" onclick="handleAddToCart()">Add to Cart</button>
    </form>
</div>

<script>
    // Function to check if user is authenticated
    function isUserAuthenticated() {
        // Check if we have the authentication status from server-side (both web and client guards)
        const serverAuthStatus = {{ (auth()->check() || auth()->guard('client')->check()) ? 'true' : 'false' }};
        // Also check if we updated it after login
        return window.userAuthenticated !== undefined ? window.userAuthenticated : serverAuthStatus;
    }
    
    // Initialize authentication status (both web and client guards)
    window.userAuthenticated = {{ (auth()->check() || auth()->guard('client')->check()) ? 'true' : 'false' }};
    
    // Handle Add to Cart button click
    function handleAddToCart() {
        if (isUserAuthenticated()) {
            // User is authenticated, submit the form directly
            document.getElementById('addToCartForm').submit();
        } else {
            // User is not authenticated, show login modal
            showClientLoginModal();
        }
    }
    
    // Product data for calculations
    window.productData = window.productData || {
        price: {{ $initialPrice ?? 0 }},
        gst: {{ $product->gst_percentage ?? 0 }},
        adhesivePrice: 0 // You can set this from your adhesive data
    };
    window.baselinePrice = window.baselinePrice || productData.price; // baseline derived from product zone price or selling price

    // Conversion function: converts value from given unit to feet
    function convertToFeet(value, unit) {
        switch (unit) {
            case 'mm':
                return value / 304.8; // 1 ft = 304.8 mm
            case 'cm':
                return value / 30.48; // 1 ft = 30.48 cm
            case 'inch':
                return value / 12; // 1 ft = 12 inch
            case 'm':
                return value * 3.28084; // 1 m = 3.28084 ft
            case 'ft':
            default:
                return value; // already in feet
        }
    }

    // Get product size and unit from blade (convert to ft)
    const productUnit = "{{ $product->unit ?? 'ft' }}";
    const rawProductLength = {{ $product->length ?? 1 }};
    const rawProductWidth = {{ $product->width ?? 1 }};
    const productLength = convertToFeet(rawProductLength, productUnit);
    const productWidth = convertToFeet(rawProductWidth, productUnit);
    const productUnitArea = productLength * productWidth; // area covered by one product (in sq.ft)

    function toggleSampleImages() {
        const container = document.getElementById('sampleImagesContainer');
        
        if (container.style.display === 'none') {
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
        }
    }

    function toggleApplicationArea() {
        const container = document.getElementById('applicationAreaContainer');
        
        if (container.style.display === 'none') {
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
        }
    }

    function downloadImage() {
        const link = document.createElement('a');
        link.href = document.getElementById('productimg').src;
        link.download = 'product_image.png';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    // Area calculation functionality
    function calculateArea() {
        const width = parseFloat(document.getElementById('widthInput').value) || 0;
        const height = parseFloat(document.getElementById('heightInput').value) || 0;
        const totalArea = width * height;
        
        document.getElementById('totalAreaInput').value = totalArea.toFixed(2);
        
        // Calculate quantities and amounts
        calculateQuantitiesAndAmounts(totalArea);
    }

    function calculateQuantitiesAndAmounts(area) {
        // Calculate product quantity based on product size (length x width)
        const productQuantity = productUnitArea > 0 ? Math.ceil(area / productUnitArea) : 0;
        const productAmount = productQuantity * productData.price;
        
        // Calculate adhesive quantity (assuming 0.5 units per sq ft, adjust as needed)
        const adhesiveQuantity = Math.ceil(area * 0.5);
        const adhesiveAmount = adhesiveQuantity * productData.adhesivePrice;
        
        // Update table
        document.getElementById('productQuantity').textContent = productQuantity;
        document.getElementById('productAmount').textContent = `₹${productAmount.toFixed(2)}`;
        document.getElementById('adhesiveQuantity').textContent = adhesiveQuantity;
        document.getElementById('adhesiveAmount').textContent = `₹${adhesiveAmount.toFixed(2)}`;
        
        // Calculate total cost
        calculateTotalCost(productAmount, adhesiveAmount);
    }

    function calculateTotalCost(productAmount, adhesiveAmount) {
        const gstPercent = parseInt({{ intval($product->gst_percentage ?? 0) }});
        const includeGst = document.getElementById('includeGst').checked;

        let gstAmount = 0;
        let subtotal = productAmount + adhesiveAmount;
        let totalCost = subtotal;

        if (includeGst && gstPercent > 0) {
            gstAmount = subtotal * (gstPercent / 100);
            totalCost = subtotal + gstAmount;
        }

        // Update GST display
        let gstDisplay = gstPercent > 0 ? `${gstPercent}% (₹${gstAmount.toFixed(2)})` : '0%';
        document.getElementById('gstDisplay').textContent = gstDisplay;

        // Update total cost display
        document.getElementById('totalCost').textContent = `₹${totalCost.toFixed(2)}`;
    }

    // Conversion function: converts adhesive units to grams (base unit)
    function convertAdhesiveToGrams(value, unit) {
        switch (unit) {
            case 'kg': return value * 1000;
            case 'g': return value;
            case 'l': return value * 1000; // adjust if needed
            case 'ml': return value; // adjust if needed
            default: return value;
        }
    }

    let selectedAdhesives = [];

    function updateSelectedAdhesives(adhesiveId, checked, adhesiveData) {
        if (checked) {
            selectedAdhesives.push(adhesiveData);
        } else {
            selectedAdhesives = selectedAdhesives.filter(a => a.id !== adhesiveId);
        }
        recalculateAdhesiveTotals();
    }

    function recalculateAdhesiveTotals() {
        let totalAdhesiveAmount = 0;
        let totalAdhesiveUnits = 0;
        const area = parseFloat(document.getElementById('totalAreaInput').value) || 0;
        let adhesiveDetails = [];
        selectedAdhesives.forEach(adhesive => {
            // Calculate total adhesive needed in kg (0.5 kg per sq.ft)
            const totalAdhesiveNeeded = area * 0.5; // 0.5 kg per sq.ft
            let unitSize = parseFloat(adhesive.quantity); // e.g., 60
            let unit = adhesive.unit;
            // Convert unitSize to kg if needed
            switch (unit) {
                case 'g':
                    unitSize = unitSize / 1000; // g to kg
                    break;
                case 'ml':
                    unitSize = unitSize / 1000; // ml to l, assuming 1l=1kg for water-based
                    break;
                case 'l':
                    // assuming 1l = 1kg for water-based adhesives
                    break;
                case 'kg':
                default:
                    // already in kg
                    break;
            }
            const unitsNeeded = unitSize > 0 ? Math.ceil(totalAdhesiveNeeded / unitSize) : 0;
            const price = parseFloat(adhesive.price);
            totalAdhesiveAmount += unitsNeeded * price;
            totalAdhesiveUnits += unitsNeeded;
            const totalPrice = unitsNeeded * price;
            adhesiveDetails.push(`${adhesive.name} (${unitSize}${unit}): <b>${unitsNeeded}</b> unit(s) × ₹${price.toLocaleString()} = <b>₹${totalPrice.toLocaleString()}</b>`);
        });
        document.getElementById('adhesiveQuantity').textContent = totalAdhesiveUnits;
        document.getElementById('adhesiveAmount').textContent = `₹${totalAdhesiveAmount.toFixed(2)}`;
        // Show breakdown in the UI
        document.getElementById('adhesiveBreakdown').innerHTML = adhesiveDetails.length ? '<b>Adhesive Calculation:</b><br>' + adhesiveDetails.join('<br>') : '';
        // Update total cost as well
        const productAmount = parseFloat(document.getElementById('productAmount').textContent.replace('₹','')) || 0;
        calculateTotalCost(productAmount, totalAdhesiveAmount);
    }

    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        
        // Ensure product image is visible on page load
        const productImg = document.getElementById('productimg');
        if (productImg) {
            productImg.style.setProperty('opacity', '1', 'important');
            productImg.style.setProperty('visibility', 'visible', 'important');
            productImg.style.setProperty('display', 'block', 'important');
            productImg.style.setProperty('position', 'relative', 'important');
            productImg.style.setProperty('background', 'white', 'important');
            console.log('Product image visibility and positioning ensured on page load');
        }
        
        // Initially hide sample images and application area containers
        const sampleImagesContainer = document.getElementById('sampleImagesContainer');
        const applicationAreaContainer = document.getElementById('applicationAreaContainer');
        if (sampleImagesContainer) {
            sampleImagesContainer.style.display = 'none';
        }
        if (applicationAreaContainer) {
            applicationAreaContainer.style.display = 'none';
        }
        
        const widthInput = document.getElementById('widthInput');
        const heightInput = document.getElementById('heightInput');
        const includeGst = document.getElementById('includeGst');
        const adhesiveSearch = document.getElementById('adhesiveSearch');
        
        widthInput.addEventListener('input', calculateArea);
        heightInput.addEventListener('input', calculateArea);
        includeGst.addEventListener('change', function() {
            const area = parseFloat(document.getElementById('totalAreaInput').value) || 0;
            if (area > 0) {
                const productQuantity = Math.ceil(area);
                const productAmount = productQuantity * productData.price;
                const adhesiveQuantity = Math.ceil(area * 0.5);
                const adhesiveAmount = adhesiveQuantity * productData.adhesivePrice;
                calculateTotalCost(productAmount, adhesiveAmount);
            }
        });

        // Adhesive search functionality
        if (adhesiveSearch) {
            adhesiveSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const adhesiveItems = document.querySelectorAll('.adhesive-item');
                
                adhesiveItems.forEach(item => {
                    const name = item.getAttribute('data-adhesive-name').toLowerCase();
                    const company = item.getAttribute('data-adhesive-company').toLowerCase();
                    
                    if (name.includes(searchTerm) || company.includes(searchTerm)) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }

        // Update adhesive selection functionality for checkboxes
        const adhesiveItems = document.querySelectorAll('.adhesive-item');
        if (adhesiveItems.length > 0) {
            adhesiveItems.forEach(item => {
                const checkbox = item.querySelector('input[type="checkbox"]');
                if (checkbox) {
                    checkbox.addEventListener('change', function() {
                        const adhesiveData = {
                            id: item.getAttribute('data-adhesive-id'),
                            name: item.getAttribute('data-adhesive-name'),
                            price: item.getAttribute('data-adhesive-price'),
                            company: item.getAttribute('data-adhesive-company'),
                            unit: item.getAttribute('data-adhesive-unit'),
                            quantity: item.getAttribute('data-adhesive-quantity')
                        };
                        updateSelectedAdhesives(adhesiveData.id, this.checked, adhesiveData);
                    });
                }
            });
        }

        // Function to change adhesive selection
        window.changeAdhesive = function() {
            // Show the "Select Adhesive" text and hide selected adhesive info
            document.getElementById('selectedAdhesiveText').style.display = 'inline';
            document.getElementById('selectedAdhesiveInfo').style.display = 'none';
            
            // Reset adhesive price
            productData.adhesivePrice = 0;
            
            // Reset adhesive quantities and amounts
            document.getElementById('adhesiveQuantity').textContent = '0';
            document.getElementById('adhesiveAmount').textContent = '₹0.00';
            
            // Remove selection from all adhesive items
            document.querySelectorAll('.adhesive-item').forEach(i => {
                i.classList.remove('bg-light', 'border-primary');
                i.classList.add('border-bottom');
            });
            
            // Recalculate total if area is set
            const area = parseFloat(document.getElementById('totalAreaInput').value) || 0;
            if (area > 0) {
                const productQuantity = Math.ceil(area);
                const productAmount = productQuantity * productData.price;
                calculateTotalCost(productAmount, 0);
            }
        };

        // Auto-select default option if available
        const defaultBadge = document.querySelector('[data-color="default"]');
        if (defaultBadge) {
            // Auto-select default to show original image
            selectColor('default');
        }

        const addToCartForm = document.getElementById('addToCartForm');
        if (addToCartForm) {
            addToCartForm.addEventListener('submit', function(e) {
                // Set product quantity and adhesives before submission
                const productQuantity = document.getElementById('productQuantity').textContent || '1';
                document.getElementById('cartProductQuantity').value = productQuantity;
                const adhesivesArr = selectedAdhesives.map(adhesive => {
                    const area = parseFloat(document.getElementById('totalAreaInput').value) || 0;
                    const totalAdhesiveNeeded = area * 0.5;
                    let unitSize = parseFloat(adhesive.quantity);
                    let unit = adhesive.unit;
                    switch (unit) {
                        case 'g': unitSize = unitSize / 1000; break;
                        case 'ml': unitSize = unitSize / 1000; break;
                        case 'l': break;
                        case 'kg': default: break;
                    }
                    const unitsNeeded = unitSize > 0 ? Math.ceil(totalAdhesiveNeeded / unitSize) : 0;
                    return { id: adhesive.id, units: unitsNeeded };
                });
                document.getElementById('cartAdhesives').value = JSON.stringify(adhesivesArr);
            });
        }
    });

    // Color selection functionality
    let currentColor = null; // Track current color selection
    
    // Debug function to track currentColor changes
    function setCurrentColor(newColor) {
        console.log('Setting currentColor from', currentColor, 'to', newColor);
        currentColor = newColor;
    }
    
    // Test function for debugging - call from console: testImageLoad()
    window.testImageLoad = function() {
        const productImg = document.getElementById('productimg');
        // console.log('Testing image load...');
        // console.log('Current image element:', productImg);
        // console.log('Current src:', productImg.src);
        // console.log('Current opacity:', productImg.style.opacity);
        // console.log('Current display:', productImg.style.display);
        // console.log('Current visibility:', productImg.style.visibility);
        
        // Try to make it visible
        productImg.style.opacity = '1';
        productImg.style.display = 'block';
        productImg.style.visibility = 'visible';
        productImg.style.setProperty('opacity', '1', 'important');
        
        // console.log('After changes:');
        // console.log('- opacity:', productImg.style.opacity);
        // console.log('- display:', productImg.style.display);
        // console.log('- visibility:', productImg.style.visibility);
        // console.log('- offsetWidth:', productImg.offsetWidth);
        // console.log('- offsetHeight:', productImg.offsetHeight);
        
        // Check parent elements
        let parent = productImg.parentElement;
        let level = 0;
        while (parent && level < 5) {
            console.log(`Parent level ${level}:`, parent);
            console.log(`- display:`, window.getComputedStyle(parent).display);
            console.log(`- visibility:`, window.getComputedStyle(parent).visibility);
            console.log(`- opacity:`, window.getComputedStyle(parent).opacity);
            console.log(`- position:`, window.getComputedStyle(parent).position);
            console.log(`- z-index:`, window.getComputedStyle(parent).zIndex);
            parent = parent.parentElement;
            level++;
        }
    };
    
    // Test function to check variation images
    window.testVariationImage = function(color) {
        console.log('Testing variation image for color:', color);
        const productId = {{ $product->id }};
        const apiUrl = `/api/products/${productId}/variation-image/${encodeURIComponent(color)}`;
        console.log('API URL:', apiUrl);
        
        fetch(apiUrl)
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('API Response:', data);
                if (data.success && data.image_path) {
                    console.log('Image path received:', data.image_path);
                    // Test setting the image
                    const productImg = document.getElementById('productimg');
                    productImg.src = data.image_path;
                    console.log('Image src set to:', productImg.src);
                    
                    // Force visibility
                    productImg.style.setProperty('opacity', '1', 'important');
                    productImg.style.setProperty('visibility', 'visible', 'important');
                    productImg.style.setProperty('display', 'block', 'important');
                    console.log('Image visibility forced');
                } else {
                    console.log('No image found or API error:', data.message);
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
            });
    };
    
    // // Comprehensive debug function
    // window.debugImageVisibility = function() {
    //     const productImg = document.getElementById('productimg');
    //     console.log('=== IMAGE VISIBILITY DEBUG ===');
    //     console.log('Image element:', productImg);
    //     console.log('Image src:', productImg.src);
    //     console.log('Image complete:', productImg.complete);
    //     console.log('Image naturalWidth:', productImg.naturalWidth);
    //     console.log('Image naturalHeight:', productImg.naturalHeight);
    //     console.log('Computed styles:');
    //     console.log('- opacity:', window.getComputedStyle(productImg).opacity);
    //     console.log('- visibility:', window.getComputedStyle(productImg).visibility);
    //     console.log('- display:', window.getComputedStyle(productImg).display);
    //     console.log('- position:', window.getComputedStyle(productImg).position);
    //     console.log('- z-index:', window.getComputedStyle(productImg).zIndex);
    //     console.log('Inline styles:');
    //     console.log('- opacity:', productImg.style.opacity);
    //     console.log('- visibility:', productImg.style.visibility);
    //     console.log('- display:', productImg.style.display);
    //     console.log('Bounding rect:', productImg.getBoundingClientRect());
    //     console.log('Parent element:', productImg.parentElement);
    //     console.log('Parent computed styles:');
    //     console.log('- display:', window.getComputedStyle(productImg.parentElement).display);
    //     console.log('- visibility:', window.getComputedStyle(productImg.parentElement).visibility);
    //     console.log('- opacity:', window.getComputedStyle(productImg.parentElement).opacity);
    //     console.log('=== END DEBUG ===');
    // };
    
    // Simple function to manually set variation image
    window.setVariationImage = function(imageUrl) {
        const productImg = document.getElementById('productimg');
        console.log('Manually setting variation image to:', imageUrl);
        
        // Force visibility first
        productImg.style.setProperty('opacity', '1', 'important');
        productImg.style.setProperty('visibility', 'visible', 'important');
        productImg.style.setProperty('display', 'block', 'important');
        productImg.style.setProperty('position', 'relative', 'important');
        productImg.style.setProperty('background', 'white', 'important');
        
        // Set the image source
        productImg.src = imageUrl;
        
        console.log('Variation image set successfully');
    };
    
    // Nuclear option - completely replace the image element
    window.replaceImageElement = function(imageUrl) {
        const productImg = document.getElementById('productimg');
        const parent = productImg.parentElement;
        
        console.log('Replacing image element with:', imageUrl);
        
        // Create new image element
        const newImg = document.createElement('img');
        newImg.id = 'productimg';
        newImg.className = productImg.className;
        newImg.alt = productImg.alt;
        newImg.src = imageUrl;
        
        // Set styles
        newImg.style.cssText = `
            max-width: 300px !important;
            max-height: 300px !important;
            width: auto !important;
            height: auto !important;
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            position: relative !important;
            background: white !important;
        `;
        
        // Replace the old image
        parent.replaceChild(newImg, productImg);
        
        console.log('Image element replaced successfully');
    };
    
    // Force image visibility function
    window.forceImageVisible = function() {
        const productImg = document.getElementById('productimg');
        console.log('Forcing image visibility...');
        
        // Remove all inline styles that might be hiding it
        productImg.removeAttribute('style');
        
        // Set basic visible styles with maximum priority
        // productImg.style.cssText = `
        //     max-width: 300px !important;
        //     max-height: 300px !important;
        //     width: auto !important;
        //     height: auto !important;
        //     display: block !important;
        //     // visibility: visible !important;
        //     // opacity: 1 !important;
        //     position: relative !important;
        //     z-index: 100 !important;
        //     background: white !important;
        //     border: 2px solid red !important;
        // `;
        
        // Force a reflow
        productImg.offsetHeight;
        
        console.log('Image forced visible. Check if it appears now.');
        console.log('Final state:', {
            src: productImg.src,
            opacity: productImg.style.opacity,
            display: productImg.style.display,
            visibility: productImg.style.visibility,
            position: productImg.style.position,
            zIndex: productImg.style.zIndex,
            offsetWidth: productImg.offsetWidth,
            offsetHeight: productImg.offsetHeight,
            boundingRect: productImg.getBoundingClientRect()
        });
    };
    
    // Simple opacity fix function
    window.fixImageOpacity = function() {
        const productImg = document.getElementById('productimg');
        console.log('Fixing image opacity...');
        console.log('Current opacity:', productImg.style.opacity);
        productImg.style.setProperty('opacity', '1', 'important');
        console.log('Opacity set to 1 with important flag');
        console.log('New opacity:', productImg.style.opacity);
    };
    
    document.addEventListener('DOMContentLoaded', function() {
        const colorBadges = document.querySelectorAll('.color-badge');
        
        // Add click event listeners
        colorBadges.forEach((badge, index) => {
            badge.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Find the badge element (in case clicked on inner span)
                let badgeElement = e.target;
                while (badgeElement && !badgeElement.classList.contains('color-badge')) {
                    badgeElement = badgeElement.parentElement;
                }
                
                const color = badgeElement ? badgeElement.getAttribute('data-color') : null;
                console.log('Badge clicked:', e.target);
                console.log('Badge element found:', badgeElement);
                console.log('Badge data-color attribute:', color);
                selectColor(color);
            });
        });
    });

    // Alternative approach without "Default" badge:
    // Just use toggle functionality - click same color twice to return to original
    // Remove the "Default" badge from HTML and this will work automatically

    function selectColor(color) {
        console.log('selectColor called with:', color);
        console.log('Current color:', currentColor);
        console.log('Call stack:', new Error().stack);
        
        // Check for invalid color
        if (!color || color === 'null' || color === 'undefined') {
            console.log('Invalid color provided, ignoring');
            return;
        }
        
        // Prevent multiple rapid clicks
        if (window.colorSelectionInProgress) {
            console.log('Color selection already in progress, ignoring click');
            return;
        }
        
        // If clicking the same color that's already selected, return to original
        if (currentColor === color) {
            console.log('Same color clicked, showing original image');
            showOriginalImage();
            return;
        }
        
        // If selecting "default", show original image
        if (color === 'default') {
            console.log('Default color selected, showing original image');
            showOriginalImage();
            return;
        }
        
        // Set flag to prevent multiple simultaneous selections
        window.colorSelectionInProgress = true;
        
        // Update visual selection
        document.querySelectorAll('.color-badge').forEach(badge => {
            badge.classList.remove('bg-primary', 'text-white');
            badge.classList.add('bg-light', 'text-dark');
        });
        
        // Highlight selected color
        const selectedBadge = document.querySelector(`[data-color="${color}"]`);
        console.log('Selected badge found:', selectedBadge);
        if (selectedBadge) {
            selectedBadge.classList.remove('bg-light', 'text-dark');
            selectedBadge.classList.add('bg-primary', 'text-white');
        }
        
        setCurrentColor(color); // Track current selection
        console.log('Updated current color to:', currentColor);
        
        // Fetch and update product image
        console.log('Fetching variation image for color:', color);
        fetchVariationImage(color);

        // Update price based on selected variation & zone
        console.log('Updating price for variation:', color);
        updatePriceForSelectedVariation(color);
        
        // Reset flag after a short delay
        setTimeout(() => {
            window.colorSelectionInProgress = false;
        }, 100);
    }

    function updatePriceForSelectedVariation(color) {
        // Embed minimal variation pricing data for JS
        const variations = @json($variationsData);

        const selectedZoneId = {{ json_encode((int)request('zone')) }} || null;
        const v = variations.find(x => String(x.value).toLowerCase() === String(color).toLowerCase());
        if (!v) return;

        let newPrice = null;
        if (selectedZoneId && Array.isArray(v.zone_prices)) {
            const zp = v.zone_prices.find(p => parseInt(p.zone_id) === selectedZoneId);
            if (zp && Number(zp.price) > 0) newPrice = Number(zp.price);
        }
        if (newPrice === null) {
            if (v.base_price != null && Number(v.base_price) > 0) {
                newPrice = Number(v.base_price);
            } else {
                newPrice = Number(window.baselinePrice);
            }
        }

        productData.price = newPrice;
        const priceEl = document.getElementById('price');
        if (priceEl) priceEl.textContent = `₹${newPrice.toFixed(2)} per unit`;

        const area = parseFloat(document.getElementById('totalAreaInput').value) || 0;
        if (area > 0) calculateQuantitiesAndAmounts(area);
    }

    function showOriginalImage() {
        // Reset color selection
        document.querySelectorAll('.color-badge').forEach(badge => {
            badge.classList.remove('bg-primary', 'text-white');
            badge.classList.add('bg-light', 'text-dark');
        });
        
        setCurrentColor(null); // Reset current selection
        
        // Show original product image
        const productImg = document.getElementById('productimg');
        const originalImagePath = @if($product->images->isNotEmpty() && $product->images->first()->image_path)
            "{{ asset('storage/' . $product->images->first()->image_path) }}"
        @else
            "{{ asset('images/default.png') }}"
        @endif;
        
        // Show loading state
        productImg.style.opacity = '0.5';
        
        // Clear any existing event listeners
        productImg.onload = null;
        productImg.onerror = null;
        
        // Update image
        productImg.src = originalImagePath;
        productImg.alt = "{{ $product->name ?? 'Product Image' }}";
        
        // Add error handling for image loading
        productImg.onload = function() {
            this.style.setProperty('opacity', '1', 'important');
            this.style.setProperty('visibility', 'visible', 'important');
            this.style.setProperty('display', 'block', 'important');
            this.style.opacity = '1';
            this.style.visibility = 'visible';
            this.style.display = 'block';
            console.log('Original image loaded and made visible');
        };
        
        productImg.onerror = function() {
            this.src = "{{ asset('images/default.png') }}";
            this.style.opacity = '1';
        };
        
        // If image is already loaded (cached), restore opacity immediately
        if (productImg.complete && productImg.naturalWidth > 0) {
            productImg.style.opacity = '1';
        }

        // When reverting to original, revert price to baseline (product zone price or selling price)
        productData.price = Number(window.baselinePrice);
        const priceEl = document.getElementById('price');
        if (priceEl) priceEl.textContent = `₹${Number(window.baselinePrice).toFixed(2)} per unit`;
        const area = parseFloat(document.getElementById('totalAreaInput').value) || 0;
        if (area > 0) calculateQuantitiesAndAmounts(area);
    }

    function fetchVariationImage(color) {
        const productId = {{ $product->id }};
        const productImg = document.getElementById('productimg');
        const apiUrl = `/api/products/${productId}/variation-image/${encodeURIComponent(color)}`;
        
        console.log('Fetching variation image for color:', color);
        console.log('API URL:', apiUrl);
        console.log('Product image element found:', productImg);
        
        if (!productImg) {
            console.error('Product image element not found!');
            return;
        }
        
        // Check current state of the image element
        console.log('Image element current state:');
        console.log('- src:', productImg.src);
        console.log('- alt:', productImg.alt);
        console.log('- className:', productImg.className);
        console.log('- style.opacity:', productImg.style.opacity);
        console.log('- style.display:', productImg.style.display);
        console.log('- style.visibility:', productImg.style.visibility);
        console.log('- offsetWidth:', productImg.offsetWidth);
        console.log('- offsetHeight:', productImg.offsetHeight);
        console.log('- getBoundingClientRect():', productImg.getBoundingClientRect());
        
        // Show loading state
        productImg.style.opacity = '0.5';
        console.log('Set loading opacity to 0.5');
        
        // Use AbortController to cancel previous requests
        if (window.currentImageRequest) {
            window.currentImageRequest.abort();
        }
        
        const controller = new AbortController();
        window.currentImageRequest = controller;
        
        fetch(apiUrl, { signal: controller.signal })
            .then(response => {
                console.log('API response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('API response data:', data);
                if (data.success && data.image_path) {
                    console.log('Setting image src to:', data.image_path);
                    console.log('Product image element:', productImg);
                    console.log('Current image src before change:', productImg.src);
                    
                    // Clear any existing event listeners first
                    productImg.onload = null;
                    productImg.onerror = null;
                    
                    // Add new event listeners BEFORE setting src
                    productImg.onload = function() {
                        console.log('Image loaded successfully:', data.image_path);
                        // Force visibility with multiple methods
                        this.style.setProperty('opacity', '1', 'important');
                        this.style.setProperty('visibility', 'visible', 'important');
                        this.style.setProperty('display', 'block', 'important');
                        this.style.setProperty('position', 'relative', 'important');
                        this.style.setProperty('background', 'white', 'important');
                        this.style.opacity = '1';
                        this.style.visibility = 'visible';
                        this.style.display = 'block';
                        this.style.position = 'relative';
                        this.style.background = 'white';
                        console.log('Image visibility and positioning forced after load');
                    };
                    
                    productImg.onerror = function() {
                        console.error('Image failed to load:', data.image_path);
                        // Fallback to default image
                        this.src = "{{ asset('images/default.png') }}";
                        this.style.opacity = '1';
                    };
                    
                    // Set the image source AFTER setting event listeners
                    productImg.src = data.image_path;
                    productImg.alt = `{{ $product->name }} - ${color}`;
                    
                    console.log('New image src after change:', productImg.src);
                    
                    // Force immediate visibility regardless of load state
                    productImg.style.setProperty('opacity', '1', 'important');
                    productImg.style.setProperty('visibility', 'visible', 'important');
                    productImg.style.setProperty('display', 'block', 'important');
                    productImg.style.setProperty('position', 'relative', 'important');
                    productImg.style.setProperty('background', 'white', 'important');
                    
                    // If image is already loaded (cached), restore opacity immediately
                    if (productImg.complete && productImg.naturalWidth > 0) {
                        console.log('Image already loaded (cached), restoring opacity immediately');
                        productImg.style.setProperty('opacity', '1', 'important');
                        productImg.style.setProperty('visibility', 'visible', 'important');
                        productImg.style.setProperty('display', 'block', 'important');
                        productImg.style.setProperty('position', 'relative', 'important');
                        productImg.style.setProperty('background', 'white', 'important');
                    }
                    
                    // Force visibility after a short delay to ensure image is processed
                    setTimeout(() => {
                        console.log('Forcing image visibility after delay');
                        productImg.style.setProperty('opacity', '1', 'important');
                        productImg.style.setProperty('visibility', 'visible', 'important');
                        productImg.style.setProperty('display', 'block', 'important');
                        productImg.style.setProperty('position', 'relative', 'important');
                        productImg.style.setProperty('background', 'white', 'important');
                    }, 50);
                } else {
                    console.log('API returned success: false or no image_path, message:', data.message);
                    // Restore opacity even on failure
                    productImg.style.opacity = '1';
                }
            })
            .catch(error => {
                if (error.name !== 'AbortError') {
                    console.error('API fetch error:', error);
                    // Restore opacity on error
                    productImg.style.opacity = '1';
                }
            })
            .finally(() => {
                // Fallback: ensure opacity is restored even if onload doesn't fire
                setTimeout(() => {
                    if (productImg.style.opacity === '0.5') {
                        console.log('Fallback: restoring opacity from 0.5 to 1');
                        productImg.style.setProperty('opacity', '1', 'important');
                        productImg.style.setProperty('visibility', 'visible', 'important');
                        productImg.style.setProperty('display', 'block', 'important');
                        productImg.style.setProperty('position', 'relative', 'important');
                        productImg.style.setProperty('background', 'white', 'important');
                    }
                }, 200);
                
                // Additional fallback after longer delay
                setTimeout(() => {
                    console.log('Final fallback: forcing image visibility');
                    productImg.style.setProperty('opacity', '1', 'important');
                    productImg.style.setProperty('visibility', 'visible', 'important');
                    productImg.style.setProperty('display', 'block', 'important');
                    productImg.style.setProperty('position', 'relative', 'important');
                    productImg.style.setProperty('background', 'white', 'important');
                }, 500);
                
                window.currentImageRequest = null;
                console.log('Image loading completed');
            });
    }

    // Add CSS animations for toast
    const style = document.createElement('style');
    style.textContent = `
        // .color-badge {
        //     transition: all 0.3s ease !important;
        //     border: 2px solid #dee2e6 !important;
        // }
        
        .color-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-color: #007bff !important;
        }
        
        .color-badge.bg-primary {
            border-color: #007bff !important;
            box-shadow: 0 2px 4px rgba(0,123,255,0.3);
        }
        
        #productimg {
            transition: opacity 0.3s ease;
            opacity: 1 !important;
            visibility: visible !important;
            display: block !important;
            max-width: 300px !important;
            max-height: 300px !important;
            width: auto !important;
            height: auto !important;
            position: relative !important;
            background: white !important;
        }
        
        .btn-outline-secondary:hover {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }
        
        .btn-outline-secondary {
            transition: all 0.3s ease;
        }
        
        .adhesive-item {
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .adhesive-item:hover {
            background-color: #f8f9fa;
            transform: translateX(2px);
        }
        
        .adhesive-item.bg-light {
            background-color: #e3f2fd !important;
            border-color: #2196f3 !important;
        }
        
        #adhesiveDropdown {
            z-index: 1000;
        }
        
        .adhesive-list {
            max-height: 150px;
            overflow-y: auto;
        }
        
        .adhesive-list::-webkit-scrollbar {
            width: 6px;
        }
        
        .adhesive-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        .adhesive-list::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .adhesive-list::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        .adhesive-display {
            transition: all 0.3s ease;
        }
        
        #selectedAdhesiveInfo {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 8px 12px;
            margin-top: 4px;
        }
        
        #selectedAdhesiveInfo .btn-sm {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
        
        .adhesive-text:hover {
            color: #0056b3 !important;
        }
    `;
    document.head.appendChild(style);

    // Application Area Function
    function showApplicationArea() {
        @php
            // Safely convert all fields to strings to prevent htmlspecialchars errors
            $productName = is_array($product->name) ? 'Product Name Error' : ($product->name ?? 'Unknown Product');
            $applicationArea = $product->application_area ?? '--';
            $applicationArea = (is_array($applicationArea) || empty($applicationArea) || is_null($applicationArea)) ? '--' : $applicationArea;
            $categoryName = $product->category && !is_array($product->category->name) ? $product->category->name : '--';
        @endphp
        
        const productName = "{{ $productName }}"; 
        const productId = document.getElementById('productid').innerText || "Unknown ID";
        const installationAreaId = "{{ $applicationArea }}";
        const serviceType = "{{ $categoryName }}";

        const message = `📌 This ${productName}/${productId} is used for installation area (${installationAreaId}) on wall (${serviceType}).`;
        
        const popup = document.createElement('div');
        popup.style.position = 'fixed';
        popup.style.top = '0';
        popup.style.left = '0';
        popup.style.width = '100%';
        popup.style.height = '100%';
        popup.style.backgroundColor = 'rgba(0, 0, 0, 0.5)';
        popup.style.display = 'flex';
        popup.style.justifyContent = 'center';
        popup.style.alignItems = 'center';
        popup.style.zIndex = '9999';

        const popupBox = document.createElement('div');
        popupBox.style.backgroundColor = '#fff';
        popupBox.style.padding = '35px';
        popupBox.style.borderRadius = '10px';
        popupBox.style.boxShadow = '0 0 20px rgba(0, 0, 0, 0.2)';
        popupBox.style.width = '90%';
        popupBox.style.maxWidth = '600px';
        popupBox.style.height = "20%";
        popupBox.style.textAlign = 'center';
        popupBox.style.position = 'relative';

        popupBox.innerHTML = `
            <span style="position:absolute; top:10px; right:20px; cursor:pointer; font-size:20px;" onclick="this.parentElement.parentElement.remove()">
                <i class="fa-solid fa-xmark"></i>
            </span>
            <p style="margin: 0; font-size: 16px; text-align: center;">${message}</p>
        `;

        popup.appendChild(popupBox);
        document.body.appendChild(popup);

        popup.addEventListener('click', function(e) {
            if (e.target === popup) {
                popup.remove();
            }
        });
    }
</script>






    <!-- Client Phone Login Modal -->
    <div class="modal fade" id="clientLoginModal" tabindex="-1" aria-labelledby="clientLoginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="clientLoginModalLabel">
                        <i class="fas fa-user-circle me-2 text-primary"></i>Sign In / Register
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-2">
                    <form id="clientPhoneLoginForm">
                        @csrf
                        <div class="mb-3">
                            <label for="clientPhone" class="form-label">
                                <i class="fas fa-phone me-1"></i>Phone Number <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="clientPhone" name="phone" 
                                   placeholder="Enter your phone number" required maxlength="20">
                            <div class="invalid-feedback" id="clientPhoneError"></div>
                        </div>
                        <div class="mb-3">
                            <label for="clientName" class="form-label">
                                <i class="fas fa-user me-1"></i>Name <span class="text-muted">(Optional)</span>
                            </label>
                            <input type="text" class="form-control" id="clientName" name="name" 
                                   placeholder="Enter your name (defaults to 'walkin')" maxlength="255">
                        </div>
                        <div class="">
                            <button type="submit" class="btn btn-primary" id="submitClientLogin">
                                <i class="fas fa-sign-in-alt me-2"></i>Continue
                            </button>
                        </div>
                    </form>
                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            New customers will be automatically registered
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Client Phone Login Modal Functions
        function showClientLoginModal() {
            const modal = new bootstrap.Modal(document.getElementById('clientLoginModal'));
            modal.show();
        }


        // Handle client phone login form submission
        let isSubmitting = false;
        
        document.addEventListener('DOMContentLoaded', function() {
            const clientLoginForm = document.getElementById('clientPhoneLoginForm');
            if (clientLoginForm) {
                clientLoginForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    // Prevent multiple submissions
                    if (isSubmitting) {
                        console.log('Form already submitting, ignoring...');
                        return;
                    }
                    
                    isSubmitting = true;
                    
                    const submitBtn = document.getElementById('submitClientLogin');
                    const originalBtnText = submitBtn.innerHTML;
                    
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
                    
                    const phone = document.getElementById('clientPhone').value.trim();
                    const name = document.getElementById('clientName').value.trim() || 'walkin';
                    
                    // Clear previous errors
                    document.getElementById('clientPhone').classList.remove('is-invalid');
                    document.getElementById('clientPhoneError').textContent = '';
                    
                    // Basic phone validation
                    if (!phone || phone.length < 10) {
                        document.getElementById('clientPhone').classList.add('is-invalid');
                        document.getElementById('clientPhoneError').textContent = 'Please enter a valid phone number';
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnText;
                        isSubmitting = false;
                        return;
                    }
                    
                    // Get CSRF token from the existing form
                    let csrfToken = document.querySelector('input[name="_token"]')?.value;
                    if (!csrfToken) {
                        // Try to get from meta tag as fallback
                        csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    }
                    if (!csrfToken) {
                        showToast('CSRF token not found. Please refresh the page.', 'error');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnText;
                        isSubmitting = false;
                        return;
                    }
                    
                    console.log('Using CSRF token:', csrfToken.substring(0, 10) + '...');
                    
                    // Create FormData for the request
                    const formData = new FormData();
                    formData.append('_token', csrfToken);
                    formData.append('phone', phone);
                    formData.append('name', name);
                    formData.append('redirect_to', 'cart');
                    formData.append('product_id', {{ $product->id }});
                    formData.append('product_quantity', document.getElementById('cartProductQuantity')?.value || 1);
                    formData.append('adhesives', document.getElementById('cartAdhesives')?.value || '');
                    
                    // Send AJAX request
                    fetch('{{ route("client.phone-login") }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'include',  // Include cookies in the request
                        body: formData
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (response.status === 419) {
                            throw new Error('CSRF token expired. Please refresh the page and try again.');
                        }
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        
                        // Check if response is a redirect (status 302)
                        if (response.redirected || response.url.includes('product_cart')) {
                            console.log('Login successful, redirecting to cart...');
                            showToast('Login successful! Product added to cart.', 'success');
                            bootstrap.Modal.getInstance(document.getElementById('clientLoginModal')).hide();
                            
                            // Update authentication status
                            window.userAuthenticated = true;
                            
                            // Follow the redirect
                            window.location.href = response.url || "{{ route('quotations.product_cart') }}";
                            return;
                        }
                        
                        // Handle JSON response for other cases
                        return response.json();
                    })
                    .then(data => {
                        if (data && data.success) {
                            console.log('Login response:', data);
                            showToast(data.message, 'success');
                            bootstrap.Modal.getInstance(document.getElementById('clientLoginModal')).hide();
                            
                            // Update authentication status
                            window.userAuthenticated = true;
                            
                            // Redirect to the URL provided in response
                            setTimeout(() => {
                                window.location.href = data.redirect || "{{ route('quotations.product_cart') }}";
                            }, 500);
                        } else if (data && !data.success) {
                            showToast(data.message || 'Authentication failed', 'error');
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnText;
                            isSubmitting = false;
                        }
                    })
                    .catch(error => {
                        console.error('Login error:', error);
                        showToast('An error occurred. Please try again. Error: ' + error.message, 'error');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnText;
                        isSubmitting = false;
                    });
                });
            }
        });

        // Toast notification function
        function showToast(message, type = 'info') {
            // Create toast element
            const toast = document.createElement('div');
            toast.className = `alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} alert-dismissible fade show position-fixed`;
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            
            document.body.appendChild(toast);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 5000);
        }
    </script>

@endsection

