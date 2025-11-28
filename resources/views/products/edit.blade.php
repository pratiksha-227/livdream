@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="d-flex flex-row justify-content-between align-items-center mb-4">
        <h2 id="mainHeading" tabindex="-1" class="text-primary fw-bold mb-0 d-flex align-items-center justify-content-center" style="gap: 12px;">
            <a href="{{ route('products.show') }}" class="text-primary text-decoration-none d-flex align-items-center">
                <i class="fa-solid fa-arrow-left fa-2xl" style="color: #3a7cee;"></i>
            </a>
            <span>Edit Product</span>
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
        <!-- <div>
            <a href="{{ route('products.show') }}" class="btn btn-outline-primary">
               >Back to List
            </a>
        </div> -->
        <!-- Add this button where you want the "Product Clearance" action -->
        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#clearanceModal">
            Product Clearance
        </button>
    </div>
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productForm">
        @csrf
        @method('PUT')
        <input type="hidden" name="product_detail_id" value="{{ $product->id }}">
        <input type="hidden" name="clearance_price" id="hiddenClearancePrice" value="{{ $product->clearance_price ?? '' }}">
        <div class="row g-4">
            <!-- Left Column -->
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm border-0 h-100" style="border-radius: 1rem;">
                    <div class="card-body p-4">
                        <h5 class="text-primary fw-bold mb-3">Product Details</h5>
                        @if($product->is_ecommerce)
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-shopping-cart me-2"></i>
                                <strong>Ecommerce Product</strong> - This product is configured for online store sales with simplified pricing.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @else
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                <i class="fas fa-briefcase me-2"></i>
                                <strong>Service Product</strong> - This product includes detailed pricing codes and service-specific fields.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        <!-- Product Image Upload -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Product Image</label>
                            <div class="border border-2 border-primary rounded-3 text-center py-4" style="cursor:pointer; border-style: dashed !important;">
                                <input type="file" class="form-control d-none" id="productImage" name="product_image" accept="image/*" onchange="previewImage(event)">
                                <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                <p class="mb-1">Drag your file or <a href="#" onclick="document.getElementById('productImage').click(); return false;">browse</a></p>
                                <small class="text-muted">Max 10 MB files are allowed</small>
                                <div id="imagePreview" class="mt-3">
                                    @if($product->images->isNotEmpty() && $product->images->first()->image_path)
                                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" class="img-thumbnail" style="max-width:200px;max-height:200px;">
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- Company -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Company<span class="text-danger">*</span></label>
                            <select name="company_id" class="form-select" required>
                                <option value="" disabled>Select Company</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}" {{ $company->id == old('company_id', $product->company_id) ? 'selected' : '' }}>{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Category (Not Required for Ecommerce) -->
                        @if(!$product->is_ecommerce)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category<span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="" disabled>Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ $category->id == old('category_id', $product->category_id) ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Required for service products</small>
                        </div>
                        @else
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category</label>
                            <input type="text" class="form-control" value="{{ $product->category->name ?? '--' }}" disabled>
                            <small class="text-muted">Not required for ecommerce products</small>
                            <input type="hidden" name="category_id" value="{{ $product->category_id }}">
                        </div>
                        @endif
                        <!-- PDF Name (Service Products Only) -->
                        @if(!$product->is_ecommerce)
                        <div class="mb-3">
                            <label class="form-label fw-bold">PDF Name</label>
                            <input type="text" name="pdf_name" class="form-control" value="{{ old('pdf_name', $product->pdf_name) }}">
                            <small class="text-muted">Used for service documentation and catalogs</small>
                        </div>
                        @endif
                        <!-- Product Name -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Product Name<span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                        </div>
                        <!-- Product Code -->
                           <!-- Product Code -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Product Code</label>
                            <input type="text" name="product_code" class="form-control" value="{{old('product_code',$product->product_code)}}">
                        </div>
                      
                        <!-- Application Areas (Not Required for Ecommerce) -->
                        @if(!$product->is_ecommerce)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Application Areas</label>
                            <button type="button" class="btn btn-outline-primary w-100" id="openApplicationAreaModal">
                                Select Application Areas
                            </button>
                            <div id="selectedApplicationAreasList" class="mt-2">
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
                            </div>
                            <small class="text-muted">Required for service products</small>
                        </div>
                        @else
                        <div class="mb-3">
                            <label class="form-label fw-bold">Application Areas</label>
                            <div class="form-control bg-light" style="min-height: 38px;" disabled>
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
                                @if(!empty($selectedApplicationAreas))
                                    @foreach($selectedApplicationAreas as $areaId)
                                        @php
                                            $area = $application_areas->firstWhere('id', $areaId);
                                        @endphp
                                        @if($area)
                                            <span class="badge bg-secondary me-1 mb-1">{{ $area->name }}</span>
                                        @endif
                                    @endforeach
                                @else
                                    <span class="text-muted">Not required for ecommerce products</span>
                                @endif
                            </div>
                            <small class="text-muted">Not editable for ecommerce products</small>
                        </div>
                        @endif
                        <!-- Product Size -->
                        <h6 class="text-primary fw-bold mt-4 mb-3">Product Size</h6>
                        <div class="row g-2 mb-3">
                            <div class="col-4">
                                <label class="form-label">Length</label>
                                <input type="number" name="length" class="form-control" value="{{ old('length', $product->length ?? 0) }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label">Width</label>
                                <input type="number" name="width" class="form-control" value="{{ old('width', $product->width ?? 0) }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label">Thickness</label>
                                <input type="number" name="thickness" class="form-control" value="{{ old('thickness', $product->thickness ?? 0) }}">
                            </div>
                        </div>
                        <!-- Unit and Parameters -->
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Unit</label>
                                <select name="unit" class="form-select">
                                    @foreach(['ft'=>'Foot','m'=>'Meter','cm'=>'Centimeter','mm'=>'Millimeter','inch'=>'Inch'] as $code => $label)
                                        <option value="{{ $code }}" {{ $product->unit == $code ? 'selected' : '' }}>{{ $label }} ({{ $code }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Add Parameter</label>
                                <button type="button" id="custom-params-button" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-plus me-2"></i>Add Parameter
                                </button>
                                <div id="custom-params-container" class="mt-3">
                                    @if(isset($product->other_parameters))
                                        @php
                                            $customParams = is_string($product->other_parameters) ? json_decode($product->other_parameters, true) : $product->other_parameters;
                                        @endphp
                                        @if(!empty($customParams))
                                            @foreach($customParams as $param)
                                                <div class="row mb-2 align-items-center">
                                                    <div class="col-md-5">
                                                        <input type="text" name="param_names[]" class="form-control" placeholder="Parameter Name" value="{{ $param['name'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-5">
                                                        <input type="text" name="param_values[]" class="form-control" placeholder="Parameter Value" value="{{ $param['value'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="button" class="btn btn-danger btn-sm remove-param">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- Product Variation Header -->
                        <div class="row align-items-center mt-4 mb-3">
                            <div class="col">
                                <h6 class="text-primary fw-bold mb-0">Product Variations</h6>
                            </div>
                            <div class="col-auto">
                                <button type="button" class="btn btn-outline-primary" id="showVariationFormBtn">Add New Variation</button>
                            </div>
                        </div>

                        <!-- Existing Variations Table -->
                        @if($product->variations->isNotEmpty())
                            <div class="mb-3">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>Variation Type</th>
                                                <th>Value</th>
                                                <th>Image</th>
                                                <th>Price</th>
                                                <th>Zone Pricing</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($product->variations as $variation)
                                                <tr data-variation-id="{{ $variation->id }}">
                                                    <td>{{ $variation->variation_type }}</td>
                                                    <td>{{ $variation->variation_value }}</td>
                                                    <td>
                                                        @if($variation->image_path)
                                                            <img src="{{ asset('storage/' . $variation->image_path) }}" 
                                                                 class="img-thumbnail" 
                                                                 style="height: 60px; width: 60px; object-fit: cover;" 
                                                                 alt="Variation Image">
                                                        @else
                                                            <span class="text-muted">No image</span>
                                                        @endif
                                                    </td>
                                                    <td>₹{{ number_format($variation->variation_price ?? 0, 2) }}</td>
                                                    <td>
                                                        @if($variation->zonePrices && $variation->zonePrices->isNotEmpty())
                                                            @foreach($variation->zonePrices as $vz)
                                                                <div>{{ optional($vz->zone)->zones ?? ('Zone #' . $vz->zone_id) }}: ₹{{ number_format($vz->price, 2) }}</div>
                                                            @endforeach
                                                        @else
                                                            <span class="text-muted">--</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-primary edit-variation" 
                                                                data-variation-id="{{ $variation->id }}"
                                                                data-variation-type="{{ $variation->variation_type }}"
                                                                data-variation-value="{{ $variation->variation_value }}"
                                                                data-variation-price="{{ $variation->variation_price ?? 0 }}"
                                                                data-variation-zone-prices="{{ json_encode($variation->zonePrices->pluck('price', 'zone_id')) }}"
                                                                data-variation-image="{{ $variation->image_path }}">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-danger delete-variation" 
                                                                data-variation-id="{{ $variation->id }}">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif

                        <!-- Comprehensive Variation Pricing Table -->
                        <!-- @if($product->variations->isNotEmpty())
                            <div class="mb-4">
                                <h6 class="text-primary fw-bold mb-3">Variation Zone Pricing Management</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-info">
                                            <tr>
                                                <th>Variation</th>
                                                <th>Type</th>
                                                <th>Base Price</th>
                                                @foreach($zones as $zone)
                                                    <th data-zone-id="{{ $zone->id }}">{{ $zone->zones }}</th>
                                                @endforeach
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($product->variations as $variation)
                                                <tr data-variation-id="{{ $variation->id }}">
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if($variation->image_path)
                                                                <img src="{{ asset('storage/' . $variation->image_path) }}" 
                                                                     class="img-thumbnail me-2" 
                                                                     style="height: 40px; width: 40px; object-fit: cover;" 
                                                                     alt="Variation Image">
                                                            @endif
                                                            <span class="fw-bold">{{ $variation->variation_value }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary">{{ $variation->variation_type }}</span>
                                                    </td>
                                                    <td>
                                                        <input type="number" 
                                                               class="form-control form-control-sm variation-base-price" 
                                                               data-variation-id="{{ $variation->id }}"
                                                               value="{{ $variation->variation_price ?? $variation->base_price ?? 0 }}" 
                                                               min="0" 
                                                               step="0.01" 
                                                               placeholder="Base Price">
                                                    </td>
                                                    @foreach($zones as $zone)
                                                        @php
                                                            $zonePrice = $variation->zonePrices->firstWhere('zone_id', $zone->id);
                                                            $price = $zonePrice ? $zonePrice->price : '';
                                                        @endphp
                                                        <td>
                                                            <input type="number" 
                                                                   class="form-control form-control-sm variation-zone-price" 
                                                                   data-variation-id="{{ $variation->id }}" 
                                                                   data-zone-id="{{ $zone->id }}"
                                                                   value="{{ $price }}" 
                                                                   min="0" 
                                                                   step="0.01" 
                                                                   placeholder="Zone Price">
                                                        </td>
                                                    @endforeach
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-success save-variation-pricing" 
                                                                data-variation-id="{{ $variation->id }}">
                                                            <i class="fas fa-save"></i> Save
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        Leave zone price empty or set to 1.0 to use base price × 1.0, or enter custom price for each zone.
                                    </small>
                                </div>
                            </div>
                        @endif -->

                        <!-- Variation Form (hidden by default) -->
                        <div id="variationForm" style="display: none;">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0" id="variationFormTitle">Add New Variation</h6>
                                </div>
                                <div class="card-body">
                                    <input type="hidden" id="editingVariationId" value="">
                                    <div class="row g-2 mb-3 align-items-end">
                                        <div class="col-md-5">
                                            <label class="form-label fw-bold">Variation Type</label>
                                            <select class="form-select" id="variationNameInput">
                                                <option value="" disabled selected>Select Variation</option>
                                                <option value="Color">Color</option>
                                                <option value="Size">Size</option>
                                               
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label fw-bold">Variation Value</label>
                                            <input type="text" class="form-control" placeholder="Enter Value" id="variationValueInput">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-outline-secondary" id="cancelVariationBtn">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                     <!-- Variation Base Price -->
                                     <div class="mb-3">
                                         <label class="form-label fw-bold">Variation Price</label>
                                         <input type="number" min="0" step="0.01" class="form-control" id="variationPriceInput" placeholder="Enter base price for this variation">
                                     </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Variation Image</label>
                                        <div class="border border-2 border-primary rounded-3 text-center py-4" style="cursor:pointer; border-style: dashed !important;">
                                            <input type="file" class="form-control d-none" id="variationImage" accept="image/*" onchange="previewVariationImage(event)">
                                            <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                            <p class="mb-1">Drag your file or <a href="#" onclick="document.getElementById('variationImage').click(); return false;">browse</a></p>
                                            <small class="text-muted">Max 10 MB files are allowed</small>
                                            <div id="variationImagePreview" class="mt-3"></div>
                                        </div>
                                    </div>
                                     <!-- Zone-wise pricing for this variation -->
                                     <div id="variationZonePricing" class="mt-4">
                                         <h6 class="text-primary fw-bold mb-3">Zone-Wise Pricing (For This Variation)</h6>
                                         @foreach($zones as $zone)
                                             <div class="form-check mb-2">
                                                 <input class="form-check-input variation-zone-checkbox" 
                                                        type="checkbox" 
                                                        data-zone-id="{{ $zone->id }}">
                                                 <label class="form-check-label fw-bold">
                                                     {{ $zone->zones }}
                                                 </label>
                                                 <div class="mt-2 ms-4 zone-price-input d-none">
                                                     <div class="row g-2">
                                                         <div class="col-md-6">
                                                             <label class="form-label">Price</label>
                                                             <input type="number" min="0" step="0.01" class="form-control zone-price-field" placeholder="Enter price">
                                                         </div>
                                                     </div>
                                                 </div>
                                             </div>
                                         @endforeach
                                     </div>
                                    <div class="mb-3">
                                        <button type="button" class="btn btn-primary" id="saveVariationBtn">
                                            <i class="fas fa-save"></i> Save Variation
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- New Variations Table (for newly added variations) -->
                        <div id="newVariationsTableContainer" class="mb-3" style="display: none;">
                            <h6 class="text-primary fw-bold mb-3">New Variations (to be saved)</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="newVariationsTable">
                                    <thead class="table-success">
                                        <tr>
                                            <th>Variation Type</th>
                                            <th>Value</th>
                                            <th>Image</th>
                                            <th>Price</th>
                                            <th>Zone Pricing</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="newVariationsTableBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Right Column -->
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm mb-4">
                    <div class="m-3">
                    @if(!$product->is_ecommerce)
                    <div class="mb-3">
                            <label class="form-label fw-bold">Adhesive</label>
                            <button type="button" class="btn btn-outline-primary w-100" id="openAdhesiveModal">
                                Select Adhesives
                            </button>
                            <div id="selectedAdhesivesList" class="mt-2">
                                @php
                                    $selectedAdhesives = [];
                                    if (isset($product->adhesive_id)) {
                                        if (is_array($product->adhesive_id)) {
                                            foreach ($product->adhesive_id as $item) {
                                                if (is_string($item) && strpos($item, ',') !== false) {
                                                    $selectedAdhesives = array_merge($selectedAdhesives, array_map('trim', explode(',', $item)));
                                                } else {
                                                    $selectedAdhesives[] = $item;
                                                }
                                            }
                                        } elseif (is_string($product->adhesive_id) && $product->adhesive_id !== '') {
                                            $decoded = json_decode($product->adhesive_id, true);
                                            if (is_array($decoded)) {
                                                foreach ($decoded as $item) {
                                                    if (is_string($item) && strpos($item, ',') !== false) {
                                                        $selectedAdhesives = array_merge($selectedAdhesives, array_map('trim', explode(',', $item)));
                                                    } else {
                                                        $selectedAdhesives[] = $item;
                                                    }
                                                }
                                            } elseif (strpos($product->adhesive_id, ',') !== false) {
                                                $selectedAdhesives = array_map('trim', explode(',', $product->adhesive_id));
                                            } else {
                                                $selectedAdhesives[] = $product->adhesive_id;
                                            }
                                        }
                                    }
                                @endphp
                                @foreach($selectedAdhesives as $adhesiveId)
                                    @php
                                        $adhesive = $adhesives->firstWhere('id', $adhesiveId);
                                    @endphp
                                    @if($adhesive)
                                        <span class="badge bg-primary me-1 mb-1">{{ $adhesive->name }}</span>
                                    @endif
                                @endforeach
                            </div>
                            <small class="text-muted">Required for service products</small>
                        </div>
                    @else
                    <div class="mb-3">
                            <label class="form-label fw-bold">Adhesive</label>
                            <div class="form-control bg-light" style="min-height: 38px;" disabled>
                                @php
                                    $selectedAdhesives = [];
                                    if (isset($product->adhesive_id)) {
                                        if (is_array($product->adhesive_id)) {
                                            foreach ($product->adhesive_id as $item) {
                                                if (is_string($item) && strpos($item, ',') !== false) {
                                                    $selectedAdhesives = array_merge($selectedAdhesives, array_map('trim', explode(',', $item)));
                                                } else {
                                                    $selectedAdhesives[] = $item;
                                                }
                                            }
                                        } elseif (is_string($product->adhesive_id) && $product->adhesive_id !== '') {
                                            $decoded = json_decode($product->adhesive_id, true);
                                            if (is_array($decoded)) {
                                                foreach ($decoded as $item) {
                                                    if (is_string($item) && strpos($item, ',') !== false) {
                                                        $selectedAdhesives = array_merge($selectedAdhesives, array_map('trim', explode(',', $item)));
                                                    } else {
                                                        $selectedAdhesives[] = $item;
                                                    }
                                                }
                                            } elseif (strpos($product->adhesive_id, ',') !== false) {
                                                $selectedAdhesives = array_map('trim', explode(',', $product->adhesive_id));
                                            } else {
                                                $selectedAdhesives[] = $product->adhesive_id;
                                            }
                                        }
                                    }
                                @endphp
                                @if(!empty($selectedAdhesives))
                                    @foreach($selectedAdhesives as $adhesiveId)
                                        @php
                                            $adhesive = $adhesives->firstWhere('id', $adhesiveId);
                                        @endphp
                                        @if($adhesive)
                                            <span class="badge bg-secondary me-1 mb-1">{{ $adhesive->name }}</span>
                                        @endif
                                    @endforeach
                                @else
                                    <span class="text-muted">Not required for ecommerce products</span>
                                @endif
                            </div>
                            <small class="text-muted">Not editable for ecommerce products</small>
                        </div>
                    @endif

                    

                        <!-- GST -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">GST Applied (%)</label>
                            <input type="text" name="gst_percentage" class="form-control" value="{{ old('gst_percentage', $product->gst_percentage) }}">
                        </div>
                        <!-- Warranty -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Warranty Period</label>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <input type="number" name="warranty_period" class="form-control" value="{{ old('warranty_period', $product->warranty_period) }}">
                                </div>
                                <div class="col-md-6">
                                    <select name="warranty_type" class="form-select">
                                        <option value="months" {{ old('warranty_type', $product->warranty_type) == 'months' ? 'selected' : '' }}>Months</option>
                                        <option value="years" {{ old('warranty_type', $product->warranty_type) == 'years' ? 'selected' : '' }}>Years</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <!-- Pricing Information -->
                        <h6 class="text-primary fw-bold mb-3">
                            <i class="fas fa-rupee-sign me-2"></i>Pricing Information
                            @if($product->is_ecommerce)
                                <span class="badge bg-success ms-2" style="font-size: 0.8rem;">Ecommerce Pricing</span>
                            @else
                                <span class="badge bg-info ms-2" style="font-size: 0.8rem;">Service Pricing</span>
                            @endif
                        </h6>
                        
                        @if(!$product->is_ecommerce)
                            <!-- Service Product - Show Full Pricing with Codes -->
                            <div class="row g-2 ">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Purchase Code<span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" name="purchase_code" class="form-control" value="{{ old('purchase_code', $product->purchase_code) }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Purchase Cost<span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="purchase_cost" class="form-control" min="0" value="{{ old('purchase_cost', $product->purchase_cost) }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Display Code</label>
                                    <div class="input-group">
                                        <input type="text" name="display_code" class="form-control" value="{{ old('display_code', $product->display_code) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Display Cost</label>
                                    <div class="input-group">
                                        <input type="number" name="display_cost" class="form-control" min="0" value="{{ old('display_cost', $product->display_cost) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Selling Code<span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" name="selling_code" class="form-control" value="{{ old('selling_code', $product->selling_code) }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Selling Cost<span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="selling_price" class="form-control" min="0" value="{{ old('selling_price', $product->selling_price) }}" required>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- Ecommerce Product - Simplified Pricing (No Codes) -->
                            <div class="row g-2 mb-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-tag me-1"></i>Online Price<span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-rupee-sign"></i></span>
                                        <input type="number" name="selling_price" class="form-control" min="0" value="{{ old('selling_price', $product->selling_price) }}" required>
                                    </div>
                                    <small class="text-muted">This is the price customers will see on your online store</small>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Discount Price (Both Ecommerce & Service) -->
                        <div class="row g-2 mb-3">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-percentage me-1"></i>Discount Price
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-rupee-sign"></i></span>
                                    <input type="number" name="discount_price" class="form-control" min="0" value="{{ old('discount_price', $product->discount_price) }}">
                                </div>
                                @if($product->is_ecommerce)
                                    <small class="text-muted">Optional: Set a discounted price for sales/promotions</small>
                                @endif
                            </div>
                        </div>
                      

                    
                     
                         <!-- Zone Pricing -->
                         <div class="mb-4">
                            <label class="text-primary fw-bold d-block mb-2">Zone-Wise Pricing</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="enableManualPricing" {{ isset($product->zonePrices) && count($product->zonePrices) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="enableManualPricing">Enable Manual Pricing</label>
                            </div>
                            @foreach($zones as $zone)
                                @php
                                    $zonePrice = isset($product->zonePrices) ? $product->zonePrices->firstWhere('zone_id', $zone->id) : null;
                                    $isEnabled = old('zones.'.$zone->id.'.enabled', $zonePrice ? true : false);
                                    $price = old('zones.'.$zone->id.'.price', $zonePrice ? $zonePrice->selling_price : '1.0');
                                @endphp
                                <div class="form-check mb-2">
                                    <input class="form-check-input zone-checkbox"
                                           type="checkbox"
                                           name="zones[{{ $zone->id }}][enabled]"
                                           id="zone_{{ $zone->id }}"
                                           value="1"
                                           {{ $isEnabled ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="zone_{{ $zone->id }}">{{ $zone->zones }}</label>
                                    <div class="mt-2 ms-4 zone-price-input {{ $isEnabled ? '' : 'd-none' }}" id="zone_price_{{ $zone->id }}">
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <label class="form-label">Price</label>
                                                <input type="number"
                                                       min="0"
                                                       step="0.01"
                                                       name="zones[{{ $zone->id }}][price]"
                                                       class="form-control final-price"
                                                       placeholder="Enter price"
                                                       value="{{ $price }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mb-3">
                            <label class="text-primary form-label fw-bold d-block mb-2">Stock Status</label>
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="stockAvailable" name="stock_available" value="1" {{ old('stock_available', $product->stock_available) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="stockAvailable">Stock Available</label>
                                    </div>
                                </div>
                                <div class="col-12 mb-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="outOfStock" name="out_of_stock" value="1" {{ old('out_of_stock', $product->out_of_stock) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="outOfStock">Out of Stock</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="backOrder" name="back_order" value="1" {{ old('back_order', $product->back_order) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="backOrder">Back Order</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="fw-bold mb-3">Sample Images</label>
                            <div class="border border-2 border-primary rounded-3 text-center py-4" style="cursor:pointer; border-style: dashed !important;">
                                <input type="file"
                                    class="form-control d-none"
                                    id="sampleImages"
                                    name="sample_images[]"
                                    accept="image/*"
                                    multiple
                                    onchange="previewSampleImages(event)">
                                <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                <p class="mb-1">Drag your files or <a href="#" onclick="document.getElementById('sampleImages').click(); return false;">browse</a></p>
                                <small class="text-muted">Max 10 MB files are allowed</small>
                                <div id="sampleImagePreview" class="mt-3 row">
                                    @foreach($product->sampleImages as $sampleImage)
                                        <div class="col-md-4 mb-2">
                                            <img src="{{ asset('storage/' . $sampleImage->image_path) }}" class="img-thumbnail" style="height: 120px; object-fit: cover;" alt="Sample Image Preview">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <button class="btn btn-primary px-4 py-2" type="submit" form="productForm" onclick="debugFormData()">Update Product</button>
                    </div>
                </div>

                
                
               

                
            </div>
        </div>
    </form>
</div>

<!-- Adhesive Selection Modal -->
@php 
    $selectedAdhesives = [];
    if (isset($product->adhesive_id)) {
        if (is_array($product->adhesive_id)) {
            foreach ($product->adhesive_id as $item) {
                if (is_string($item) && strpos($item, ',') !== false) {
                    $selectedAdhesives = array_merge($selectedAdhesives, array_map('trim', explode(',', $item)));
                } else {
                    $selectedAdhesives[] = $item;
                }
            }
        } elseif (is_string($product->adhesive_id) && $product->adhesive_id !== '') {
            $decoded = json_decode($product->adhesive_id, true);
            if (is_array($decoded)) {
                foreach ($decoded as $item) {
                    if (is_string($item) && strpos($item, ',') !== false) {
                        $selectedAdhesives = array_merge($selectedAdhesives, array_map('trim', explode(',', $item)));
                    } else {
                        $selectedAdhesives[] = $item;
                    }
                }
            } elseif (strpos($product->adhesive_id, ',') !== false) {
                $selectedAdhesives = array_map('trim', explode(',', $product->adhesive_id));
            } else {
                $selectedAdhesives[] = $product->adhesive_id;
            }
        }
    }
@endphp
<div class="modal" id="adhesiveModal" tabindex="-1" aria-labelledby="adhesiveModalLabel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adhesiveModalLabel">Select Adhesives</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="adhesive-list">
                    @foreach($adhesives as $adhesive)
                        <div class="form-check mb-2">
                            <input class="form-check-input adhesive-checkbox" type="checkbox"
                                   name="adhesive_id[]"
                                   value="{{ $adhesive->id }}"
                                   id="adhesive_{{ $adhesive->id }}"
                                   {{ in_array($adhesive->id, $selectedAdhesives) ? 'checked' : '' }}>
                            <label class="form-check-label" for="adhesive_{{ $adhesive->id }}">
                                {{ $adhesive->name }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveAdhesives">Save Selection</button>
            </div>
        </div>
    </div>
</div>

<!-- Application Area Selection Modal -->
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
<div class="modal" id="applicationAreaModal" tabindex="-1" aria-labelledby="applicationAreaModalLabel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="applicationAreaModalLabel">Select Application Areas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="application-area-list">
                    @foreach($application_areas as $area)
                        <div class="form-check mb-2">
                            <input class="form-check-input application-area-checkbox" type="checkbox"
                                   value="{{ $area->id }}"
                                   id="application_area_{{ $area->id }}"
                                   {{ in_array($area->id, $selectedApplicationAreas) ? 'checked' : '' }}>
                            <label class="form-check-label" for="application_area_{{ $area->id }}">
                                {{ $area->name }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveApplicationAreas">Save Selection</button>
            </div>
        </div>
    </div>
</div>



<!-- Clearance Modal -->
<div class="modal fade" id="clearanceModal" tabindex="-1" aria-labelledby="clearanceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="clearanceModalLabel">Set Clearance Price</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="originalPrice" class="form-label">Original Price</label>
          <input type="number" class="form-control" id="originalPrice" value="{{ $product->selling_price ?? 0 }}" readonly>
        </div>
        <div class="mb-3">
          <label for="clearanceDiscount" class="form-label">Discount (%)</label>
          <input type="number" class="form-control" id="clearanceDiscount" min="0" max="100" placeholder="e.g. 50">
        </div>
        <div class="mb-3">
          <label for="clearancePrice" class="form-label">Clearance Price</label>
          <input type="number" class="form-control" id="clearancePrice" min="0" placeholder="e.g. 5000">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="saveClearanceBtn">Save Clearance Price</button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    console.log('DOM Content Loaded - Initializing adhesive and zone pricing features');

    // Initialize Bootstrap Modal
    const modalEl = document.getElementById("adhesiveModal");
    let adhesiveModal;
    
    if (modalEl) {
        try {
            adhesiveModal = new bootstrap.Modal(modalEl);
        } catch (error) {
            console.error('Error initializing modal:', error);
        }
    }

    // Store selected adhesives
    let selectedAdhesives = new Set();

    // Initialize selected adhesives from existing data
    @if(isset($product->adhesive_id))
        @php
            $selectedAdhesives = [];
            if (is_array($product->adhesive_id)) {
                foreach ($product->adhesive_id as $item) {
                    if (is_string($item) && strpos($item, ',') !== false) {
                        $selectedAdhesives = array_merge($selectedAdhesives, array_map('trim', explode(',', $item)));
                    } else {
                        $selectedAdhesives[] = $item;
                    }
                }
            } elseif (is_string($product->adhesive_id) && $product->adhesive_id !== '') {
                $decoded = json_decode($product->adhesive_id, true);
                if (is_array($decoded)) {
                    foreach ($decoded as $item) {
                        if (is_string($item) && strpos($item, ',') !== false) {
                            $selectedAdhesives = array_merge($selectedAdhesives, array_map('trim', explode(',', $item)));
                        } else {
                            $selectedAdhesives[] = $item;
                        }
                    }
                } elseif (strpos($product->adhesive_id, ',') !== false) {
                    $selectedAdhesives = array_map('trim', explode(',', $product->adhesive_id));
                } else {
                    $selectedAdhesives[] = $product->adhesive_id;
                }
            }
        @endphp
        @if(!empty($selectedAdhesives))
            @foreach($selectedAdhesives as $adhesiveId)
                selectedAdhesives.add('{{ $adhesiveId }}');
            @endforeach
        @endif
    @endif

    // Initialize adhesive checkboxes based on selected adhesives
    document.querySelectorAll('.adhesive-checkbox').forEach(checkbox => {
        if (selectedAdhesives.has(checkbox.value)) {
            checkbox.checked = true;
        }
    });

    // Handle adhesive checkbox changes
    document.querySelectorAll('.adhesive-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            if (this.checked) {
                selectedAdhesives.add(this.value);
            } else {
                selectedAdhesives.delete(this.value);
            }
        });
    });

    // Open modal button
    const openBtn = document.getElementById("openAdhesiveModal");
    if (openBtn) {
        openBtn.addEventListener("click", () => {
            // Reset checkboxes to match current selection before showing modal
            document.querySelectorAll('.adhesive-checkbox').forEach(checkbox => {
                checkbox.checked = selectedAdhesives.has(checkbox.value);
            });
            adhesiveModal.show();
        });
    }

    // Save adhesive selection
    const saveBtn = document.getElementById("saveAdhesives");
    const selectedList = document.getElementById("selectedAdhesivesList");
    
    if (saveBtn) {
        saveBtn.addEventListener("click", function () {
            selectedList.innerHTML = "";
            
            // Remove any existing adhesive_id inputs
            const existingInputs = document.getElementById('productForm').querySelectorAll('input[name="adhesive_id[]"]');
            existingInputs.forEach(input => input.remove());
            
            // Create hidden input for form submission
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'adhesive_id[]';
            hiddenInput.value = Array.from(selectedAdhesives).join(',');
            document.getElementById('productForm').appendChild(hiddenInput);

            // Update visual display
            selectedAdhesives.forEach(id => {
                const label = document.querySelector(`label[for="adhesive_${id}"]`);
                if (label) {
                    const badge = document.createElement("span");
                    badge.className = "badge bg-primary me-1 mb-1";
                    badge.innerText = label.innerText;
                    selectedList.appendChild(badge);
                }
            });

            adhesiveModal.hide();
        });
    }

    // Handle modal close button
    const closeBtn = modalEl.querySelector('.btn-close');
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            document.body.focus();
            setTimeout(() => {
                adhesiveModal.hide();
            }, 0);
        });
    }

    // Handle modal cancel button
    const cancelBtn = modalEl.querySelector('.btn-secondary');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            document.body.focus();
            setTimeout(() => {
                adhesiveModal.hide();
            }, 0);
        });
    }

    // Zone Pricing Toggle
    const enableManualPricing = document.getElementById('enableManualPricing');
    const zoneCheckboxes = document.querySelectorAll('.zone-checkbox');

    if (enableManualPricing) {
        // Initialize zone pricing state
        const initializeZonePricing = () => {
            const isEnabled = enableManualPricing.checked;
            zoneCheckboxes.forEach(checkbox => {
                checkbox.disabled = !isEnabled;
                
                if (!isEnabled) {
                    checkbox.checked = false;
                    const priceInput = document.getElementById('zone_price_' + checkbox.id.split('_')[1]);
                    if (priceInput) {
                        priceInput.classList.add('d-none');
                        const priceField = priceInput.querySelector('input[type="number"]');
                        if (priceField) {
                            priceField.value = '';
                        }
                    }
                }
            });
        };

        // Initialize on page load
        initializeZonePricing();

        enableManualPricing.addEventListener('change', function () {
            const isEnabled = this.checked;
            zoneCheckboxes.forEach(checkbox => {
                checkbox.disabled = !isEnabled;
                
                if (!isEnabled) {
                    checkbox.checked = false;
                    const priceInput = document.getElementById('zone_price_' + checkbox.id.split('_')[1]);
                    if (priceInput) {
                        priceInput.classList.add('d-none');
                        const priceField = priceInput.querySelector('input[type="number"]');
                        if (priceField) {
                            priceField.value = '';
                        }
                    }
                }
            });

            // Reapply pricing field states
            zoneCheckboxes.forEach(checkbox => {
                checkbox.dispatchEvent(new Event('change'));
            });
        });
    }

    // Handle zone checkbox changes
    zoneCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const zoneId = this.id.split('_')[1];
            const priceInputDiv = document.getElementById('zone_price_' + zoneId);
            const priceField = priceInputDiv.querySelector('input[type="number"]');
            if (this.checked) {
                priceInputDiv.classList.remove('d-none');
                if (!priceField.value || priceField.value === '0') {
                    priceField.value = '1.0';
                }
            } else {
                priceInputDiv.classList.add('d-none');
                priceField.value = '';
            }
        });
    });

    // Application Area Modal Logic
    const openAppAreaBtn = document.getElementById("openApplicationAreaModal");
    const appAreaModalEl = document.getElementById("applicationAreaModal");
    const saveAppAreaBtn = document.getElementById("saveApplicationAreas");
    const selectedAppAreaList = document.getElementById("selectedApplicationAreasList");
    const productForm = document.getElementById("productForm");
    let applicationAreaModal = new bootstrap.Modal(appAreaModalEl);

    // Store selected application areas
    let selectedApplicationAreas = new Set();

    // Initialize selected application areas from existing checked checkboxes
    document.querySelectorAll('.application-area-checkbox:checked').forEach(checkbox => {
        selectedApplicationAreas.add(checkbox.value);
    });

    // Open modal
    if (openAppAreaBtn) {
        openAppAreaBtn.addEventListener("click", () => {
            document.querySelectorAll('.application-area-checkbox').forEach(checkbox => {
                checkbox.checked = selectedApplicationAreas.has(checkbox.value);
            });
            applicationAreaModal.show();
        });
    }

    // Handle checkbox changes
    document.querySelectorAll('.application-area-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                selectedApplicationAreas.add(this.value);
            } else {
                selectedApplicationAreas.delete(this.value);
            }
        });
    });

    // Save selection
    if (saveAppAreaBtn) {
        saveAppAreaBtn.addEventListener("click", function () {
            selectedAppAreaList.innerHTML = "";

            // Remove any existing application_area_ids[] inputs
            const existingInputs = productForm.querySelectorAll('input[name="application_area_ids[]"]');
            existingInputs.forEach(input => input.remove());

            // Create hidden input for form submission
            selectedApplicationAreas.forEach(id => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'application_area_ids[]';
                hiddenInput.value = id;
                productForm.appendChild(hiddenInput);
            });

            // Update visual display
            selectedApplicationAreas.forEach(id => {
                const label = document.querySelector(`label[for="application_area_${id}"]`);
                if (label) {
                    const badge = document.createElement("span");
                    badge.className = "badge bg-primary me-1 mb-1";
                    badge.innerText = label.innerText;
                    selectedAppAreaList.appendChild(badge);
                }
            });

            applicationAreaModal.hide();
        });
    }
});

