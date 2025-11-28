@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="d-flex flex-row justify-content-between align-items-center mb-4">
        <h2 class="text-primary fw-bold mb-0">
            View Product
            @if($product->is_ecommerce)
                <span class="badge bg-success" style="font-size: 0.9rem;">
                    <i class="fas fa-shopping-cart me-1"></i>Ecommerce
                </span>
            @else
                <span class="badge bg-info" style="font-size: 0.9rem;">
                    <i class="fas fa-briefcase me-1"></i>Service
                </span>
            @endif
        </h2>
        <div>
            <a href="{{ route('products.show') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
        </div>
    </div>
    <div class="row g-4">
        <!-- Left Column -->
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 1rem;">
                <div class="card-body p-4">
                    <h5 class="text-primary fw-bold mb-4">Product Details</h5>
                    <!-- Product Image Preview -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Product Image</label>
                        <div class="mt-3">
                            @if($product->images->isNotEmpty() && $product->images->first()->image_path)
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" class="img-thumbnail" style="max-width:200px;max-height:200px;">
                            @else
                                <img src="{{ asset('images/default.png') }}" class="img-thumbnail" style="max-width:200px;max-height:200px;">
                            @endif
                        </div>
                    </div>
                    <!-- Company -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Company</label>
                        <p class="form-control-plaintext">{{ $product->company->name ?? '--' }}</p>
                    </div>
                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Category</label>
                        <p class="form-control-plaintext">{{ $product->category->name ?? '--' }}</p>
                    </div>
                    <!-- PDF Name -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">PDF Name</label>
                        <p class="form-control-plaintext">{{ $product->pdf_name ?? '--' }}</p>
                    </div>
                    <!-- Product Name -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Product Name</label>
                        <p class="form-control-plaintext">{{ $product->name }}</p>
                    </div>
                    <!-- Product Code -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Product Code</label>
                        <p class="form-control-plaintext">{{ $product->product_code ?? '--' }}</p>
                    </div>
                    <!-- Application Areas -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Application Areas</label>
                        <div>
                            @php
                                $selectedApplicationAreas = [];
                                if(isset($product->application_area)) {
                                    if (is_array($product->application_area)) {
                                        $selectedApplicationAreas = $product->application_area;
                                    } elseif (is_string($product->application_area) && $product->application_area !== '') {
                                        $selectedApplicationAreas = json_decode($product->application_area, true) ?? [];
                                    }
                                }
                            @endphp
                            @foreach($selectedApplicationAreas as $areaId)
                                @php
                                    $area = $application_areas->firstWhere('id', $areaId);
                                @endphp
                                @if($area)
                                    <span class="badge bg-primary me-1 mb-1">{{ $area->name }}</span>
                                @endif
                            @endforeach
                            @if(empty($selectedApplicationAreas))
                                <span class="text-muted">--</span>
                            @endif
                        </div>
                    </div>
                    <!-- Product Size -->
                    <h6 class="text-primary fw-bold mt-4 mb-3">Product Size</h6>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label">Length</label>
                            <p class="form-control-plaintext">{{ $product->length ?? '0' }}</p>
                        </div>
                        <div class="col-4">
                            <label class="form-label">Width</label>
                            <p class="form-control-plaintext">{{ $product->width ?? '0' }}</p>
                        </div>
                        <div class="col-4">
                            <label class="form-label">Thickness</label>
                            <p class="form-control-plaintext">{{ $product->thickness ?? '0' }}</p>
                        </div>
                    </div>
                    <!-- Unit and Parameters -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Unit</label>
                            <p class="form-control-plaintext">{{ $product->unit ?? '--' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Additional Parameters</label>
                            @if(isset($product->other_parameters))
                                @php
                                    $customParams = is_string($product->other_parameters) ? json_decode($product->other_parameters, true) : $product->other_parameters;
                                @endphp
                                @if(!empty($customParams))
                                    @foreach($customParams as $param)
                                        <p class="form-control-plaintext"><strong>{{ $param['name'] ?? $param['key'] ?? '' }}:</strong> {{ $param['value'] ?? $param['val'] ?? '' }}</p>
                                    @endforeach
                                @else
                                    <p class="form-control-plaintext">--</p>
                                @endif
                            @else
                                <p class="form-control-plaintext">--</p>
                            @endif
                        </div>
                    </div>
                    <!-- Product Variations Table -->
                    @if($product->variations->isNotEmpty())
                    <div class="mb-3">
                            <h6 class="text-primary fw-bold mb-3">Product Variations</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>Variation Type</th>
                                            <th>Value</th>
                                            <th>Image</th>
                                            <th>Price</th>
                                            <th>Zone Pricing</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($product->variations as $variation)
                                            <tr>
                                                <td>{{ $variation->variation_type }}</td>
                                                <td>{{ $variation->variation_value }}</td>
                                                <td>
                                                    @if($variation->image_path)
                                                        <img src="{{ asset('storage/' . $variation->image_path) }}" class="img-thumbnail" style="height: 60px; width: 60px; object-fit: cover;" alt="Variation Image">
                            @else
                                                        <span class="text-muted">No image</span>
                            @endif
                                                </td>
                                                <td>{{ number_format($variation->variation_price ?? 0, 2) }}</td>
                                                <td>
                                                    @if($variation->zonePrices && $variation->zonePrices->isNotEmpty())
                                                        @foreach($variation->zonePrices as $vz)
                                                            <div>{{ optional($vz->zone)->zones ?? ('Zone #' . $vz->zone_id) }}: {{ number_format($vz->price, 2) }}</div>
                                                        @endforeach
                                                    @else
                                                        <span class="text-muted">--</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <!-- Right Column -->
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="m-3">
                    <label class="form-label fw-bold">Adhesives</label>
                    <div>
                        @php
                            $selectedAdhesives = [];
                            $missingAdhesives = [];
                            
                            if (isset($product->adhesive_id)) {
                                if (is_array($product->adhesive_id)) {
                                    if (count($product->adhesive_id) === 1 && is_string($product->adhesive_id[0]) && str_contains($product->adhesive_id[0], ',')) {
                                        $selectedAdhesives = array_map('trim', explode(',', $product->adhesive_id[0]));
                                    } else {
                                        $selectedAdhesives = $product->adhesive_id;
                                    }
                                } elseif (is_string($product->adhesive_id) && $product->adhesive_id !== '') {
                                    // Try to decode JSON first
                                    $jsonDecoded = json_decode($product->adhesive_id, true);
                                    if (json_last_error() === JSON_ERROR_NONE && is_array($jsonDecoded)) {
                                        // If it's a JSON array, use the first element if it's a string
                                        if (count($jsonDecoded) === 1 && is_string($jsonDecoded[0])) {
                                            $selectedAdhesives = array_map('trim', explode(',', $jsonDecoded[0]));
                                        } else {
                                            $selectedAdhesives = $jsonDecoded;
                                        }
                                    } else {
                                        // Fallback to comma-separated string
                                        $selectedAdhesives = array_map('trim', explode(',', $product->adhesive_id));
                                    }
                                }
                            }
                            
                            // Filter out non-existent adhesives
                            $validAdhesives = [];
                            foreach($selectedAdhesives as $adhesiveId) {
                                $adhesive = $adhesives->firstWhere('id', (int)$adhesiveId);
                                if($adhesive) {
                                    $validAdhesives[] = $adhesiveId;
                                } else {
                                    $missingAdhesives[] = $adhesiveId;
                                }
                            }
                        @endphp
                        @foreach($validAdhesives as $adhesiveId)
                            @php
                                $adhesive = $adhesives->firstWhere('id', (int)$adhesiveId);
                            @endphp
                            @if($adhesive)
                                <span class="badge bg-primary me-1 mb-1">{{ $adhesive->name }}</span>
                            @endif
                        @endforeach
                        @if(empty($validAdhesives))
                            <span class="text-muted">--</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card shadow-sm mb-4">
                <div class="m-3">
                    <label class="form-label fw-bold">GST Applied (%)</label>
                    <p class="form-control-plaintext">{{ $product->gst_percentage ?? '0' }}%</p>
                </div>
            </div>
            <!-- Warranty -->
            <div class="card shadow-sm mb-4">
                <div class="m-3">
                    <label class="form-label fw-bold">Warranty Period</label>
                    <p class="form-control-plaintext">
                        @if($product->warranty_period)
                            {{ $product->warranty_period }} {{ $product->warranty_type }}
                                                @else
                            No Warranty
                                                @endif
                    </p>
                </div>
            </div>
            @if($product->clearance_price)
                <div class="card shadow-sm mb-4">
                    <div class="m-3">
                        <label class="form-label fw-bold text-warning">Clearance Price</label>
                        <p class="form-control-plaintext">
                            <span class="text-decoration-line-through text-muted me-2">
                                ₹{{ number_format($product->selling_price, 2) }}
                            </span>
                            <span class="badge bg-warning text-dark">
                                ₹{{ number_format($product->clearance_price, 2) }}
                            </span>
                        </p>
                    </div>
                </div>
            @endif
            <!-- Purchase, Selling, Discount Price -->
            <div class="card shadow-sm mb-4">
                <div class="m-3">
                    <h6 class="text-primary fw-bold mb-3">
                        <i class="fas fa-rupee-sign me-2"></i>Pricing Information
                        @if($product->is_ecommerce)
                            <span class="badge bg-success ms-2">Online Store</span>
                        @endif
                    </h6>
                    
                    @if(!$product->is_ecommerce)
                        <!-- Service Product - Show Full Pricing Details -->
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Purchase Code</label>
                                <p class="form-control-plaintext">{{ $product->purchase_code ?? '--' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Purchase Cost</label>
                                <p class="form-control-plaintext">₹{{ number_format($product->purchase_cost ?? 0, 2) }}</p>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Display Code</label>
                                <p class="form-control-plaintext">{{ $product->display_code ?? '--' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Display Cost</label>
                                <p class="form-control-plaintext">₹{{ number_format($product->display_cost ?? 0, 2) }}</p>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Selling Price (Both Ecommerce & Service) -->
                    <div class="row g-2 mb-3">
                        @if(!$product->is_ecommerce)
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Selling Code</label>
                            <p class="form-control-plaintext">{{ $product->selling_code ?? '--' }}</p>
                        </div>
                        @endif
                        <div class="{{ $product->is_ecommerce ? 'col-md-12' : 'col-md-6' }}">
                            <label class="form-label fw-bold">
                                @if($product->is_ecommerce)
                                    <i class="fas fa-tag me-1"></i>Online Price
                                @else
                                    Selling Cost
                                @endif
                            </label>
                            <p class="form-control-plaintext">
                                <span class="fs-4 fw-bold text-success">₹{{ number_format($product->selling_price ?? 0, 2) }}</span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Discount Price -->
                    @if($product->discount_price && $product->discount_price > 0)
                    <div class="row g-2">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">
                                <i class="fas fa-percentage me-1"></i>Discount Price
                            </label>
                            <p class="form-control-plaintext">
                                <span class="fs-5 fw-bold text-danger">₹{{ number_format($product->discount_price ?? 0, 2) }}</span>
                                @if($product->selling_price > 0)
                                    <span class="badge bg-danger ms-2">
                                        Save {{ number_format((($product->selling_price - $product->discount_price) / $product->selling_price) * 100, 0) }}%
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
                          <!-- Zone Pricing -->
            <div class="card shadow-sm mb-4">
                <div class="m-3">
                    <label class="text-primary fw-bold d-block mb-2">Zone-Wise Pricing</label>
                        @if($product->zonePrices->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Zone</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($product->zonePrices as $zonePrice)
                                            <tr>
                                                <td>{{ $zonePrice->zone->zones }}</td>
                                                <td>₹{{ number_format($zonePrice->selling_price, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="form-control-plaintext">No zone prices set</p>
                        @endif
                    </div>
            </div>
            <!-- Stock Status -->
            <div class="card shadow-sm mb-4">
                <div class="m-3">
                    <label class="text-primary form-label fw-bold d-block mb-2">Stock Status</label>
                    <div>
                        @if($product->stock_available)
                            <span class="badge bg-success">Stock Available</span>
                        @elseif($product->out_of_stock)
                            <span class="badge bg-danger">Out of Stock</span>
                        @elseif($product->back_order)
                            <span class="badge bg-warning text-dark">Back Order</span>
                            @else
                            <span class="badge bg-secondary">No Stock Status</span>
                            @endif
                    </div>
                </div>
            </div>
          
            <!-- GST -->
        
            
            

            <!-- Sample Images Section -->
            <div class="card shadow-sm mb-4">
                <div class="m-3">
                    <h5 class="text-primary mb-4"><i class="fas fa-images me-2"></i>Sample Images</h5>
                    @if($product->sampleImages->isNotEmpty())
                        <div class="row g-3">
                            @foreach($product->sampleImages as $sample)
                                <div class="col-md-4">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body p-2">
                                            @if($sample->image_path)
                                                <img src="{{ asset('storage/' . $sample->image_path) }}" 
                                                     alt="Sample Image" 
                                                     class="img-fluid rounded cursor-pointer"
                                                     style="width: 100%; height: 300px; object-fit: contain; cursor: pointer;"
                                                     data-bs-toggle="modal" 
                                                     data-bs-target="#imageModal{{ $sample->id }}">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center bg-white rounded" 
                                                     style="width: 100%; height: 300px;">
                                                    <i class="fas fa-image text-muted fa-2x"></i>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <!-- Modal for each image -->
                                <div class="modal fade" id="imageModal{{ $sample->id }}" tabindex="-1" aria-labelledby="imageModalLabel{{ $sample->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel{{ $sample->id }}">Sample Image</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('storage/' . $sample->image_path) }}" 
                                                     alt="Sample Image" 
                                                     class="img-fluid"
                                                     style="max-height: 80vh;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-images text-muted fa-3x mb-3"></i>
                            <p class="text-muted mb-0">No sample images available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 