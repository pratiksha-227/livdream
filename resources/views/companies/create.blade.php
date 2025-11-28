@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-1 text-primary">Add Company</h3>
        <button class="btn btn-primary" type="submit" form="companyForm" id="saveCompany">Save Company</button>
    </div>

    <form id="companyForm" action="{{ route('companies.store') }}" method="POST" class="needs-validation" novalidate>
        @csrf
        <div class="row g-4">
            <!-- Company Details -->
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 text-primary">Company Details</h5>
                    </div>
                    <div class="card-body">
                        @foreach([
                            ['label' => 'Company Name', 'name' => 'name', 'type' => 'text'],
                            ['label' => 'Company Address', 'name' => 'address', 'type' => 'text'],
                            ['label' => 'GST', 'name' => 'gst', 'type' => 'text'],
                            ['label' => 'City*', 'name' => 'city', 'type' => 'text'],
                            ['label' => 'Pincode', 'name' => 'pincode', 'type' => 'text']
                        ] as $field)
                            <div class="mb-3">
                                <label class="form-label">{{ $field['label'] }}</label>
                                <input type="{{ $field['type'] }}" name="{{ $field['name'] }}" class="form-control" placeholder="Enter {{ $field['label'] }}">
                            </div>
                        @endforeach

                        <div class="mb-3">
                            <label class="form-label">Our Relation</label>
                            <select name="relation_id" class="form-select" required>
                                <option value="">Select Relation</option>
                                @foreach($relations as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Company Type*</label>
                            <select name="type" class="form-select" required>
                                <option value="">Select Company Type</option>
                                @foreach($companyTypes as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                       
                        <div class="mb-3">
                            <label class="form-label">Product Categories*</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="selectedCategories" readonly placeholder="Select categories">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
                                    <i class="fas fa-plus"></i> Select Categories
                                </button>
                            </div>
                            <input type="hidden" name="product_categories" id="productCategoriesInput">
                            @error('product_categories')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                     
                        <div class="mb-3">
                            <label class="form-label">Zone</label>
                            <select name="zone" class="form-select" required>
                                <option value="">Select Zone</option>
                                @foreach($zones as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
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
                                <div class="godown-item border rounded p-2 mb-3">
                                    <div class="mb-2">
                                        <label class="form-label">Address</label>
                                        <input type="text" name="godown_address[]" class="form-control" placeholder="Enter Godown Address">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">City</label>
                                        <input type="text" name="godown_city[]" class="form-control" placeholder="Enter City">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Pincode</label>
                                        <input type="text" name="godown_pincode[]" class="form-control" placeholder="Enter Godown Pincode">
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm remove-godown">Remove</button>
                                </div>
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
                        <!-- Sales Executive -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">Sales Executive</h6>
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="sales_executive_name" class="form-control" placeholder="Enter Name">
                            </div>
                            <div class="mb-3 phone-group-sales-executive">
                                <label class="form-label">Mobile Number</label>
                                <div class="input-group mb-2">
                                    <input type="text" name="sales_executive_phone[]" class="form-control" placeholder="Enter Mobile Number">
                                    <button type="button" class="btn btn-outline-secondary add-phone-sales-executive">+</button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="sales_executive_email" class="form-control" placeholder="Enter Email">
                            </div>
                        </div>

                        <!-- Channel Partner -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">Channel Partner</h6>
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="channel_partner_name" class="form-control" placeholder="Enter Name">
                            </div>
                            <div class="mb-3 phone-group-channel-partner">
                                <label class="form-label">Mobile Number</label>
                                <div class="input-group mb-2">
                                    <input type="text" name="channel_partner_phone[]" class="form-control" placeholder="Enter Mobile Number">
                                    <button type="button" class="btn btn-outline-secondary add-phone-channel-partner">+</button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="channel_partner_email" class="form-control" placeholder="Enter Email">
                            </div>
                        </div>

                        <!-- Sales Representative -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">Sales Representative</h6>
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="sales_rep_name" class="form-control" placeholder="Enter Name">
                            </div>
                            <div class="mb-3 phone-group-sales-rep">
                                <label class="form-label">Mobile Number </label>
                                <div class="input-group mb-2">
                                    <input type="text" name="sales_rep_phone[]" class="form-control" placeholder="Enter Mobile Number">
                                    <button type="button" class="btn btn-outline-secondary add-phone-sales-rep">+</button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="sales_rep_email" class="form-control" placeholder="Enter Email">
                            </div>
                        </div>

                        <!-- Dealer -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">Dealer</h6>
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="dealer_name" class="form-control" placeholder="Enter Name">
                            </div>
                            <div class="mb-3 phone-group-dealer">
                                <label class="form-label">Mobile Number</label>
                                <div class="input-group mb-2">
                                    <input type="text" name="dealer_phone[]" class="form-control" placeholder="Enter Mobile Number">
                                    <button type="button" class="btn btn-outline-secondary add-phone-dealer">+</button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="dealer_email" class="form-control" placeholder="Enter Email">
                            </div>
                        </div>

                        <!-- Distributor -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">Distributor</h6>
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="distributor_name" class="form-control" placeholder="Enter Name">
                            </div>
                            <div class="mb-3 phone-group-distributor">
                                <label class="form-label">Mobile Number </label>
                                <div class="input-group mb-2">
                                    <input type="text" name="distributor_phone[]" class="form-control" placeholder="Enter Mobile Number">
                                    <button type="button" class="btn btn-outline-secondary add-phone-distributor">+</button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="distributor_email" class="form-control" placeholder="Enter Email">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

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
                                                           data-name="{{ $category->name }}">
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


<!-- JavaScript for Godown Add/Remove -->
<script>
    document.getElementById('addGodown').addEventListener('click', function () {
        let container = document.getElementById('godownContainer');

        let godownHTML = `
            <div class="godown-item border rounded p-2 mb-3">
                <div class="mb-2">
                    <label class="form-label">Address</label>
                    <input type="text" name="godown_address[]" class="form-control" placeholder="Enter Godown Address">
                </div>
                <div class="mb-2">
                    <label class="form-label">City</label>
                    <input type="text" name="godown_city[]" class="form-control" placeholder="Enter City">
                </div>
                <div class="mb-2">
                    <label class="form-label">Pincode</label>
                    <input type="text" name="godown_pincode[]" class="form-control" placeholder="Enter Godown Pincode">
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

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
</script>
<script>
    function addPhoneHandler(groupClass, inputName) {
        const buttons = document.querySelectorAll(`.add-phone-${groupClass}`);
        buttons.forEach(btn => {
            btn.addEventListener('click', function () {
                const container = document.querySelector(`.phone-group-${groupClass}`);
                const inputGroup = document.createElement('div');
                inputGroup.classList.add('input-group', 'mb-2');
                inputGroup.innerHTML = `
                    <input type="text" name="${inputName}[]" class="form-control" placeholder="Enter Another Mobile Number">
                    <button type="button" class="btn btn-outline-danger remove-phone">-</button>
                `;
                container.appendChild(inputGroup);
            });
        });
    }

    // Handle all contact roles
    ['sales-executive', 'channel-partner', 'sales-rep', 'dealer', 'distributor'].forEach(group => {
        addPhoneHandler(group, group.replace(/-/g, '_') + '_phone');
    });

    // Global remove button handler
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-phone')) {
            e.target.closest('.input-group').remove();
        }
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("companyForm");

    form.addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent real submit for logging

        const formData = new FormData(form);
        const data = {};

        formData.forEach((value, key) => {
            // Handle array inputs (e.g., phone[], godown[])
            if (data[key]) {
                if (!Array.isArray(data[key])) {
                    data[key] = [data[key]];
                }
                data[key].push(value);
            } else {
                data[key] = value;
            }
        });

        console.log("🚀 Form Data:", data);

        // Submit form after logging
        form.submit();
    });
});
</script>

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

    // Initialize with any previously selected values
    const initialValues = productCategoriesInput.value.split(',');
    if (initialValues.length > 0 && initialValues[0] !== '') {
        initialValues.forEach(id => {
            const checkbox = document.querySelector(`#category${id}`);
            if (checkbox) checkbox.checked = true;
        });
        saveCategoriesBtn.click();
    }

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