// Function to preview product image
function previewImage(event) {
    const file = event.target.files[0];
    const previewContainer = document.getElementById('imagePreview');

    if (file) {
        if (file.size > 10 * 1024 * 1024) {
            alert("File size must be less than 10MB");
            event.target.value = ''; // Clear the file input
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            previewContainer.innerHTML = `
                <img src="${e.target.result}" class="img-thumbnail" style="max-width:200px;max-height:200px;">
            `;
        };
        reader.readAsDataURL(file);
    } else {
        previewContainer.innerHTML = '';
    }
}

// Function to preview sample images
function previewSampleImages(event) {
    const files = event.target.files;
    const previewContainer = document.getElementById('sampleImagePreview');
    
    previewContainer.innerHTML = '';
    
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        
        if (file.size > 10 * 1024 * 1024) {
            alert(`File ${file.name} is too large. Max size is 10MB`);
            continue;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'col-md-4 mb-2';
            div.innerHTML = `
                <img src="${e.target.result}" class="img-thumbnail" style="height: 120px; object-fit: cover;" alt="Sample Image Preview">
            `;
            previewContainer.appendChild(div);
        };
        reader.readAsDataURL(file);
    }
}

// Function to debug form data before submission
function debugFormData() {
    const form = document.getElementById('productForm');
    const formData = new FormData(form);
    
    console.log('Form data being submitted:');
    for (let [key, value] of formData.entries()) {
        console.log(key + ': ' + value);
    }
    
    // Log specific fields
    console.log('Company ID:', formData.get('company_id'));
    console.log('Category ID:', formData.get('category_id'));
    console.log('Product Name:', formData.get('name'));
    console.log('Purchase Cost:', formData.get('purchase_cost'));
    console.log('Selling Price:', formData.get('selling_price'));
    console.log('Adhesive IDs:', formData.getAll('adhesive_id[]'));
    console.log('Zone data:', formData.getAll('zones'));

    // Add form submission logging
    if (form) {
        form.addEventListener('submit', function(e) {
            console.log('Form submitted');
            // Ensure no nameless controls are marked required (prevents browser validation error)
            const allControls = form.querySelectorAll('input, select, textarea');
            allControls.forEach(el => {
                if (!el.name || el.name.trim() === '') {
                    el.removeAttribute('required');
                }
            });
            console.log('Selected adhesives:', Array.from(selectedAdhesives));
            
            // Add new variations to form data
            if (newVariations.length > 0) {
                newVariations.forEach((variation, index) => {
                    // Create hidden inputs for new variations
                    const nameInput = document.createElement('input');
                    nameInput.type = 'hidden';
                    nameInput.name = `new_variations[${index}][name]`;
                    nameInput.value = variation.name;
                    form.appendChild(nameInput);

                    const valueInput = document.createElement('input');
                    valueInput.type = 'hidden';
                    valueInput.name = `new_variations[${index}][value]`;
                    valueInput.value = variation.value;
                    form.appendChild(valueInput);

                    // Handle image file if exists
                    if (variation.imageFile) {
                        const imageInput = document.createElement('input');
                        imageInput.type = 'file';
                        imageInput.name = `new_variations[${index}][image]`;
                        imageInput.style.display = 'none';
                        // Create a new FileList-like object
                        const dt = new DataTransfer();
                        dt.items.add(variation.imageFile);
                        imageInput.files = dt.files;
                        form.appendChild(imageInput);
                    }
                });
            }
            
            // Log zone prices
            const zonePrices = {};
            zoneCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    const zoneId = checkbox.id.split('_')[1];
                    const priceInput = document.getElementById('zone_price_' + zoneId);
                    if (priceInput) {
                        const priceField = priceInput.querySelector('input[type="number"]');
                        if (priceField) {
                            zonePrices[zoneId] = priceField.value;
                        }
                    }
                }
            });
            console.log('Zone prices:', zonePrices);
            console.log('New variations to be saved:', newVariations);
        });
    }
}
</script>
@endpush

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Add Parameter Button Handler
        const addButton = document.getElementById("custom-params-button");
        const container = document.getElementById("custom-params-container");

        if (addButton && container) {
            // Add click event to existing remove buttons
            document.querySelectorAll('.remove-param').forEach(button => {
                button.addEventListener('click', function() {
                    this.closest('.row').remove();
                });
            });

            // Add click event to the Add Parameter button
            addButton.addEventListener("click", function() {
                const newRow = document.createElement("div");
                newRow.classList.add("row", "mt-2");
                newRow.innerHTML = `
                    <div class="col-md-5">
                        <label class="form-label">Parameter Name</label>
                        <input type="text" name="param_names[]" class="form-control" placeholder="Parameter Name">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Parameter Value</label>
                        <input type="text" name="param_values[]" class="form-control" placeholder="Parameter Value">
                    </div>
                    <div class="col-md-2 text-center">
                        <button type="button" class="btn btn-danger mt-5 btn-sm remove-param">X</button>
                    </div>
                `;
                container.appendChild(newRow);

                // Add click event to the new remove button
                const removeButton = newRow.querySelector(".remove-param");
                if (removeButton) {
                    removeButton.addEventListener("click", function() {
                        newRow.remove();
                    });
                }
            });
        }

        // Handle edit product image form submission
        const editImageForm = document.getElementById('editImageForm');
        if (editImageForm) {
            editImageForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const imageId = document.getElementById('editImageId').value;
                
                // Convert checkbox value to boolean
                formData.set('stock_available', document.getElementById('editStockAvailable').checked ? '1' : '0');

                const submitButton = this.querySelector('button[type="submit"]');
                const originalText = submitButton.innerHTML;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
                submitButton.disabled = true;

                fetch(`/update-product-image/${imageId}`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Product image updated successfully');
                        window.location.reload();
                    } else {
                        throw new Error(data.message || 'Failed to update product image');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error updating product image: ' + error.message);
                })
                .finally(() => {
                    submitButton.innerHTML = originalText;
                    submitButton.disabled = false;
                });
            });
        }

        // Handle remove product image
        document.querySelectorAll('.remove-row').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm('Are you sure you want to remove this product image?')) {
                    const imageId = this.getAttribute('data-id');
                    fetch(`/remove-product-image/${imageId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            this.closest('tr').remove();
                            alert('Product image removed successfully');
                        } else {
                            alert('Error removing product image: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error removing product image. Please try again.');
                    });
                }
            });
        });

        // Handle edit sample image form submission
        document.addEventListener('DOMContentLoaded', function() {
            const editSampleForm = document.getElementById('editSampleForm');
            if (editSampleForm) {
                editSampleForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const formData = new FormData(this);
                    const fileInput = document.getElementById('editSampleImage');
                    const sampleId = document.getElementById('editSampleId').value;
                    
                    if (!fileInput.files[0]) {
                        alert('Please select a new image to update');
                        return false;
                    }

                    const submitButton = this.querySelector('button[type="submit"]');
                    const originalText = submitButton.innerHTML;
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
                    submitButton.disabled = true;

                    fetch(`/update-sample-image/${sampleId}`, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const imageCard = document.querySelector(`.edit-sample[data-id="${sampleId}"]`).closest('.col-md-4');
                            if (imageCard) {
                                const imgElement = imageCard.querySelector('img');
                                if (imgElement) {
                                    imgElement.src = `/storage/${data.sample_image.image_path}`;
                                }
                            }

                            const modal = bootstrap.Modal.getInstance(document.getElementById('editSampleImageModal'));
                            modal.hide();
                            this.reset();
                            document.getElementById('editSamplePreview').innerHTML = '';
                            
                            alert('Sample image updated successfully');
                        } else {
                            alert('Error updating sample image: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error updating sample image');
                    })
                    .finally(() => {
                        submitButton.innerHTML = originalText;
                        submitButton.disabled = false;
                    });
                });
            }
            
        });

        // Handle remove sample image
        document.querySelectorAll('.remove-sample').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm('Are you sure you want to remove this sample image?')) {
                    const sampleId = this.getAttribute('data-id');
                    fetch(`/remove-sample-image/${sampleId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            this.closest('.col-md-4').remove();
                            alert('Sample image removed successfully');
                        } else {
                            alert('Error removing sample image: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error removing sample image. Please try again.');
                    });
                }
            });
        });

        // Add event listeners for edit buttons
        document.querySelectorAll('.edit-row').forEach(button => {
            button.addEventListener('click', function() {
                const imageId = this.getAttribute('data-id');
                fetch(`/get-product-image/${imageId}`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const image = data.product_image;
                        document.getElementById('editImageId').value = image.id;
                        document.getElementById('editPdfName').value = image.pdf_name || '';
                        document.getElementById('editProductCode').value = image.product_code || '';
                        document.getElementById('editProductColor').value = image.product_color || '';
                        document.getElementById('editPurchaseCost').value = image.purchase_cost || '';
                        document.getElementById('editSellingPrice').value = image.selling_price || '';
                        document.getElementById('editDiscountPrice').value = image.discount_price || '';
                        document.getElementById('editStockAvailable').checked = image.stock_available;

                        const previewContainer = document.getElementById('editImagePreview');
                        if (image.image_path) {
                            previewContainer.innerHTML = `
                                <div class="text-center">
                                    <img src="/storage/${image.image_path}" class="img-fluid" style="max-height: 150px;">
                                </div>
                            `;
                        }

                        const modal = new bootstrap.Modal(document.getElementById('editProductImageModal'));
                        modal.show();
                    } else {
                        alert('Error loading product image data: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading product image data. Please try again.');
                });
            });
        });

        // Add event listener for edit sample buttons
        document.querySelectorAll('.edit-sample').forEach(button => {
            button.addEventListener('click', function() {
                const sampleId = this.getAttribute('data-id');
                fetch(`/get-sample-image/${sampleId}`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        const sample = data.sample_image;
                        document.getElementById('editSampleId').value = sample.id;

                        const currentPreviewContainer = document.getElementById('currentImagePreview');
                        if (sample.image_path) {
                            currentPreviewContainer.innerHTML = `
                                <div class="text-center">
                                    <img src="/storage/${sample.image_path}" class="img-fluid" style="max-height: 200px; width: auto; object-fit: contain;">
                                </div>
                            `;
                        }

                        document.getElementById('editSamplePreview').innerHTML = '';

                        const modal = new bootstrap.Modal(document.getElementById('editSampleImageModal'));
                        modal.show();
                    } else {
                        alert('Error loading sample image data: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading sample image data. Please try again.');
                });
            });
        });
    });
