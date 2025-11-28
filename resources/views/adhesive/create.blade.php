@extends('layouts.app')
@section('content')

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-1 text-primary">Add New Adhesive</h2>
                <button class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm hover-lift" type="submit" form="adhesiveForm">
                    <i class="fas fa-save"></i>
                    <span>Save Adhesive</span>
                </button>
            </div>

            <!-- Adhesive Form -->
            <form id="adhesiveForm" action="{{ route('adhesive.store') }}" method="POST" class="needs-validation" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="row g-4">
                    <!-- Left Card: Adhesive + Pricing -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm hover-lift h-100">
                            <div class="card-body p-4">
                                <h5 class="mb-3 text-primary">Adhesive Details</h5>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark">Company<span class="text-danger">*</span></label>
                                    <select name="company_id" class="form-select" required>
                                        <option value="">Select Company</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Please select a Company.</div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark">Adhesive Name<span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter Adhesive Name" required>
                                    <div class="invalid-feedback">Please Enter an Adhesive Name.</div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark">Adhesive Quantity<span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="quantity" class="form-control" placeholder="Enter Quantity" min="0" step="0.01" required>
                                        <select name="quantity_unit" class="form-select" required style="max-width: 120px;">
                                            <option value="">Unit</option>
                                            <option value="ml">ml</option>
                                            <option value="L">L</option>
                                            <option value="g">g</option>
                                            <option value="kg">kg</option>
                                        </select>
                                    </div>
                                    <div class="invalid-feedback">Please enter the adhesive quantity and unit.</div>
                                </div>

                                <h5 class="mb-3 text-primary">Pricing Details</h5>
                                <div class="d-flex flex-column gap-3">
                                    <div>
                                        <label class="form-label fw-bold text-dark">Purchase Cost<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">₹</span>
                                            <input type="number" name="purchase_cost" class="form-control" min="0" placeholder="00.00" required>
                                        </div>
                                        <div class="invalid-feedback">Please Enter The Purchase Cost.</div>
                                    </div>

                                    <div>
                                        <label class="form-label fw-bold text-dark">Selling Price<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">₹</span>
                                            <input type="number" name="selling_price" class="form-control" min="0" placeholder="00.00" required>
                                        </div>
                                        <div class="invalid-feedback">Please Enter The Selling Price.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Card: Additional -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm hover-lift h-100">
                            <div class="card-body p-4">
                                <h5 class="mb-3 text-primary">Additional Details</h5>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark">Warranty<span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="warranty_value" class="form-control" min="0" placeholder="Enter Warranty" required>
                                        <select name="warranty_unit" class="form-select" required style="max-width: 120px;">
                                            <option value="months">Months</option>
                                            <option value="years">Years</option>
                                        </select>
                                    </div>
                                    <div class="invalid-feedback">
                                        Please enter the warranty and select unit.
                                    </div>
                                </div>


                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark">Average<span class="text-danger">*</span></label>
                                    <input type="text" name="average" class="form-control" placeholder="Enter Average Value" required>
                                    <div class="invalid-feedback">Please Enter an Average Value.</div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark">Adhesive Image</label>
                                    <input type="file" name="adhesive_image" class="form-control" accept="image/*">
                                    <!-- <div class="form-text">Upload an image for quantity unit (optional).</div> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>





<script>
document.addEventListener("DOMContentLoaded", function () {
    const mainContent = document.getElementById('mainContent');
    const saveBtn = document.getElementById('adhesive');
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
    const form = document.getElementById('adhesiveForm');
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
</script>

@endsection
