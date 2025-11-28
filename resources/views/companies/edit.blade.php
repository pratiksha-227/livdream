@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-1 text-primary">Edit Company</h3>
        <button class="btn btn-primary" type="submit" form="companyForm" id="saveCompany">Update Company</button>
        

    </div>

    <form id="companyForm" action="{{ route('companies.update', $company->id) }}" method="POST" class="needs-validation" novalidate>
        @csrf
        @method('PUT')
        <div class="row g-4">
            <!-- Company Details -->
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 text-primary">Company Details</h5>
                    </div>
                    <div class="card-body">
                        @foreach([
                            ['label' => 'Company Name', 'name' => 'name'],
                            ['label' => 'Company Address', 'name' => 'address'],
                            ['label' => 'GST', 'name' => 'gst'],
                            ['label' => 'City*', 'name' => 'city'],
                            ['label' => 'Pincode', 'name' => 'pincode']
                        ] as $field)
                            <div class="mb-3">
                                <label class="form-label">{{ $field['label'] }}</label>
                                <input type="text" name="{{ $field['name'] }}" class="form-control" value="{{ old($field['name'], $company[$field['name']]) }}">
                            </div>
                        @endforeach

                        <div class="mb-3">
                            <label class="form-label">Company Type*</label>
                            <select name="type" class="form-select">
                                @foreach($companyTypes as $type)
                                    <option value="{{ $type }}" {{ $company->type == $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Our Relation</label>
                            <select name="relation_id" class="form-select" required>
                                <option value="">Select Relation</option>
                                @foreach($relations as $id => $name)
                                <option value="{{ $id }}" {{ $company->relation_id == $id ? 'selected' : '' }}>{{ $name }}</option>
                                {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>



                        <div class="mb-3">
                            <label class="form-label">Product Categories*</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="selectedCategories" readonly placeholder="Select categories" value="{{ implode(', ', $categories->whereIn('id', $selectedCategoryIds)->pluck('name')->toArray()) }}">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
                                    <i class="fas fa-plus"></i> Select Categories
                                </button>
                            </div>
                            <input type="hidden" name="product_categories" id="productCategoriesInput" value="{{ implode(',', $selectedCategoryIds) }}">
                            @error('product_categories')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="zone" class="form-label">Zone</label>
                            <select name="zone" class="form-select" required>
                                <option value="">Select Zone</option>
                                @foreach($zones as $zone)
                                    <option value="{{ $zone->id }}" {{ (string) old('zone', $company->zone) === (string) $zone->id ? 'selected' : '' }}>
                                        {{ $zone->zones }}
                                    </option>
                                @endforeach
                            </select>


                           
                        </div>


                        <!-- Godown Details -->
                        <div class="mt-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 text-primary">Godown Details</h6>
                                <button type="button" id="addGodown" class="btn btn-outline-primary btn-sm">Add Godown</button>
                            </div>
                            <div id="godownContainer">
                                @foreach($company->godowns as $godown)
                                <div class="godown-item border rounded p-2 mb-3">
                                    <div class="mb-2">
                                        <label class="form-label">Address</label>
                                        <input type="text" name="godown_address[]" class="form-control" value="{{ $godown->address }}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">City</label>
                                        <input type="text" name="godown_city[]" class="form-control" value="{{ $godown->city }}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Pincode</label>
                                        <input type="text" name="godown_pincode[]" class="form-control" value="{{ $godown->pincode }}">
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm remove-godown">Remove</button>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Person Details -->
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 text-primary">Contact Person Details</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $contacts = [
                                'sales_executive' => ['label' => 'Sales Executive', 'data' => $salesExecutive],
                                'channel_partner' => ['label' => 'Channel Partner', 'data' => $channelPartner],
                                'sales_rep' => ['label' => 'Sales Representative', 'data' => $salesRep],
                                'dealer' => ['label' => 'Dealer', 'data' => $dealer],
                                'distributor' => ['label' => 'Distributor', 'data' => $distributor],
                              
                            ]; 
                        @endphp

                        @foreach($contacts as $role => $info)
                            <div class="mb-4">
                                <h6 class="text-primary mb-3">{{ $info['label'] }}</h6>
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="{{ $role }}_name" class="form-control"
                                        value="{{ old("{$role}_name", optional($info['data'])->name) }}">
                                </div>
                                <div class="mb-3 phone-group-{{ $role }}">
                                    <label class="form-label">Mobile Number</label>
                                    @php
                                        $phones = is_array($info['data']?->phone)
                                            ? $info['data']->phone
                                            : (array) json_decode($info['data']?->phone);
                                    @endphp

                                    @forelse ($phones as $index => $phone)
                                        <div class="input-group mb-2">
                                            <input type="text" name="{{ $role }}_phone[]" class="form-control" value="{{ $phone }}" placeholder="Enter Mobile Number">
                                            @if ($index === 0)
                                                <button type="button" class="btn btn-outline-secondary add-phone-{{ $role }}">+</button>
                                            @else
                                                <button type="button" class="btn btn-outline-danger remove-phone">-</button>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="input-group mb-2">
                                            <input type="text" name="{{ $role }}_phone[]" class="form-control" placeholder="Enter Mobile Number">
                                            <button type="button" class="btn btn-outline-secondary add-phone-{{ $role }}">+</button>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="{{ $role }}_email" class="form-control"
                                        value="{{ old("{$role}_email", optional($info['data'])->email) }}">
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- JavaScript for Godown Add/Remove -->
<script>
    document.getElementById('addGodown').addEventListener('click', function () {
        let container = document.getElementById('godownContainer');
        let godownHTML = `
            <div class="godown-item border rounded p-2 mb-3">
                <div class="mb-2">
                    <label class="form-label">Address</label>
                    <input type="text" name="godown_address[]" class="form-control">
                </div>

                    <label class="form-label">City</label>
                    <input type="text" name="godown_city[]" class="form-control">
                </div>
                <div class="mb-2">
                    <label class="form-label">Pincode</label>
                    <input type="text" name="godown_pincode[]" class="form-control">
                </div>
                <button type="button" class="btn btn-danger btn-sm remove-godown">Remove</button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', godownHTML);
    });

    document.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-godown')) {
            event.target.closest('.godown-item').remove();
        }
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const mainContent = document.getElementById('mainContent');
    const saveBtn = document.getElementById('saveCompany');
    const scrollThreshold = 100;

    if (mainContent && saveBtn) {
        mainContent.addEventListener('scroll', () => {
            if (mainContent.scrollTop > scrollThreshold) {
                saveBtn.classList.add('fixed-save-btn');
            } else {
                saveBtn.classList.remove('fixed-save-btn');
            }
        });
    }

    
});
</script>
<script>
    function addPhoneHandler(role) {
        document.querySelectorAll(`.add-phone-${role}`).forEach(button => {
            button.addEventListener('click', function () {
                const container = document.querySelector(`.phone-group-${role}`);
                const inputGroup = document.createElement('div');
                inputGroup.classList.add('input-group', 'mb-2');
                inputGroup.innerHTML = `
                    <input type="text" name="${role}_phone[]" class="form-control" placeholder="Enter Another Mobile Number">
                    <button type="button" class="btn btn-outline-danger remove-phone">-</button>
                `;
                container.appendChild(inputGroup);
            });
        });
    }

    // Initialize for all roles
    ['sales_executive', 'channel_partner', 'sales_rep', 'dealer', 'distributor'].forEach(role => {
        addPhoneHandler(role);
    });

    // Remove phone input
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-phone')) {
            e.target.closest('.input-group').remove();
        }
    });
</script>

<!-- Category Selection Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel">Select Product Categories</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <input type="text" class="form-control" id="categorySearch" placeholder="Search categories...">
                </div>
                <div class="category-list" style="max-height: 400px; overflow-y: auto;">
                    @foreach($categories as $category)
                        <div class="form-check mb-2 category-item">
                            <input class="form-check-input category-checkbox" type="checkbox" 
                                   value="{{ $category->id }}" 
                                   id="category{{ $category->id }}"
                                   data-name="{{ $category->name }}"
                                   {{ in_array($category->id, $selectedCategoryIds) ? 'checked' : '' }}>
                            <label class="form-check-label" for="category{{ $category->id }}">
                                {{ $category->name }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveCategories">Save Selection</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const categorySearch = document.getElementById('categorySearch');
    const categoryItems = document.querySelectorAll('.category-item');
    const selectedCategories = document.getElementById('selectedCategories');
    const productCategoriesInput = document.getElementById('productCategoriesInput');
    const saveCategoriesBtn = document.getElementById('saveCategories');
    const categoryModalEl = document.getElementById('categoryModal');
    
    // Initialize modal only once
    const categoryModal = new bootstrap.Modal(categoryModalEl, {
        backdrop: 'static',
        keyboard: false
    });

    // Search functionality
    categorySearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        categoryItems.forEach(item => {
            const categoryName = item.querySelector('label').textContent.toLowerCase();
            item.style.display = categoryName.includes(searchTerm) ? '' : 'none';
        });
    });

    // Save selected categories
    saveCategoriesBtn.addEventListener('click', function() {
        const selectedCheckboxes = document.querySelectorAll('.category-checkbox:checked');
        const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.value);
        const selectedNames = Array.from(selectedCheckboxes).map(cb => cb.dataset.name);
        
        // Update hidden input with selected IDs
        productCategoriesInput.value = selectedIds.join(',');
        
        // Update display text
        selectedCategories.value = selectedNames.join(', ');
        
        // Close modal
        categoryModal.hide();
    });

    // Clear search and cleanup when modal is hidden
    categoryModalEl.addEventListener('hidden.bs.modal', function () {
        // Clear search
        categorySearch.value = '';
        categoryItems.forEach(item => {
            item.style.display = '';
        });

        // Remove any remaining backdrop
        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            backdrop.remove();
        }

        // Remove modal-open class from body
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    });

    // Prevent modal from closing when clicking inside
    categoryModalEl.addEventListener('click', function(e) {
        if (e.target === categoryModalEl) {
            e.stopPropagation();
        }
    });
});
</script>
@endpush

@endsection