</script>

<script>
function previewEditImage(event) {
    const file = event.target.files[0];
    const previewContainer = document.getElementById('editImagePreview');

    if (file) {
        if (file.size > 10 * 1024 * 1024) {
            alert("File size must be less than 10MB");
            event.target.value = ''; // Clear the file input
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            previewContainer.innerHTML = `
                <div class="text-center">
                    <img src="${e.target.result}" class="img-fluid" style="max-height: 150px;">
                    <p class="mt-2 text-muted">${file.name}</p>
                </div>
            `;
        };
        reader.readAsDataURL(file);
    } else {
        previewContainer.innerHTML = '';
    }
}
</script>

<script>
function addParameter() {
    const container = document.getElementById("custom-params-container");
    const newRow = document.createElement("div");
    newRow.classList.add("row", "mt-2");
    newRow.innerHTML = `
        <div class="col-md-5">
            <label class="form-label">Parameter Name</label>
            <input type="text" name="param_names[]" class="form-control" placeholder="Parameter Name">
        </div>
        <div class="col-md-5">
            <label class="form-label">Parameter Value</label>
            <input type="text" name="param_values[]" class="form-control" placeholder="Parameter Value">
        </div>
        <div class="col-md-2 text-center">
            <button type="button" class="btn btn-danger mt-5 btn-sm remove-param">X</button>
        </div>
    `;
    container.appendChild(newRow);
}

