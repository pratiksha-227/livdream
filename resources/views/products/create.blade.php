@extends('layouts.app')
@section('content')

<style>
    /* Green E-commerce Toggle Styling */
    #isEcommerce:checked {
        background-color: #198754 !important;
        border-color: #198754 !important;
    }
    
    #isEcommerce:focus {
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
    }
    
    .form-check-input:checked[type=checkbox] {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M6 10l3 3l6-6'/%3e%3c/svg%3e");
    }
    
    .badge.bg-success {
        animation: fadeIn 0.3s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateX(-10px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    /* Disabled non-ecommerce fields styling */
    .non-ecommerce-field.disabled {
        opacity: 0.5;
        pointer-events: none;
        position: relative;
    }
    
    .non-ecommerce-field.disabled::after {
        content: "Disabled for E-commerce";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(255, 193, 7, 0.9);
        color: #000;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: bold;
        z-index: 10;
        display: none;
    }
</style>

<div class="container-fluid">
    <div class="d-flex flex-row justify-content-between align-items-center mb-4">
        <h2 class="text-primary fw-bold mb-0">Create New Product</h2>
        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="form-check form-switch">
                                    <input class="form-check-input bg-success border-success" type="checkbox" id="isEcommerce" name="is_ecommerce" value="1" style="width: 3em; height: 1.5em;">
                                    <label class="form-check-label fw-bold text-success ms-2" for="isEcommerce" style="font-size: 1.1rem;">
                                        <i class="fas fa-shopping-cart me-2"></i>E-commerce Product
                                    </label>
                                </div>
                             
                            </div>
                            
        </div>

    </div>
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
        @csrf
        <div class="row g-4">
            <!-- Left Column -->
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm border-0 h-100" style="border-radius: 1rem;">
                    <div class="card-body p-4">
                        <h5 class="text-primary fw-bold mb-4">Product Details</h5>
                        <!-- Product Image Upload -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Product Image</label>
                            <div class="border border-2 border-primary rounded-3 text-center py-4" style="cursor:pointer; border-style: dashed !important;">
                                <input type="file" class="form-control d-none" id="productImage" name="product_image" accept="image/*" onchange="previewImage(event)">
                                <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                <p class="mb-1">Drag your file or <a href="#" onclick="document.getElementById('productImage').click(); return false;">browse</a></p>
                                <small class="text-muted">Max 10 MB files are allowed</small>
                                <div id="imagePreview" class="mt-3"></div>
                            </div>
                        </div>
                        <!-- Company -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Company<span class="text-danger">*</span></label>
                            <select name="company_id" class="form-select" required>
                                <option value="" disabled selected>Select Company</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Category -->
                        <div class="mb-3 non-ecommerce-field">
                            <label class="form-label fw-bold">Category<span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required id="categorySelect">
                                <option value="" disabled selected>Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- PDF Name -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">PDF Name</label>
                            <input type="text" name="pdf_name" class="form-control">
                        </div>
                        <!-- Product Name -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Product Name<span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                     
                        <!-- Product Code -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Product Code</label>
                            <input type="text" name="product_code" class="form-control">
                        </div>

                        <!-- E-commerce Product Toggle with Green Color -->
                       

                        <!-- E-commerce Product Description (Only shown when E-commerce is enabled) -->
                        <div class="mb-4" id="ecommerceDescriptionSection" style="display: none;">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="fas fa-align-left me-2"></i>E-commerce Product Description</h6>
                                </div>
                                <div class="card-body">
                                    <label class="form-label fw-bold">Product Description</label>
                                    <textarea 
                                        name="product_description" 
                                        id="product_description" 
                                        class="form-control" 
                                        rows="6" 
                                        placeholder="Enter detailed product description for e-commerce listing..."></textarea>
                                    <small class="text-muted">This description will be displayed on the e-commerce platform</small>
                                </div>
                            </div>
                        </div>

                        <!-- Application Areas -->
                        <div class="non-ecommerce-field">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Application Areas</label>
                                <button type="button" class="btn btn-outline-primary w-100" id="openApplicationAreaModal">
                                    Select Application Areas
                                </button>
                                <div id="selectedApplicationAreasList" class="mt-2"></div>
                            </div>
                        </div>

                        <!-- Product Size -->
                        <div class="non-ecommerce-field">
                            <h6 class="text-primary fw-bold mt-4 mb-3">Product Size</h6>
                            <div class="row g-2 mb-3">
                                <div class="col-4">
                                    <label class="form-label">Length</label>
                                    <input type="number" name="length" class="form-control" value="0">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Width</label>
                                    <input type="number" name="width" class="form-control" value="0">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Thickness</label>
                                    <input type="number" name="thickness" class="form-control" value="0">
                                </div>
                            </div>
                        </div>

                        <!-- Unit and Parameters -->
                        <div class="non-ecommerce-field">
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Unit</label>
                                    <select name="unit" class="form-select">
                                        @foreach(['ft'=>'Foot','m'=>'Meter','cm'=>'Centimeter','mm'=>'Millimeter','inch'=>'Inch'] as $code => $label)
                                            <option value="{{ $code }}">{{ $label }} ({{ $code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Add Parameter</label>
                                    <button type="button" id="custom-params-button" class="btn btn-outline-primary w-100">
                                        <i class="fas fa-plus me-2"></i>Add Parameter
                                    </button>
                                    <div id="custom-params-container" class="mt-3"></div>
                                </div>
                            </div>
                        </div>
                        <!-- Product Variation Header -->
                        <div class="row align-items-center mt-4 mb-3">
                            <div class="col">
                                <h6 class="text-primary fw-bold mb-0">Product Variation</h6>
                            </div>
                            <div class="col-auto">
                                <button type="button" class="btn btn-outline-primary" id="showVariationFormBtn">Add</button>
                            </div>
                        </div>

                        <!-- Variation Form (hidden by default) -->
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
                                           
                                            <label for="variationNameInput" class="form-label">Variation Type</label>
                                            <input list="variationOptions"
                                                name="variations[0][type]"
                                                id="variationNameInput"
                                                class="form-control"
                                                placeholder="Enter or Select Variation">


                                                <datalist id="variationOptions">
                                                    <option value="Color">
                                                    <option value="Size">
                                                </datalist>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label fw-bold">Variation Value</label>
                                            <input type="text" class="form-control" placeholder="Enter Value" id="variationValueInput" name="variations[0][value]">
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
                                        <input type="number" min="0" step="0.01" class="form-control" id="variationPriceInput"
                                         placeholder="Enter base price for this variation" name="variations[0][price]">
                                    </div>

                                    <!-- Variation Image -->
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
                                                    id="variation_zone_{{ $zone->id }}"
                                                    data-zone-id="{{ $zone->id }}">
                                                <label class="form-check-label fw-bold" for="variation_zone_{{ $zone->id }}">
                                                    {{ $zone->zones }}
                                                </label>
                                                <div class="mt-2 ms-4 variation-zone-price-input d-none" id="variation_zone_price_{{ $zone->id }}">
                                                    <div class="row g-2">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Price</label>
                                                            <input type="number" min="0" step="0.01" class="form-control variation-zone-price-field" placeholder="Enter price"
                                                            name="variations[0][zone_prices][{{ $zone->id }}]">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="mb-3 mt-4">
                                        <button type="button" class="btn btn-primary" id="saveVariationBtn">
                                            <i class="fas fa-save"></i> Save Variation
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Variation List Table -->
                        <div id="variationListTableContainer" class="mb-3"></div>

                    </div>
                </div>
            </div>
            <!-- Right Column -->
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm border-0 h-100" style="border-radius: 1rem;">
                    <div class="card-body p-4">
                        <!-- Adhesive -->
                        <div class="mb-4 non-ecommerce-field">
                            <label class="form-label fw-bold">Adhesive</label>
                            <button type="button" class="btn btn-outline-primary w-100" id="openAdhesiveModal">
                                Select Adhesives
                            </button>
                            <div id="selectedAdhesivesList" class="mt-2"></div>
                        </div>

                        <!-- GST, Warranty, Pricing -->
                        <!-- GST -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">GST Applied (%)</label>
                            <input type="text" name="gst_percentage" class="form-control">
                        </div>
                        <!-- Warranty -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Warranty Period</label>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <input type="number" name="warranty_period" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <select name="warranty_type" class="form-select">
                                        <option value="months">Months</option>
                                        <option value="years">Years</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                       <!-- Purchase Cost, Selling Price, Discount Price -->
                        <div class="row g-2 ">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Purchase Code<span class="text-danger">*</label>
                                <div class="input-group">
                                    <input type="text" name="purchase_code" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Purchase Cost<span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="purchase_cost" class="form-control" min="0" value="0" required>
                                </div>
                            </div>
                          
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Display Code</label>
                                <div class="input-group">
                                    <input type="text" name="display_code" class="form-control" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Display Cost</label>
                                <div class="input-group">
                                    <input type="number" name="display_cost" class="form-control" min="0" value="0" >
                                </div>
                            </div>
                          
                         
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Selling Code<span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="selling_code" class="form-control"  required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Selling Cost<span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="selling_price" class="form-control" min="0" value="0" required>
                                </div>
                            </div>
                            
                        </div>
                        <div class="col-md-6">
                                <label class="form-label fw-bold">Discount Price</label>
                                <div class="input-group">
                                    <input type="number" name="discount_price" class="form-control" min="0" value="0" >
                                </div>
                        </div>
                        <div class="mb-4">
                            <label class="text-primary fw-bold d-block mb-2">Zone-Wise Pricing</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="enableManualPricing">
                                <label class="form-check-label fw-bold" for="enableManualPricing">Enable Manual Pricing</label>
                            </div>
                            @foreach($zones as $zone)
                                <div class="form-check mb-2">
                                    <input class="form-check-input zone-checkbox"
                                           type="checkbox"
                                           name="zones[{{ $zone->id }}][enabled]"
                                           id="zone_{{ $zone->id }}"
                                           value="1"
                                           {{ old('zones.'.$zone->id.'.enabled') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="zone_{{ $zone->id }}">{{ $zone->zones }}</label>
                                    <div class="mt-2 ms-4 zone-price-input d-none" id="zone_price_{{ $zone->id }}">
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <label class="form-label">Price</label>
                                                <input type="number"
                                                       min="0"
                                                       step="0.01"
                                                       name="zones[{{ $zone->id }}][price]"
                                                       class="form-control final-price"
                                                       placeholder="Enter price"
                                                       value="{{ old('zones.'.$zone->id.'.price', '1.0') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Stock Status Toggles -->
                        <div class="mb-3">
                            <label class="text-primary form-label fw-bold d-block mb-2">Stock Status</label>
                        <div class="row">
                                <div class="col-12 mb-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="stockAvailable" name="stock_available" value="1">
                                        <label class="form-check-label" for="stockAvailable">Stock Available</label>
                                </div>
                            </div>
                                <div class="col-12 mb-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="outOfStock" name="out_of_stock" value="1">
                                        <label class="form-check-label" for="outOfStock">Out of Stock</label>
                                </div>
                            </div>
                                <div class="col-12">
                            <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="backOrder" name="back_order" value="1">
                                        <label class="form-check-label" for="backOrder">Back Order</label>
                            </div>
                        </div>
                    </div>
                </div>

                        <!-- Sample Images -->
                       <!-- Sample Images -->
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
                        <div id="sampleImagePreview" class="mt-3 row"></div>
                    </div>
                            <div id="imagePreviewContainer" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 mt-3 g-3"></div>
                </div>
                </div>
                    <button class="btn btn-primary px-4 py-2" type="submit" form="productForm">Save Product</button>
                </div>

            </div>

                        </div>
    </form>
    <!-- Adhesive Selection Modal -->
    @php $selectedAdhesives = []; @endphp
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
    @php $selectedApplicationAreas = []; @endphp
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
                                       name="application_area_ids[]"
                                       value="{{ $area->id }}"
                                       id="application_area_{{ $area->id }}">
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
</div>

            </div>
<!-- Keep all your existing JS and logic below -->
<script>
// Global variables
let variations = [];
let selectedSampleFiles = [];

// --- Product Image Preview & Drag ---
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    if (file && file.type.startsWith('image/')) {
      const reader = new FileReader();
        reader.onload = e => {
        const img = document.createElement('img');
        img.src = e.target.result;
            img.className = 'img-thumbnail';
                img.style.maxWidth = '200px';
                img.style.maxHeight = '200px';
        preview.appendChild(img);
      };
      reader.readAsDataURL(file);
    }
  }

// --- Sample Images Preview & Drag ---
function previewSampleImages(event) {
    let files = event.target.files;
    // If called from restore, event.target.files may be undefined, so use selectedSampleFiles
    if (!files || files.length === 0) {
        files = selectedSampleFiles;
    }
    const previewContainer = document.getElementById('sampleImagePreview');
    if (files) {
        const fileNames = new Set(selectedSampleFiles.map(f => f.name + '_' + f.size));
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const key = file.name + '_' + file.size;
            if (!fileNames.has(key)) {
                selectedSampleFiles.push(file);
                fileNames.add(key);
            }
        }
    }
    // Re-render all previews
    previewContainer.innerHTML = '';
    selectedSampleFiles.forEach(file => {
        const imgCol = document.createElement('div');
        imgCol.className = 'col-md-4 mb-2';
        imgCol.innerHTML = `<img src="${URL.createObjectURL(file)}" class="img-thumbnail" style="height: 120px; object-fit: cover;" alt="Sample Image Preview">`;
        previewContainer.appendChild(imgCol);
    });
    // Optionally clear the file input so the same file can be selected again
    if (event.target) event.target.value = '';
}

// --- Variation Image Preview & Drag ---
function previewVariationImage(event, previewId = 'variationImagePreview') {
        const file = event.target.files[0];
    const preview = document.getElementById(previewId);
        preview.innerHTML = '';
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.createElement('img');
                img.src = e.target.result;
            img.className = 'img-thumbnail';
                img.style.maxWidth = '200px';
                img.style.maxHeight = '200px';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    }

// Provide Zone ID → Name map for rendering
const zoneIdToName = @json($zones->pluck('zones','id'));

// Global saveVariation function
function saveVariation(name, value, imageUrl, price, zonePrices) {
    console.log('Saving variation:', { name, value, imageUrl, price, zonePrices });
    
    variations.push({ 
        name, 
        value, 
        imageUrl, 
        price: price || '0',
        zonePrices: zonePrices || {}
    });
    
    console.log('Current variations array:', variations);
    renderVariationTable();
    
    // Hide form and show button
    const formDiv = document.getElementById('variationForm');
    const showBtn = document.getElementById('showVariationFormBtn');
    if (formDiv) formDiv.style.display = 'none';
    if (showBtn) showBtn.style.display = 'inline-block';
    
    // Clear form
    clearVariationForm();
    
    // Trigger auto-save
    const form = document.getElementById('productForm');
    if (form) {
        const event = new Event('input');
        form.dispatchEvent(event);
    }
}

// Global renderVariationTable function
function renderVariationTable() {
    const variationListTableContainer = document.getElementById('variationListTableContainer');
    if (!variationListTableContainer) return;
    
    console.log('Rendering variation table with variations:', variations);
    
    if (variations.length === 0) {
        variationListTableContainer.innerHTML = '';
        return;
    }
    
    let table = `<table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th style="width:40px;">#</th>
                <th>Variation Type</th>
                <th>Value</th>
                <th>Image</th>
                <th>Price</th>
                <th>Zone Pricing</th>
                <th>Zone Pricing</th>
                <th style="width:80px;">Actions</th>
            </tr>
        </thead>
        <tbody>`;
    variations.forEach((v, idx) => {
        const basePrice = parseFloat(v.price || 0);
        const zoneIds = Object.keys(v.zonePrices || {});
        const zoneNamesHtml = zoneIds.length
            ? zoneIds.map(zid => `<span class=\"badge bg-secondary me-1\">${zoneIdToName[zid] || zid}</span>`).join(' ')
            : '';
        const zonePricesHtml = zoneIds.length
            ? zoneIds.map(zid => {
                const raw = v.zonePrices[zid];
                const isMultiplier = (raw === '' || raw === null || raw == 1 || raw == '1' || raw == 1.0 || raw == '1.0');
                const finalVal = isMultiplier ? basePrice * 1.0 : parseFloat(raw || 0);
                return `<div>${zoneIdToName[zid] || zid}: ${finalVal.toFixed(2)}</div>`;
            }).join('')
            : '';
        
        console.log(`Variation ${idx + 1}:`, { name: v.name, value: v.value, price: v.price, zonePrices: v.zonePrices, zoneIds });
        
        table += `<tr>
            <td>${idx + 1}</td>
            <td>${v.name}</td>
            <td>${v.value}</td>
            <td>${v.imageUrl ? `<img src="${v.imageUrl}" style="height:40px;width:auto;" class="img-thumbnail" />` : ''}</td>
            <td>${basePrice.toFixed(2)}</td>
            <td>${zoneNamesHtml}</td>
            <td>${zonePricesHtml}</td>
            <td><button type="button" class="btn btn-danger btn-sm remove-variation-table" data-idx="${idx}"><i class="fas fa-trash"></i></button></td>
        </tr>`;
    });
    table += '</tbody></table>';
    variationListTableContainer.innerHTML = table;
    
    // Add remove event listeners
    variationListTableContainer.querySelectorAll('.remove-variation-table').forEach(btn => {
        btn.addEventListener('click', function() {
            const idx = parseInt(this.getAttribute('data-idx'));
            variations.splice(idx, 1);
            renderVariationTable();
        });
    });
}

// Global clearVariationForm function
function clearVariationForm() {
    const variationNameInput = document.getElementById('variationNameInput');
    const variationValueInput = document.getElementById('variationValueInput');
    const variationImageInput = document.getElementById('variationImage');
    
    if (variationNameInput) variationNameInput.selectedIndex = 0;
    if (variationValueInput) variationValueInput.value = '';
    if (variationImageInput) {
        variationImageInput.value = '';
        const preview = document.getElementById('variationImagePreview');
        if (preview) preview.innerHTML = '';
    }
    
    // Clear zone pricing fields
    document.querySelectorAll('.variation-zone-checkbox').forEach(checkbox => {
        checkbox.checked = false;
        const priceContainer = checkbox.closest('.form-check').querySelector('.variation-zone-price-input');
        const priceField = checkbox.closest('.form-check').querySelector('.variation-zone-price-field');
        if (priceContainer) priceContainer.classList.add('d-none');
        if (priceField) {
            priceField.value = '';
            priceField.required = false;
        }
    });
    
    console.log('Variation form cleared');
}

// Main DOMContentLoaded event listener
document.addEventListener('DOMContentLoaded', function() {
    // Product image drag and drop
    const productDropZone = document.querySelector('#productImage').closest('.border');
    const productInput = document.getElementById('productImage');
    if (productDropZone && productInput) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            productDropZone.addEventListener(eventName, e => { e.preventDefault(); e.stopPropagation(); }, false);
        });
        ['dragenter', 'dragover'].forEach(eventName => {
            productDropZone.classList.add('bg-light');
        });
        ['dragleave', 'drop'].forEach(eventName => {
            productDropZone.classList.remove('bg-light');
        });
        productDropZone.addEventListener('drop', function(e) {
            productInput.files = e.dataTransfer.files;
            productInput.dispatchEvent(new Event('change'));
        });
    }

    // Sample images drag and drop
    const sampleDropZone = document.querySelector('#sampleImages').closest('.border');
    const sampleInput = document.getElementById('sampleImages');
    if (sampleDropZone && sampleInput) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            sampleDropZone.addEventListener(eventName, e => { e.preventDefault(); e.stopPropagation(); }, false);
        });
        ['dragenter', 'dragover'].forEach(eventName => {
            sampleDropZone.classList.add('bg-light');
        });
        ['dragleave', 'drop'].forEach(eventName => {
            sampleDropZone.classList.remove('bg-light');
        });
        sampleDropZone.addEventListener('drop', function(e) {
            sampleInput.files = e.dataTransfer.files;
            sampleInput.dispatchEvent(new Event('change'));
        });
    }

    // Variation image drag and drop
    const variationDropZone = document.querySelector('#variationImage').closest('.border');
    const variationInput = document.getElementById('variationImage');
    if (variationDropZone && variationInput) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            variationDropZone.addEventListener(eventName, e => { e.preventDefault(); e.stopPropagation(); }, false);
        });
        ['dragenter', 'dragover'].forEach(eventName => {
            variationDropZone.classList.add('bg-light');
        });
        ['dragleave', 'drop'].forEach(eventName => {
            variationDropZone.classList.remove('bg-light');
        });
        variationDropZone.addEventListener('drop', function(e) {
            variationInput.files = e.dataTransfer.files;
            variationInput.dispatchEvent(new Event('change'));
        });
    }

    // Add Parameter Logic
    const addParamBtn = document.getElementById('custom-params-button');
    const customParamsContainer = document.getElementById('custom-params-container');
    if (addParamBtn && customParamsContainer) {
        addParamBtn.addEventListener('click', function() {
        const paramDiv = document.createElement('div');
        paramDiv.className = 'row mb-2 align-items-center';
        paramDiv.innerHTML = `
            <div class="col-md-5">
                    <input type="text" name="param_names[]" class="form-control" placeholder="Parameter Name">
            </div>
            <div class="col-md-5">
                    <input type="text" name="param_values[]" class="form-control" placeholder="Parameter Value">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm remove-param">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        paramDiv.querySelector('.remove-param').addEventListener('click', function() {
            paramDiv.remove();
        });
            customParamsContainer.appendChild(paramDiv);
        });
    }

    // Add Variation Logic
    const showBtn = document.getElementById('showVariationFormBtn');
    const formDiv = document.getElementById('variationForm');
    const cancelBtn = document.getElementById('cancelVariationBtn');
    const addVariationBtn = document.getElementById('saveVariationBtn');
    const variationNameInput = document.getElementById('variationNameInput');
    const variationValueInput = document.getElementById('variationValueInput');
    const variationImageInput = document.getElementById('variationImage');

    // Show form on Add button click
    if (showBtn && formDiv) {
        showBtn.addEventListener('click', function() {
            formDiv.style.display = 'block';
            showBtn.style.display = 'none';
        });
    }
    // Cancel button hides form and clears fields
    if (cancelBtn && formDiv && showBtn) {
        cancelBtn.addEventListener('click', function() {
            formDiv.style.display = 'none';
            showBtn.style.display = 'inline-block';
            clearVariationForm();
        });
    }

    // Add variation
    if (addVariationBtn) {
        addVariationBtn.addEventListener('click', function() {
            const variationName = variationNameInput.value.trim();
            const variationValue = variationValueInput.value.trim();
            const variationPrice = document.getElementById('variationPriceInput').value || '0';
            
            if (!variationName || !variationValue) {
                alert('Please fill in both variation type and value.');
                return;
            }
            
            let variationImageUrl = '';
            let zonePrices = {};
            
            // Collect zone pricing data
            document.querySelectorAll('.variation-zone-checkbox').forEach(checkbox => {
                if (checkbox.checked) {
                    const zoneId = checkbox.getAttribute('data-zone-id');
                    const priceInput = checkbox.closest('.form-check').querySelector('.variation-zone-price-field');
                    if (priceInput) {
                        const val = priceInput.value;
                        // If empty, send 1.0 as multiplier flag; else send entered value
                        zonePrices[zoneId] = (val === '' || val === null) ? '1.0' : val;
                        console.log(`Zone ${zoneId} price collected: ${zonePrices[zoneId]} (original value: ${val})`);
                    } else {
                        console.log(`No price input found for zone ${zoneId}`);
                    }
                } else {
                    console.log(`Zone ${checkbox.getAttribute('data-zone-id')} not checked`);
                }
            });
            
            console.log('Collected zone prices for variation:', zonePrices);
            
            if (variationImageInput && variationImageInput.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    variationImageUrl = e.target.result;
                    saveVariation(variationName, variationValue, variationImageUrl, variationPrice, zonePrices);
                };
                reader.readAsDataURL(variationImageInput.files[0]);
            } else {
                saveVariation(variationName, variationValue, '', variationPrice, zonePrices);
            }
        });
    }

    // Zone Input Value Show/Hide
    // Handle the main "Enable Manual Pricing" checkbox
    const enableManualPricing = document.getElementById('enableManualPricing');
    if (enableManualPricing) {
        // Initialize the state on page load
        const initializeZonePricing = () => {
            console.log('Initializing zone pricing...');
            const zoneCheckboxes = document.querySelectorAll('.zone-checkbox');
            
            // Check if there's any old form data for zones
            const hasOldZoneData = document.querySelector('input[name^="zones"][name$="[enabled]"]:checked');
            console.log('Has old zone data:', hasOldZoneData);
            
            if (hasOldZoneData) {
                enableManualPricing.checked = true;
                console.log('Setting manual pricing enabled due to old data');
                zoneCheckboxes.forEach(checkbox => {
                    checkbox.disabled = false;
                    if (checkbox.checked) {
                        const zoneId = checkbox.id.split('_')[1];
                        const priceInputDiv = document.getElementById('zone_price_' + zoneId);
                        if (priceInputDiv) {
                            priceInputDiv.classList.remove('d-none');
                            console.log('Showing price input for zone:', zoneId, 'due to old data');
                        }
                    }
                });
            } else {
                // No old data, start with everything disabled
                console.log('No old data, starting with disabled state');
                zoneCheckboxes.forEach(checkbox => {
                    checkbox.disabled = true;
                    checkbox.checked = false;
                });
            }
        };

        // Initialize on page load
        initializeZonePricing();

        enableManualPricing.addEventListener('change', function() {
            console.log('Enable Manual Pricing changed:', this.checked);
            const zoneCheckboxes = document.querySelectorAll('.zone-checkbox');
            
            if (this.checked) {
                // Enable all zone checkboxes
                zoneCheckboxes.forEach(checkbox => {
                    checkbox.disabled = false;
                    console.log('Enabled zone checkbox:', checkbox.id);
                });
            } else {
                // Disable all zone checkboxes and hide their price inputs
                zoneCheckboxes.forEach(checkbox => {
                    checkbox.disabled = true;
                    checkbox.checked = false;
                    const zoneId = checkbox.id.split('_')[1];
                    const priceInputDiv = document.getElementById('zone_price_' + zoneId);
                    if (priceInputDiv) {
                        priceInputDiv.classList.add('d-none');
                        console.log('Hidden price input for zone:', zoneId);
                    }
                });
            }
        });
    }

    // Handle individual zone checkboxes
    document.querySelectorAll('.zone-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            console.log('Zone checkbox changed:', this.id, 'checked:', this.checked);
            const zoneId = this.id.split('_')[1];
            const priceInputDiv = document.getElementById('zone_price_' + zoneId);
            const priceField = priceInputDiv.querySelector('input[type="number"]');
            if (this.checked) {
                priceInputDiv.classList.remove('d-none');
                console.log('Showing price input for zone:', zoneId);
                if (!priceField.value || priceField.value === '0') {
                    priceField.value = '1.0';
                }
                priceField.required = true;
            } else {
                priceInputDiv.classList.add('d-none');
                console.log('Hiding price input for zone:', zoneId);
                priceField.value = '';
                priceField.required = false;
            }
        });
        // Trigger initial state
        checkbox.dispatchEvent(new Event('change'));
    });

    // Stock Option: Only One Selectable
    const stockOptions = ['stockAvailable', 'outOfStock', 'backOrder'];
    stockOptions.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', function() {
                if (this.checked) {
                    stockOptions.filter(x => x !== id).forEach(otherId => {
                        const otherEl = document.getElementById(otherId);
                        if (otherEl) otherEl.checked = false;
                    });
                }
            });
        }
    });

    // E-commerce Toggle Handler
    const isEcommerceToggle = document.getElementById('isEcommerce');
    const ecommerceDescriptionSection = document.getElementById('ecommerceDescriptionSection');
    const productDescriptionTextarea = document.getElementById('product_description');
    const ecommerceStatusBadge = document.getElementById('ecommerceStatusBadge');
    const nonEcommerceFields = document.querySelectorAll('.non-ecommerce-field');
    
    if (isEcommerceToggle && ecommerceDescriptionSection) {
        // Handle toggle change
        isEcommerceToggle.addEventListener('change', function() {
            if (this.checked) {
                // Show e-commerce description section and badge
                ecommerceDescriptionSection.style.display = 'block';
                if (ecommerceStatusBadge) {
                    ecommerceStatusBadge.style.display = 'inline-block';
                }
                // Add green checked color to toggle
                this.style.backgroundColor = '#198754';
                this.style.borderColor = '#198754';
                
                // Disable non-ecommerce fields
                nonEcommerceFields.forEach(field => {
                    field.classList.add('disabled');
                    // Disable all inputs, selects, buttons within
                    field.querySelectorAll('input, select, button, textarea').forEach(el => {
                        el.disabled = true;
                        // Remove required attribute
                        if (el.hasAttribute('required')) {
                            el.setAttribute('data-was-required', 'true');
                            el.removeAttribute('required');
                        }
                    });
                });
                
                console.log('E-commerce enabled - showing description field and disabling standard fields');
            } else {
                // Hide e-commerce description section, badge and clear the description
                ecommerceDescriptionSection.style.display = 'none';
                if (ecommerceStatusBadge) {
                    ecommerceStatusBadge.style.display = 'none';
                }
                if (productDescriptionTextarea) {
                    productDescriptionTextarea.value = '';
                }
                // Reset toggle color
                this.style.backgroundColor = '';
                this.style.borderColor = '';
                
                // Enable non-ecommerce fields
                nonEcommerceFields.forEach(field => {
                    field.classList.remove('disabled');
                    // Enable all inputs, selects, buttons within
                    field.querySelectorAll('input, select, button, textarea').forEach(el => {
                        el.disabled = false;
                        // Restore required attribute if it was required before
                        if (el.getAttribute('data-was-required') === 'true') {
                            el.setAttribute('required', 'required');
                            el.removeAttribute('data-was-required');
                        }
                    });
                });
                
                console.log('E-commerce disabled - hiding description field and enabling standard fields');
            }
        });
        
        // Initialize state on page load
        if (isEcommerceToggle.checked) {
            ecommerceDescriptionSection.style.display = 'block';
            if (ecommerceStatusBadge) {
                ecommerceStatusBadge.style.display = 'inline-block';
            }
            isEcommerceToggle.style.backgroundColor = '#198754';
            isEcommerceToggle.style.borderColor = '#198754';
            
            // Disable non-ecommerce fields on load
            nonEcommerceFields.forEach(field => {
                field.classList.add('disabled');
                field.querySelectorAll('input, select, button, textarea').forEach(el => {
                    el.disabled = true;
                    if (el.hasAttribute('required')) {
                        el.setAttribute('data-was-required', 'true');
                        el.removeAttribute('required');
                    }
                });
            });
        }
    }

    // Auto-save functionality
    const form = document.getElementById('productForm');
    
    // Load saved data on page load
    loadFormData();
    
    // Auto-save on input change
    form.addEventListener('input', function(e) {
        saveFormData();
    });
    
    // Auto-save on select change
    form.addEventListener('change', function(e) {
        saveFormData();
    });
    
    // Auto-save on checkbox change
    form.addEventListener('change', function(e) {
        if (e.target.type === 'checkbox') {
            saveFormData();
        }
    });
    
    // Save all form data to localStorage
    function saveFormData() {
        const form = document.getElementById('productForm');
        const productImageInput = document.getElementById('productImage');
        let productImageBase64 = '';
        if (productImageInput && productImageInput.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                productImageBase64 = e.target.result;
                actuallySaveFormData(productImageBase64);
            };
            reader.readAsDataURL(productImageInput.files[0]);
            return;
        }
        actuallySaveFormData(productImageBase64);
    }
    
    function actuallySaveFormData(productImageBase64) {
        const form = document.getElementById('productForm');
        // Sample images
        let sampleImagesBase64 = [];
        const sampleImagesInput = document.getElementById('sampleImages');
        if (sampleImagesInput && sampleImagesInput.files.length > 0) {
            let loaded = 0;
            for (let i = 0; i < sampleImagesInput.files.length; i++) {
                const file = sampleImagesInput.files[i];
                const reader = new FileReader();
                reader.onload = function(e) {
                    sampleImagesBase64[i] = e.target.result;
                    loaded++;
                    if (loaded === sampleImagesInput.files.length) {
                        actuallySaveFormDataWithSamples(productImageBase64, sampleImagesBase64);
                    }
                };
                reader.readAsDataURL(file);
            }
            return;
        }
        actuallySaveFormDataWithSamples(productImageBase64, sampleImagesBase64);
    }

    function actuallySaveFormDataWithSamples(productImageBase64, sampleImagesBase64) {
        const form = document.getElementById('productForm');
        // Collect all form fields
        const formData = {};
        Array.from(form.elements).forEach(el => {
            if (!el.name) return;
            if (el.type === 'checkbox') {
                // For single checkboxes like is_ecommerce, store true/false
                if (el.name === 'is_ecommerce' || el.name === 'stock_available' || el.name === 'out_of_stock' || el.name === 'back_order') {
                    formData[el.name] = el.checked;
                } else {
                    if (!formData[el.name]) formData[el.name] = [];
                    if (el.checked) formData[el.name].push(el.value);
                }
            } else if (el.type === 'radio') {
                if (el.checked) formData[el.name] = el.value;
            } else if (el.type === 'file') {
                // Handled separately
            } else {
                formData[el.name] = el.value;
            }
        });
        // Adhesives (names)
        let adhesiveNames = [];
        document.querySelectorAll('.adhesive-checkbox').forEach(cb => {
            if (cb.checked) {
                const label = document.querySelector(`label[for="adhesive_${cb.value}"]`);
                if (label) adhesiveNames.push(label.innerText);
            }
        });
        // Application Areas (names)
        let applicationAreaNames = [];
        document.querySelectorAll('.application-area-checkbox').forEach(cb => {
            if (cb.checked) {
                const label = document.querySelector(`label[for="application_area_${cb.value}"]`);
                if (label) applicationAreaNames.push(label.innerText);
            }
        });
        // Images
        formData.product_image = productImageBase64;
        formData.sample_images = sampleImagesBase64;
        formData.adhesive_names = adhesiveNames;
        formData.application_area_names = applicationAreaNames;
        // Save variations array
        formData.variations = variations;
        localStorage.setItem('product_form_data', JSON.stringify(formData));
        renderLocalStorageSummary(formData);
    }

    function renderLocalStorageSummary(data) {
        console.log('Summary data:', data); // Debug
        const summaryDiv = document.getElementById('localStorageSummary');
        const contentDiv = document.getElementById('localStorageSummaryContent');
        if (!summaryDiv || !contentDiv) return;
        let html = '<ul class="list-group">';
        // Product Image
        if (data.product_image) {
            html += `<li class="list-group-item"><b>Product Image:</b><br><img src="${data.product_image}" style="max-width:100px;max-height:100px;"/></li>`;
        }
        // Sample Images
        if (data.sample_images && data.sample_images.length > 0) {
            html += `<li class="list-group-item"><b>Sample Images:</b><br>`;
            data.sample_images.forEach(img => {
                html += `<img src="${img}" style="max-width:60px;max-height:60px;margin-right:5px;"/>`;
            });
            html += '</li>';
        }
        // Adhesives (names)
        if (data.adhesive_names && data.adhesive_names.length > 0) {
            html += `<li class="list-group-item"><b>Adhesives:</b> ${data.adhesive_names.join(', ')}</li>`;
        }
        // Application Areas (names)
        if (data.application_area_names && data.application_area_names.length > 0) {
            html += `<li class="list-group-item"><b>Application Areas:</b> ${data.application_area_names.join(', ')}</li>`;
        }
        // Purchase Code
        if (data.purchase_code) {
            html += `<li class="list-group-item"><b>Purchase Code:</b> ${data.purchase_code}</li>`;
        }
        html += '</ul>';
        summaryDiv.style.display = 'block';
        contentDiv.innerHTML = html;
    }

    // Get zone data
    function getZoneData() {
        const zoneData = {};
        document.querySelectorAll('.zone-checkbox').forEach(checkbox => {
            const zoneId = checkbox.id.split('_')[1];
            const priceInput = document.querySelector(`[name="zones[${zoneId}][price]"]`);
            zoneData[zoneId] = {
                enabled: checkbox.checked,
                price: priceInput ? priceInput.value : ''
            };
        });
        return zoneData;
    }
    
    // Restore zone data
    function restoreZoneData(zoneData) {
        Object.keys(zoneData).forEach(zoneId => {
            const checkbox = document.getElementById(`zone_${zoneId}`);
            const priceInput = document.querySelector(`[name="zones[${zoneId}][price]"]`);
            
            if (checkbox && zoneData[zoneId].enabled) {
                checkbox.checked = true;
                if (priceInput) {
                    priceInput.value = zoneData[zoneId].price;
                    const priceDiv = document.getElementById(`zone_price_${zoneId}`);
                    if (priceDiv) priceDiv.classList.remove('d-none');
                }
            }
        });
    }
    
    // Get custom parameters
    function getCustomParams() {
        const params = [];
        document.querySelectorAll('[name="param_names[]"]').forEach((nameInput, index) => {
            const valueInput = document.querySelectorAll('[name="param_values[]"]')[index];
            if (nameInput.value || valueInput.value) {
                params.push({
                    name: nameInput.value,
                    value: valueInput.value
                });
            }
        });
        return params;
    }
    
    // Restore custom parameters
    function restoreCustomParams(params) {
        params.forEach(param => {
            // Trigger add parameter button to create new row
            const addParamBtn = document.getElementById('custom-params-button');
            if (addParamBtn) {
                addParamBtn.click();
                
                // Get the last added row
                const container = document.getElementById('custom-params-container');
                const lastRow = container.lastElementChild;
                
                if (lastRow) {
                    const nameInput = lastRow.querySelector('[name="param_names[]"]');
                    const valueInput = lastRow.querySelector('[name="param_values[]"]');
                    
                    if (nameInput) nameInput.value = param.name;
                    if (valueInput) valueInput.value = param.value;
                }
            }
        });
    }
    
    // Handle form submission - save to database and refresh page
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (form.dataset.submitting === 'true') return;
        form.dataset.submitting = 'true';

        const formData = new FormData(form);

        // Get CSRF token from meta tag or form input
        let csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!csrfToken) {
            csrfToken = document.querySelector('input[name="_token"]')?.value;
        }
        
        if (csrfToken) {
            formData.append('_token', csrfToken);
        }

        // Add product image if selected (remove any auto-included one first)
        const productImage = document.getElementById('productImage').files[0];
        console.log('Product image check:', {
            hasFile: !!productImage,
            fileName: productImage ? productImage.name : 'none',
            fileSize: productImage ? productImage.size : 0
        });
        
        if (formData.has('product_image')) {
            formData.delete('product_image');
        }
        
        if (productImage) {
            formData.set('product_image', productImage);
            console.log('Product image added to FormData:', productImage.name);
        } else {
            console.log('No product image to add');
        }

        // Add sample images from global array (selectedSampleFiles)
        selectedSampleFiles.forEach(file => {
            formData.append('sample_images[]', file);
        });

        // Add variations data from global array
        if (variations.length > 0) {
            console.log('Processing variations for form submission:', variations);
            variations.forEach((variation, index) => {
                formData.append(`variations[${index}][name]`, variation.name);
                formData.append(`variations[${index}][value]`, variation.value);
                formData.append(`variations[${index}][price]`, variation.price || '0');
                
                // Add zone pricing for this variation
                if (variation.zonePrices && Object.keys(variation.zonePrices).length > 0) {
                    console.log(`Adding zone prices for variation ${index}:`, variation.zonePrices);
                    Object.keys(variation.zonePrices).forEach(zoneId => {
                        const zonePrice = variation.zonePrices[zoneId];
                        console.log(`Adding zone price: variations[${index}][zone_prices][${zoneId}] = ${zonePrice}`);
                        formData.append(`variations[${index}][zone_prices][${zoneId}]`, zonePrice);
                    });
                } else {
                    console.log(`No zone prices for variation ${index}`);
                }
                
                // Convert base64 image to file if it exists
                if (variation.imageUrl) {
                    try {
                        const imageFile = dataURLtoFile(variation.imageUrl, `variation_${index}.png`);
                        formData.append(`variations[${index}][image]`, imageFile);
                    } catch (error) {
                        console.error('Error converting variation image:', error);
                    }
                }
            });
        } else {
            console.log('No variations to process');
        }

        // Add zone pricing data
        console.log('Processing zone pricing data for submission...');
        document.querySelectorAll('.zone-checkbox').forEach(checkbox => {
            const zoneId = checkbox.id.split('_')[1];
            if (checkbox.checked) {
                const priceInput = document.querySelector(`[name="zones[${zoneId}][price]"]`);
                formData.append(`zones[${zoneId}][enabled]`, '1');
                
                // Always add price, use 1.0 as default if empty
                const priceValue = (priceInput && priceInput.value) ? priceInput.value : '1.0';
                formData.append(`zones[${zoneId}][price]`, priceValue);
                
                console.log(`Zone ${zoneId} added:`, {
                    enabled: '1',
                    price: priceValue,
                    originalPrice: priceInput ? priceInput.value : 'no input'
                });
            }
        });

        // Add custom parameters
        document.querySelectorAll('[name="param_names[]"]').forEach((nameInput, index) => {
            const valueInput = document.querySelectorAll('[name="param_values[]"]')[index];
            if (nameInput.value && valueInput.value) {
                formData.append(`param_names[]`, nameInput.value);
                formData.append(`param_values[]`, valueInput.value);
            }
        });

        // Add e-commerce flag and description
        // Remove any existing is_ecommerce entries (from FormData auto-inclusion)
        if (formData.has('is_ecommerce')) {
            formData.delete('is_ecommerce');
        }
        if (formData.has('product_description')) {
            formData.delete('product_description');
        }
        
        const isEcommerceCheckbox = document.getElementById('isEcommerce');
        const productDescTextarea = document.getElementById('product_description');
        
        // Explicitly set is_ecommerce value
        if (isEcommerceCheckbox && isEcommerceCheckbox.checked) {
            formData.set('is_ecommerce', '1');
            // Add product description only if e-commerce is enabled
            if (productDescTextarea && productDescTextarea.value) {
                formData.set('product_description', productDescTextarea.value);
            } else {
                formData.set('product_description', '');
            }
        } else {
            formData.set('is_ecommerce', '0');
            // Explicitly set product_description to empty when e-commerce is disabled
            formData.set('product_description', '');
        }

        // Debug: Log form data
        console.log('Form data being sent:');
        for (let [key, value] of formData.entries()) {
            console.log(key, value);
        }
        
        // Debug: Log variations array
        console.log('Variations array being sent:', variations);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        })
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);
            
            if (!response.ok) {
                return response.text().then(text => {
                    console.log('Error response text:', text);
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        throw new Error(`HTTP ${response.status}: ${text}`);
                    }
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Success response:', data);
            // Show success alert
            alert('Data saved successfully!');
            localStorage.removeItem('product_form_data');
            form.reset();

            // Clear custom UI
            const selectedAdhesivesList = document.getElementById('selectedAdhesivesList');
            if (selectedAdhesivesList) selectedAdhesivesList.innerHTML = '';
            const imagePreview = document.getElementById('imagePreview');
            if (imagePreview) imagePreview.innerHTML = '';
            const sampleImagePreview = document.getElementById('sampleImagePreview');
            if (sampleImagePreview) sampleImagePreview.innerHTML = '';
            const customParamsContainer = document.getElementById('custom-params-container');
            if (customParamsContainer) customParamsContainer.innerHTML = '';

            // Clear variations
            if (typeof variations !== 'undefined') {
                variations = [];
                if (typeof renderVariationTable === 'function') {
                    renderVariationTable();
                }
            }

            selectedSampleFiles = [];
            document.getElementById('sampleImages').value = '';
            form.dataset.submitting = 'false';
        })
        .catch(error => {
            console.error('Form submission error:', error);
            alert('Error saving data: ' + (error.message || 'Please check your input.'));
            form.dataset.submitting = 'false';
        });
    });

});

document.addEventListener("DOMContentLoaded", function () {
    // Initialize Bootstrap Modal
    const modalEl = document.getElementById("adhesiveModal");
    const openBtn = document.getElementById("openAdhesiveModal");
    let adhesiveModal;
    let lastActiveElement;

    if (modalEl) {
        try {
            adhesiveModal = new bootstrap.Modal(modalEl, {
                backdrop: 'static', // Prevent closing on backdrop click
                keyboard: true // Allow ESC key to close
            });

            // Store the element that had focus before opening modal
            modalEl.addEventListener('show.bs.modal', function () {
                lastActiveElement = document.activeElement;
            });

            // Handle focus when modal opens
            modalEl.addEventListener('shown.bs.modal', function () {
                // Focus the first checkbox in the modal
                const firstCheckbox = modalEl.querySelector('.adhesive-checkbox');
                if (firstCheckbox) {
                    firstCheckbox.focus();
                }
            });

            // Return focus when modal closes
            modalEl.addEventListener('hidden.bs.modal', function () {
                if (lastActiveElement) {
                    lastActiveElement.focus();
                }
            });

        } catch (error) {
            console.error('Error initializing modal:', error);
        }
    }

    // Store selected adhesives
    let selectedAdhesives = new Set();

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

            // Hide modal and return focus
            adhesiveModal.hide();
        });
    }

    // Handle keyboard navigation
    modalEl.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            adhesiveModal.hide();
        }
    });

    // Trap focus within modal when open
    modalEl.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
            const focusableElements = modalEl.querySelectorAll(
                'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
            );
            const firstFocusable = focusableElements[0];
            const lastFocusable = focusableElements[focusableElements.length - 1];

            if (e.shiftKey) { // Shift + Tab
                if (document.activeElement === firstFocusable) {
                    lastFocusable.focus();
                    e.preventDefault();
                }
            } else { // Tab
                if (document.activeElement === lastFocusable) {
                    firstFocusable.focus();
                    e.preventDefault();
                }
            }
        }
    });
});

// Add helper function to convert base64 to File
function dataURLtoFile(dataurl, filename) {
    let arr = dataurl.split(','),
        mime = arr[0].match(/:(.*?);/)[1],
        bstr = atob(arr[1]), 
        n = bstr.length, 
        u8arr = new Uint8Array(n);
    while(n--){
        u8arr[n] = bstr.charCodeAt(n);
    }
    return new File([u8arr], filename, {type:mime});
}

// Application Area Modal Logic
const applicationAreaModalEl = document.getElementById("applicationAreaModal");
const openApplicationAreaBtn = document.getElementById("openApplicationAreaModal");
let applicationAreaModal;
let lastActiveElementAppArea;

if (applicationAreaModalEl) {
    try {
        applicationAreaModal = new bootstrap.Modal(applicationAreaModalEl, {
            backdrop: 'static',
            keyboard: true
        });

        applicationAreaModalEl.addEventListener('show.bs.modal', function () {
            lastActiveElementAppArea = document.activeElement;
        });
        applicationAreaModalEl.addEventListener('shown.bs.modal', function () {
            const firstCheckbox = applicationAreaModalEl.querySelector('.application-area-checkbox');
            if (firstCheckbox) {
                firstCheckbox.focus();
            }
        });
        applicationAreaModalEl.addEventListener('hidden.bs.modal', function () {
            if (lastActiveElementAppArea) {
                lastActiveElementAppArea.focus();
            }
        });
    } catch (error) {
        console.error('Error initializing application area modal:', error);
    }
}

let selectedApplicationAreas = new Set();
document.querySelectorAll('.application-area-checkbox').forEach(checkbox => {
    if (selectedApplicationAreas.has(checkbox.value)) {
        checkbox.checked = true;
    }
});
document.querySelectorAll('.application-area-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function () {
        if (this.checked) {
            selectedApplicationAreas.add(this.value);
        } else {
            selectedApplicationAreas.delete(this.value);
        }
    });
});
if (openApplicationAreaBtn) {
    openApplicationAreaBtn.addEventListener("click", () => {
        document.querySelectorAll('.application-area-checkbox').forEach(checkbox => {
            checkbox.checked = selectedApplicationAreas.has(checkbox.value);
        });
        applicationAreaModal.show();
    });
}
const saveAppAreaBtn = document.getElementById("saveApplicationAreas");
const selectedAppAreaList = document.getElementById("selectedApplicationAreasList");
if (saveAppAreaBtn) {
    saveAppAreaBtn.addEventListener("click", function () {
        selectedAppAreaList.innerHTML = "";
        // Remove any existing application_area_ids inputs
        const existingInputs = document.getElementById('productForm').querySelectorAll('input[name="application_area_ids[]"]');
        existingInputs.forEach(input => input.remove());
        // Create hidden input for form submission
        selectedApplicationAreas.forEach(id => {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'application_area_ids[]';
            hiddenInput.value = id;
            document.getElementById('productForm').appendChild(hiddenInput);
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

// Restore form data from localStorage, including sample images and variations
function loadFormData() {
    const saved = localStorage.getItem('product_form_data');
    if (!saved) return;
    const data = JSON.parse(saved);
    // Restore form fields (basic text, select, etc.)
    const form = document.getElementById('productForm');
    Object.keys(data).forEach(key => {
        if (key === 'product_image' || key === 'sample_images' || key === 'adhesive_names' || key === 'application_area_names' || key === 'variations' || key === 'adhesive_id[]' || key === 'application_area_ids[]' || key === 'param_names[]' || key === 'param_values[]') return;
        const el = form.elements[key];
        if (el) {
            if (el.type === 'checkbox' || el.type === 'radio') {
                if (Array.isArray(data[key])) {
                    Array.from(form.elements[key]).forEach((checkbox) => {
                        checkbox.checked = data[key].includes(checkbox.value);
                    });
                } else {
                    el.checked = !!data[key];
                }
            } else {
                el.value = data[key];
            }
        }
    });
    // Restore product image
    if (data.product_image) {
        const productImageInput = document.getElementById('productImage');
        if (productImageInput) {
            // Create a File from base64 and set to input (not possible directly), so just preview
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = `<img src="${data.product_image}" class="img-thumbnail" style="max-width:200px;max-height:200px;"/>`;
        }
    }
    // Restore sample images
    if (data.sample_images && data.sample_images.length > 0) {
        selectedSampleFiles = [];
        data.sample_images.forEach((imgBase64, idx) => {
            const file = dataURLtoFile(imgBase64, `sample_${idx}.png`);
            selectedSampleFiles.push(file);
        });
        previewSampleImages({ target: { files: selectedSampleFiles } });
    }
    // Restore adhesives
    if (data.adhesive_names && data.adhesive_names.length > 0) {
        let selectedAdhesives = new Set();
        document.querySelectorAll('.adhesive-checkbox').forEach(cb => {
            const label = document.querySelector(`label[for="adhesive_${cb.value}"]`);
            if (label && data.adhesive_names.includes(label.innerText)) {
                cb.checked = true;
                selectedAdhesives.add(cb.value);
            } else {
                cb.checked = false;
            }
        });
        // Update visual display
        const selectedList = document.getElementById('selectedAdhesivesList');
        if (selectedList) {
            selectedList.innerHTML = '';
            selectedAdhesives.forEach(id => {
                const label = document.querySelector(`label[for="adhesive_${id}"]`);
                if (label) {
                    const badge = document.createElement("span");
                    badge.className = "badge bg-primary me-1 mb-1";
                    badge.innerText = label.innerText;
                    selectedList.appendChild(badge);
                }
            });
        }
    }
    // Restore application areas
    if (data.application_area_names && data.application_area_names.length > 0) {
        let selectedApplicationAreas = new Set();
        document.querySelectorAll('.application-area-checkbox').forEach(cb => {
            const label = document.querySelector(`label[for="application_area_${cb.value}"]`);
            if (label && data.application_area_names.includes(label.innerText)) {
                cb.checked = true;
                selectedApplicationAreas.add(cb.value);
            } else {
                cb.checked = false;
            }
        });
        // Update visual display
        const selectedAppAreaList = document.getElementById('selectedApplicationAreasList');
        if (selectedAppAreaList) {
            selectedAppAreaList.innerHTML = '';
            selectedApplicationAreas.forEach(id => {
                const label = document.querySelector(`label[for="application_area_${id}"]`);
                if (label) {
                    const badge = document.createElement("span");
                    badge.className = "badge bg-primary me-1 mb-1";
                    badge.innerText = label.innerText;
                    selectedAppAreaList.appendChild(badge);
                }
            });
        }
    }
    // Restore custom parameters
    if (data.param_names && data.param_values) {
        for (let i = 0; i < data.param_names.length; i++) {
            const addParamBtn = document.getElementById('custom-params-button');
            if (addParamBtn) {
                addParamBtn.click();
                const container = document.getElementById('custom-params-container');
                const lastRow = container.lastElementChild;
                if (lastRow) {
                    const nameInput = lastRow.querySelector('[name="param_names[]"]');
                    const valueInput = lastRow.querySelector('[name="param_values[]"]');
                    if (nameInput) nameInput.value = data.param_names[i];
                    if (valueInput) valueInput.value = data.param_values[i];
                }
            }
        }
    } else if (data.param_names) {
        // If only param_names exists (legacy)
        data.param_names.forEach((name, i) => {
            const addParamBtn = document.getElementById('custom-params-button');
            if (addParamBtn) {
                addParamBtn.click();
                const container = document.getElementById('custom-params-container');
                const lastRow = container.lastElementChild;
                if (lastRow) {
                    const nameInput = lastRow.querySelector('[name="param_names[]"]');
                    if (nameInput) nameInput.value = name;
                }
            }
        });
    }
    // Restore variations
    if (data.variations && Array.isArray(data.variations)) {
        variations = data.variations;
        renderVariationTable();
    }
}

// Helper function to get cookie value by name
function getCookie(name) {
    let value = "; " + document.cookie;
    let parts = value.split("; " + name + "=");
    if (parts.length === 2) return parts.pop().split(";").shift();
}


let variationIndex = 0;

document.getElementById('showVariationFormBtn').addEventListener('click', function() {
    document.getElementById('variationForm').style.display = 'block';
});

document.getElementById('cancelVariationBtn').addEventListener('click', function() {
    document.getElementById('variationForm').style.display = 'none';
});

document.querySelectorAll('#variationZonePricing .variation-zone-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        const zoneId = this.getAttribute('data-zone-id');
        const priceContainer = document.getElementById('variation_zone_price_' + zoneId);
        const priceField = this.closest('.form-check').querySelector('.variation-zone-price-field');
        const isChecked = this.checked;
        
        console.log(`Variation zone checkbox changed: zone ${zoneId}, checked: ${isChecked}`);
        
        if (priceContainer) {
            priceContainer.classList.toggle('d-none', !isChecked);
        }
        
        if (priceField) {
            if (isChecked) {
                if (!priceField.value || priceField.value === '0') {
                    priceField.value = '1.0';
                }
                priceField.required = true;
                console.log(`Zone ${zoneId} price field value set to: ${priceField.value}`);
            } else {
                priceField.required = false;
                priceField.value = '';
                console.log(`Zone ${zoneId} price field cleared`);
            }
        }
    });
});











</script>
@endsection