function removeParameter(button) {
    button.closest('.row').remove();
}
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle add sample image form submission
        const addSampleForm = document.getElementById('addSampleForm');
        if (addSampleForm) {
            addSampleForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const fileInput = document.getElementById('newSampleImage');
                
                if (!fileInput.files[0]) {
                    alert('Please select an image to upload');
                    return false;
                }

                const submitButton = this.querySelector('button[type="submit"]');
                const originalText = submitButton.innerHTML;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
                submitButton.disabled = true;

                fetch('/add-sample-image', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Add the new image to the preview container
                        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
                        const newImageHtml = `
                            <div class="col-md-4 mb-3">
                                <div class="card shadow-sm">
                                    <img src="${data.sample_image.image_url}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Sample Image">
                                    <div class="card-body p-2 text-center">
                                        <button class="btn btn-sm btn-primary me-2 edit-sample" data-id="${data.sample_image.id}">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger remove-sample" data-id="${data.sample_image.id}">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                        imagePreviewContainer.insertAdjacentHTML('beforeend', newImageHtml);

                        // Close the modal and reset the form
                        const modal = bootstrap.Modal.getInstance(document.getElementById('addSampleImageModal'));
                        modal.hide();
                        this.reset();
                        document.getElementById('newSamplePreview').innerHTML = '';
                        
                        alert('Sample image added successfully');
                    } else {
                        alert('Error adding sample image: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error adding sample image. Please try again.');
                })
                .finally(() => {
                    submitButton.innerHTML = originalText;
                    submitButton.disabled = false;
                });
            });
        }

        // Preview new sample image before upload
        const newSampleImage = document.getElementById('newSampleImage');
        if (newSampleImage) {
            newSampleImage.addEventListener('change', function(event) {
                const file = event.target.files[0];
                const previewContainer = document.getElementById('newSamplePreview');

                if (file) {
                    if (file.size > 10 * 1024 * 1024) {
                        alert("File size must be less than 10MB");
                        this.value = ''; // Clear the file input
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewContainer.innerHTML = `
                            <div class="text-center">
                                <img src="${e.target.result}" class="img-fluid" style="max-height: 150px;">
                                <p class="mt-2 text-muted">${file.name}</p>
                            </div>
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewContainer.innerHTML = '';
                }
            });
        }
    });
</script>
<script>
// Global variables for variations
let newVariations = [];
let isEditing = false;

document.addEventListener("DOMContentLoaded", function () {
    const zoneIdToName = @json($zones->pluck('zones','id'));
    const showFormBtn = document.getElementById("showVariationFormBtn");
    const variationForm = document.getElementById("variationForm");
    const cancelFormBtn = document.getElementById("cancelVariationBtn");
    const saveVariationBtn = document.getElementById("saveVariationBtn");
    const newVariationsTableContainer = document.getElementById("newVariationsTableContainer");
    const newVariationsTableBody = document.getElementById("newVariationsTableBody");

    const variationNameInput = document.getElementById("variationNameInput");
    const variationValueInput = document.getElementById("variationValueInput");
    const variationPriceInput = document.getElementById("variationPriceInput");
    const variationImageInput = document.getElementById("variationImage");
    const variationImagePreview = document.getElementById("variationImagePreview");
    const editingVariationId = document.getElementById("editingVariationId");
    const variationFormTitle = document.getElementById("variationFormTitle");

    // Show variation form for adding new variation
    showFormBtn.addEventListener("click", () => {
        isEditing = false;
        editingVariationId.value = "";
        variationFormTitle.textContent = "Add New Variation";
        clearForm();
        variationForm.style.display = "block";
        showFormBtn.style.display = "none";
    });

    // Cancel and hide variation form
    cancelFormBtn.addEventListener("click", () => {
        clearForm();
        hideForm();
    });

    // Save variation (either new or edit existing)
    saveVariationBtn.addEventListener("click", () => {
        const name = variationNameInput.value;
        const value = variationValueInput.value;
        const price = (variationPriceInput && variationPriceInput.value) ? variationPriceInput.value : '0';
        const imageFile = variationImageInput.files[0];

        const zonePrices = {};
        document.querySelectorAll('#variationZonePricing .variation-zone-checkbox').forEach(cb => {
            if (cb.checked) {
                const priceField = cb.closest('.form-check').querySelector('.zone-price-field');
                const zid = cb.getAttribute('data-zone-id');
                zonePrices[zid] = (priceField && priceField.value !== '' && priceField.value !== null) ? priceField.value : '1.0';
            }
        });

        if (!name || !value) {
            alert("Please fill in variation type and value.");
            return;
        }

        if (isEditing) {
            // Handle editing existing variation
            const variationId = editingVariationId.value;
            updateExistingVariation(variationId, name, value, imageFile);
        } else {
            // Handle adding new variation
            addNewVariation(name, value, price, zonePrices, imageFile);
        }
    });

    // Handle edit existing variation buttons
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('edit-variation') || e.target.closest('.edit-variation')) {
            const button = e.target.classList.contains('edit-variation') ? e.target : e.target.closest('.edit-variation');
            const variationId = button.getAttribute('data-variation-id');
            const variationType = button.getAttribute('data-variation-type');
            const variationValue = button.getAttribute('data-variation-value');
            const variationPrice = button.getAttribute('data-variation-price');
            const variationZonePrices = JSON.parse(button.getAttribute('data-variation-zone-prices') || '{}');
            const variationImage = button.getAttribute('data-variation-image');

            isEditing = true;
            editingVariationId.value = variationId;
            variationFormTitle.textContent = "Edit Variation";
            
            // Populate form
            variationNameInput.value = variationType;
            variationValueInput.value = variationValue;
            if (variationPriceInput) variationPriceInput.value = variationPrice;
            
            // Populate zone pricing
            document.querySelectorAll('#variationZonePricing .variation-zone-checkbox').forEach(cb => {
                const zoneId = cb.getAttribute('data-zone-id');
                const priceContainer = cb.closest('.form-check').querySelector('.zone-price-input');
                const priceField = cb.closest('.form-check').querySelector('.zone-price-field');
                
                if (variationZonePrices[zoneId]) {
                    cb.checked = true;
                    if (priceContainer) priceContainer.classList.remove('d-none');
                    if (priceField) {
                        priceField.value = variationZonePrices[zoneId];
                    }
                } else {
                    cb.checked = false;
                    if (priceContainer) priceContainer.classList.add('d-none');
                    if (priceField) {
                        priceField.value = '';
                    }
                }
            });
            
            // Show existing image if available
            if (variationImage) {
                variationImagePreview.innerHTML = `
                    <img src="/storage/${variationImage}" class="img-thumbnail" style="max-height: 100px;" alt="Current Image">
                    <p class="mt-2 text-muted">Current image (select new image to replace)</p>
                `;
            } else {
                variationImagePreview.innerHTML = "";
            }

            variationForm.style.display = "block";
            showFormBtn.style.display = "none";
        }
    });

    // Handle delete variation buttons
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('delete-variation') || e.target.closest('.delete-variation')) {
            const button = e.target.classList.contains('delete-variation') ? e.target : e.target.closest('.delete-variation');
            const variationId = button.getAttribute('data-variation-id');
            
            if (confirm('Are you sure you want to delete this variation?')) {
                deleteVariation(variationId);
            }
        }
    });

    // Add new variation to the list
    function addNewVariation(name, value, price, zonePrices, imageFile) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const imageData = e.target.result;
            
            const newVariation = {
                id: 'new_' + Date.now(), // Temporary ID for new variations
                name: name,
                value: value,
                price: price || '0',
                zonePrices: zonePrices || {},
                image: imageData,
                imageFile: imageFile
            };

            newVariations.push(newVariation);
            renderNewVariationsTable();
            clearForm();
            hideForm();
        };

        if (imageFile) {
            reader.readAsDataURL(imageFile);
        } else {
            const newVariation = {
                id: 'new_' + Date.now(),
                name: name,
                value: value,
                price: price || '0',
                zonePrices: zonePrices || {},
                image: null,
                imageFile: null
            };

            newVariations.push(newVariation);
            renderNewVariationsTable();
            clearForm();
            hideForm();
        }
    }

    // Update existing variation via AJAX
    function updateExistingVariation(variationId, name, value, imageFile) {
        const price = (variationPriceInput && variationPriceInput.value) ? variationPriceInput.value : '0';
        
        // Collect zone pricing data for this variation
        const zonePrices = {};
        document.querySelectorAll('#variationZonePricing .variation-zone-checkbox').forEach(cb => {
            if (cb.checked) {
                const priceField = cb.closest('.form-check').querySelector('.zone-price-field');
                const zid = cb.getAttribute('data-zone-id');
                zonePrices[zid] = (priceField && priceField.value !== '' && priceField.value !== null) ? priceField.value : '1.0';
            }
        });

        const formData = new FormData();
        formData.append('variation_type', name);
        formData.append('variation_value', value);
        formData.append('variation_price', price);
        formData.append('zone_prices', JSON.stringify(zonePrices));
        if (imageFile) {
            formData.append('image', imageFile);
        }
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        formData.append('_method', 'PUT');

        fetch(`/product-variations/${variationId}`, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Variation updated successfully!');
                // Update the row in the table instead of reloading
                updateVariationRow(variationId, name, value, price, zonePrices, imageFile);
                clearForm();
                hideForm();
            } else {
                alert('Error updating variation: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating variation. Please try again.');
        });
    }

    // Update variation row in the table
    function updateVariationRow(variationId, name, value, price, zonePrices, imageFile) {
        const row = document.querySelector(`tr[data-variation-id="${variationId}"]`);
        if (row) {
            // Update basic fields
            row.cells[0].textContent = name;
            row.cells[1].textContent = value;
            row.cells[3].textContent = '₹' + parseFloat(price || 0).toFixed(2);
            
            // Update zone pricing display
            const zoneIds = Object.keys(zonePrices || {});
            const zonePricesHtml = zoneIds.length
                ? zoneIds.map(zid => {
                    const raw = zonePrices[zid];
                    const isMultiplier = (raw === '' || raw === null || raw == 1 || raw == '1' || raw == 1.0 || raw == '1.0');
                    const finalVal = isMultiplier ? parseFloat(price || 0) * 1.0 : parseFloat(raw || 0);
                    const zname = zoneIdToName && zoneIdToName[zid] ? zoneIdToName[zid] : zid;
                    return `<div>${zname}: ₹${finalVal.toFixed(2)}</div>`;
                }).join('')
                : '';
            row.cells[4].innerHTML = zonePricesHtml || '<span class="text-muted">--</span>';
            
            // Update data attributes for future edits
            const editBtn = row.querySelector('.edit-variation');
            if (editBtn) {
                editBtn.setAttribute('data-variation-price', price);
                editBtn.setAttribute('data-variation-zone-prices', JSON.stringify(zonePrices));
            }
        }
    }

    // Delete variation via AJAX
    function deleteVariation(variationId) {
        fetch(`/product-variations/${variationId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the row from the table
                const row = document.querySelector(`tr[data-variation-id="${variationId}"]`);
                if (row) {
                    row.remove();
                }
                alert('Variation deleted successfully!');
            } else {
                alert('Error deleting variation: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting variation. Please try again.');
        });
    }

    // Render new variations table
    function renderNewVariationsTable() {
        if (newVariations.length === 0) {
            newVariationsTableContainer.style.display = "none";
            return;
        }

        newVariationsTableContainer.style.display = "block";
        let html = "";

        newVariations.forEach((variation, index) => {
            const basePrice = parseFloat(variation.price || 0);
            const zoneIds = Object.keys(variation.zonePrices || {});
            const zonePricesHtml = zoneIds.length
                ? zoneIds.map(zid => {
                    const raw = variation.zonePrices[zid];
                    const isMultiplier = (raw === '' || raw === null || raw == 1 || raw == '1' || raw == 1.0 || raw == '1.0');
                    const finalVal = isMultiplier ? basePrice * 1.0 : parseFloat(raw || 0);
                    const zname = zoneIdToName && zoneIdToName[zid] ? zoneIdToName[zid] : zid;
                    return `<div>${zname}: ${finalVal.toFixed(2)}</div>`;
                }).join('')
                : '';
            html += `
                <tr>
                    <td>${variation.name}</td>
                    <td>${variation.value}</td>
                    <td>
                        ${variation.image ? `<img src="${variation.image}" class="img-thumbnail" style="height: 60px; width: 60px; object-fit: cover;">` : '<span class="text-muted">No image</span>'}
                    </td>
                    <td>${basePrice.toFixed(2)}</td>
                    <td>${zonePricesHtml}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeNewVariation(${index})">
                            <i class="fas fa-trash"></i> Remove
                        </button>
                    </td>
                </tr>
            `;
        });

        newVariationsTableBody.innerHTML = html;
    }

    // Remove new variation from list
    window.removeNewVariation = function (index) {
        newVariations.splice(index, 1);
        renderNewVariationsTable();
    };

    // Clear form inputs
    function clearForm() {
        variationNameInput.value = "";
        variationValueInput.value = "";
        if (variationPriceInput) variationPriceInput.value = '';
        variationImageInput.value = "";
        variationImagePreview.innerHTML = "";
        editingVariationId.value = "";
        document.querySelectorAll('#variationZonePricing .variation-zone-checkbox').forEach(cb => {
            cb.checked = false;
            const priceContainer = cb.closest('.form-check').querySelector('.zone-price-input');
            const priceField = cb.closest('.form-check').querySelector('.zone-price-field');
            if (priceContainer) priceContainer.classList.add('d-none');
            if (priceField) priceField.value = '';
        });
    }

    // Hide form
    function hideForm() {
        variationForm.style.display = "none";
        showFormBtn.style.display = "inline-block";
    }

    // Preview variation image
    window.previewVariationImage = function (event) {
        const file = event.target.files[0];
        if (file) {
            if (file.size > 10 * 1024 * 1024) {
                alert("File size must be less than 10MB");
                event.target.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                variationImagePreview.innerHTML = `
                    <img src="${e.target.result}" class="img-thumbnail" style="max-height: 100px;" alt="Preview">
                `;
            };
            reader.readAsDataURL(file);
        }
    };

    // Zone pricing toggles for variation
    document.querySelectorAll('#variationZonePricing .variation-zone-checkbox').forEach(cb => {
        cb.addEventListener('change', function() {
            const priceContainer = this.closest('.form-check').querySelector('.zone-price-input');
            const priceField = this.closest('.form-check').querySelector('.zone-price-field');
            const isChecked = this.checked;
            if (priceContainer) priceContainer.classList.toggle('d-none', !isChecked);
            if (isChecked) {
                if (priceField && (!priceField.value || priceField.value === '0')) {
                    priceField.value = '1.0';
                }
            } else {
                if (priceField) {
                    priceField.value = '';
                }
            }
        });
    });

    // Handle variation pricing save buttons
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('save-variation-pricing') || e.target.closest('.save-variation-pricing')) {
            const button = e.target.classList.contains('save-variation-pricing') ? e.target : e.target.closest('.save-variation-pricing');
            const variationId = button.getAttribute('data-variation-id');
            saveVariationPricing(variationId);
        }
    });

    // Function to save variation pricing
    function saveVariationPricing(variationId) {
        console.log('Saving variation pricing for ID:', variationId);
        
        const row = document.querySelector(`tr[data-variation-id="${variationId}"]`);
        if (!row) {
            console.error('Row not found for variation ID:', variationId);
            return;
        }

        const basePrice = parseFloat(row.querySelector('.variation-base-price').value) || 0;
        const zonePrices = {};

        // Collect zone prices
        row.querySelectorAll('.variation-zone-price').forEach(input => {
            const zoneId = input.getAttribute('data-zone-id');
            const price = input.value.trim();
            if (price !== '') {
                zonePrices[zoneId] = parseFloat(price);
            }
        });

        console.log('Collected data:', { basePrice, zonePrices });

        // Prepare data for API
        const formData = new FormData();
        formData.append('variation_id', variationId);
        formData.append('base_price', basePrice);
        formData.append('zone_prices', JSON.stringify(zonePrices));
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

        // Show loading state
        const button = row.querySelector('.save-variation-pricing');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        button.disabled = true;

        console.log('Sending request to:', `/variations/${variationId}/pricing`);

        // Send request to update variation pricing
        fetch(`/variations/${variationId}/pricing`, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                // Show success message
                button.innerHTML = '<i class="fas fa-check"></i> Saved!';
                button.classList.remove('btn-success');
                button.classList.add('btn-outline-success');
                
                // Reset button after 2 seconds
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.classList.remove('btn-outline-success');
                    button.classList.add('btn-success');
                    button.disabled = false;
                }, 2000);

                // Update the main variations table if it exists
                updateMainVariationsTable(variationId, basePrice, zonePrices);
            } else {
                throw new Error(data.message || 'Failed to save pricing');
            }
        })
        .catch(error => {
            console.error('Error saving variation pricing:', error);
            alert('Error saving variation pricing: ' + error.message);
            
            // Reset button
            button.innerHTML = originalText;
            button.disabled = false;
        });
    }

    // Function to update main variations table
    function updateMainVariationsTable(variationId, basePrice, zonePrices) {
        const mainRow = document.querySelector(`tr[data-variation-id="${variationId}"]`);
        if (!mainRow) return;

        // Update base price display
        const priceCell = mainRow.querySelector('td:nth-child(4)');
        if (priceCell) {
            priceCell.innerHTML = `₹${parseFloat(basePrice).toFixed(2)}`;
        }

        // Update zone pricing display
        const zonePricingCell = mainRow.querySelector('td:nth-child(5)');
        if (zonePricingCell && Object.keys(zonePrices).length > 0) {
            let zonePricingHtml = '';
            Object.entries(zonePrices).forEach(([zoneId, price]) => {
                const zoneName = document.querySelector(`th[data-zone-id="${zoneId}"]`)?.textContent || `Zone #${zoneId}`;
                zonePricingHtml += `<div>${zoneName}: ₹${parseFloat(price).toFixed(2)}</div>`;
            });
            zonePricingCell.innerHTML = zonePricingHtml;
        }
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const originalPrice = parseFloat(document.getElementById('originalPrice').value) || 0;
    const discountInput = document.getElementById('clearanceDiscount');
    const priceInput = document.getElementById('clearancePrice');

    // When discount changes, update price
    discountInput.addEventListener('input', function() {
        const discount = parseFloat(this.value) || 0;
        if (discount >= 0 && discount <= 100) {
            priceInput.value = (originalPrice * (1 - discount / 100)).toFixed(2);
        }
    });

    // When price changes, update discount
    priceInput.addEventListener('input', function() {
        const price = parseFloat(this.value) || 0;
        if (price >= 0 && originalPrice > 0) {
            discountInput.value = (100 - (price / originalPrice) * 100).toFixed(2);
        }
    });

    // Save button logic (you can adjust this to submit via AJAX or update a hidden field in your form)
    document.getElementById('saveClearanceBtn').addEventListener('click', function() {
        let clearancePrice = priceInput.value;
        let productId = "{{ $product->id }}";

        fetch(`/products/${productId}/clearance-price`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({ clearance_price: clearancePrice })
        })
        .then(response => response.json()
            .then(data => ({ status: response.status, ok: response.ok, body: data }))
        )
        .then(({ status, ok, body }) => {
            if (ok && body.success) {
                document.getElementById('hiddenClearancePrice').value = clearancePrice;
                var modalEl = document.getElementById('clearanceModal');
                var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.hide();
                // After modal is hidden, force cleanup
                setTimeout(function() {
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    var backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) backdrop.parentNode.removeChild(backdrop);
                    document.getElementById('mainHeading').focus();
                }, 500);
            } else {
                alert('Server error: ' + (body.message || JSON.stringify(body)));
                console.error('Server error:', body);
            }
        })
        .catch(error => {
            alert('Network/JS error: ' + error);
            console.error('Network/JS error:', error);
        });
    });
});
</script>

@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    console.log('DOM Content Loaded - Initializing adhesive and zone pricing features');

    // Adhesive Selection
    const openBtn = document.getElementById("openAdhesiveModal");
    const modalEl = document.getElementById("adhesiveModal");
    const saveBtn = document.getElementById("saveAdhesives");
    const selectedList = document.getElementById("selectedAdhesivesList");
    const productForm = document.getElementById("productForm");
    const adhesiveModal = new bootstrap.Modal(modalEl);

    console.log('Adhesive elements:', {
        openBtn: openBtn,
        modalEl: modalEl,
        saveBtn: saveBtn,
        selectedList: selectedList,
        productForm: productForm
    });

    // Store selected adhesives
    let selectedAdhesives = new Set();

    // Initialize selected adhesives from existing data
    document.querySelectorAll('.adhesive-checkbox:checked').forEach(checkbox => {
        selectedAdhesives.add(checkbox.value);
        console.log('Initial adhesive selected:', checkbox.value);
    });

    // Open modal
    if (openBtn) {
        openBtn.addEventListener("click", () => {
            console.log('Opening adhesive modal');
            // Reset checkboxes to match current selection before showing modal
            document.querySelectorAll('.adhesive-checkbox').forEach(checkbox => {
                checkbox.checked = selectedAdhesives.has(checkbox.value);
            });
            adhesiveModal.show();
        });
    }

    // Handle checkbox changes
    document.querySelectorAll('.adhesive-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            console.log('Adhesive checkbox changed:', this.value, this.checked);
            if (this.checked) {
                selectedAdhesives.add(this.value);
            } else {
                selectedAdhesives.delete(this.value);
            }
            console.log('Current selected adhesives:', Array.from(selectedAdhesives));
        });
    });

    // Save selection
    if (saveBtn) {
        saveBtn.addEventListener("click", function () {
            console.log('Saving adhesive selection');
            selectedList.innerHTML = "";
            
            // Remove any existing adhesive_id inputs
            const existingInputs = productForm.querySelectorAll('input[name="adhesive_id[]"]');
            existingInputs.forEach(input => input.remove());
            
            // Create hidden input for form submission
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'adhesive_id[]';
            hiddenInput.value = Array.from(selectedAdhesives).join(',');
            productForm.appendChild(hiddenInput);

            console.log('Created hidden input with value:', hiddenInput.value);

            // Update visual display
            selectedAdhesives.forEach(id => {
                const label = document.querySelector(`label[for="adhesive_${id}"]`);
                if (label) {
                    const badge = document.createElement("span");
                    badge.className = "badge bg-primary me-1 mb-1";
                    badge.innerText = label.innerText;
                    selectedList.appendChild(badge);
                }
            });

            adhesiveModal.hide();
        });
    } else {
        console.error('Save button not found');
    }

    // Zone Pricing
    const enableManualPricing = document.getElementById('enableManualPricing');
    const zoneCheckboxes = document.querySelectorAll('.zone-checkbox');

    console.log('Zone pricing elements:', {
        enableManualPricing: enableManualPricing,
        zoneCheckboxes: zoneCheckboxes.length
    });

    // Handle manual pricing toggle
    if (enableManualPricing) {
        enableManualPricing.addEventListener('change', function() {
            console.log('Manual pricing toggled:', this.checked);
            const isEnabled = this.checked;
            zoneCheckboxes.forEach(checkbox => {
                checkbox.disabled = !isEnabled;
                console.log('Zone checkbox state updated:', checkbox.id, 'enabled:', !checkbox.disabled);
                
                if (!isEnabled) {
                    checkbox.checked = false;
                    const priceInput = document.getElementById('zone_price_' + checkbox.id.split('_')[1]);
                    if (priceInput) {
                        priceInput.classList.add('d-none');
                        const priceField = priceInput.querySelector('input[type="number"]');
                        if (priceField) {
                            priceField.value = '';
                            console.log('Cleared price for zone:', checkbox.id);
                        }
                    }
                }
            });
        });

        // Trigger change event on load
        console.log('Triggering initial manual pricing state');
        enableManualPricing.dispatchEvent(new Event('change'));
    }

    // Handle zone checkbox changes
    zoneCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const zoneId = this.id.split('_')[1];
            const priceInputDiv = document.getElementById('zone_price_' + zoneId);
            const priceField = priceInputDiv.querySelector('input[type="number"]');
            if (this.checked) {
                priceInputDiv.classList.remove('d-none');
                if (!priceField.value || priceField.value === '0') {
                    priceField.value = '1.0';
                }
            } else {
                priceInputDiv.classList.add('d-none');
                priceField.value = '';
            }
        });
    });

    // Initialize state
    if (enableManualPricing) {
        console.log('Initializing zone pricing state');
        const isEnabled = enableManualPricing.checked;
        zoneCheckboxes.forEach(checkbox => {
            checkbox.disabled = !isEnabled;
            if (checkbox.checked) {
                const zoneId = checkbox.id.split('_')[1];
                const priceInput = document.getElementById('zone_price_' + zoneId);
                if (priceInput) {
                    priceInput.classList.remove('d-none');
                    const priceField = priceInput.querySelector('input[type="number"]');
                    if (priceField) {
                        console.log('Initialized price input for zone:', zoneId);
                    }
                }
            }
        });
    }

    // Add form submission logging
    if (productForm) {
        productForm.addEventListener('submit', function(e) {
            console.log('Form submitted');
            // Ensure no nameless controls are marked required (prevents browser validation error)
            const allControls = productForm.querySelectorAll('input, select, textarea');
            allControls.forEach(el => {
                if (!el.name || el.name.trim() === '') {
                    el.removeAttribute('required');
                }
            });
            console.log('Selected adhesives:', Array.from(selectedAdhesives));
            
            // Add new variations to form data
            if (newVariations.length > 0) {
                newVariations.forEach((variation, index) => {
                    // Create hidden inputs for new variations
                    const nameInput = document.createElement('input');
                    nameInput.type = 'hidden';
                    nameInput.name = `new_variations[${index}][name]`;
                    nameInput.value = variation.name;
                    productForm.appendChild(nameInput);

                    const valueInput = document.createElement('input');
                    valueInput.type = 'hidden';
                    valueInput.name = `new_variations[${index}][value]`;
                    valueInput.value = variation.value;
                    productForm.appendChild(valueInput);

                    // Variation base price
                    const varPriceInput = document.createElement('input');
                    varPriceInput.type = 'hidden';
                    varPriceInput.name = `new_variations[${index}][price]`;
                    varPriceInput.value = variation.price || '';
                    productForm.appendChild(varPriceInput);

                    // Variation zone prices (submit as nested fields)
                    const zonePrices = variation.zonePrices || {};
                    Object.keys(zonePrices).forEach((zid) => {
                        const zp = document.createElement('input');
                        zp.type = 'hidden';
                        zp.name = `new_variations[${index}][zone_prices][${zid}]`;
                        zp.value = zonePrices[zid];
                        productForm.appendChild(zp);
                    });

                    // Handle image file if exists
                    if (variation.imageFile) {
                        const imageInput = document.createElement('input');
                        imageInput.type = 'file';
                        imageInput.name = `new_variations[${index}][image]`;
                        imageInput.style.display = 'none';
                        // Create a new FileList-like object
                        const dt = new DataTransfer();
                        dt.items.add(variation.imageFile);
                        imageInput.files = dt.files;
                        productForm.appendChild(imageInput);
                    }
                });
            }
            
            // Log zone prices
            const zonePrices = {};
            zoneCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    const zoneId = checkbox.id.split('_')[1];
                    const priceInput = document.getElementById('zone_price_' + zoneId);
                    if (priceInput) {
                        const priceField = priceInput.querySelector('input[type="number"]');
                        if (priceField) {
                            zonePrices[zoneId] = priceField.value;
                        }
                    }
                }
            });
            console.log('Zone prices:', zonePrices);
            console.log('New variations to be saved:', newVariations);
        });
    }
});
</script>
@endpush


