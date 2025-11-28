@extends('layouts.app')
@section('content')

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-1 text-primary">Adhesive Details</h2>
                <a href="{{ route('adhesive.edit', $adhesive->id) }}" class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm hover-lift">
                    <i class="fas fa-edit"></i><span>Edit Adhesive</span>
                </a>
            </div>

            <div class="row g-4">
                <!-- Left Card: Adhesive + Pricing -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm hover-lift h-100">
                        <div class="card-body p-4">
                            <h5 class="mb-3 text-primary">Adhesive Details</h5>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Company</label>
                                <input type="text" class="form-control" value="{{ $adhesive->company->name ?? 'N/A' }}" readonly>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Adhesive Name</label>
                                <input type="text" class="form-control" value="{{ $adhesive->name }}" readonly>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Adhesive Quantity</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" value="{{ $adhesive->quantity }}" readonly>
                                    <input type="text" class="form-control" value="{{ $adhesive->quantity_unit }}" readonly style="max-width: 120px;">
                                </div>
                            </div>
                            <h5 class="mb-3 text-primary">Pricing Details</h5>
                            <div class="d-flex flex-column gap-3">
                                <div>
                                    <label class="form-label fw-bold text-dark">Purchase Cost</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" class="form-control" value="{{ $adhesive->purchase_cost }}" readonly>
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label fw-bold text-dark">Selling Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" class="form-control" value="{{ $adhesive->selling_price }}" readonly>
                                    </div>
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
                                <label class="form-label fw-bold text-dark">Warranty</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" value="{{ $adhesive->warranty_value }}" readonly>
                                    <input type="text" class="form-control" value="{{ ucfirst($adhesive->warranty_unit) }}" readonly style="max-width: 120px;">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Average</label>
                                <input type="text" class="form-control" value="{{ $adhesive->average }}" readonly>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Adhesive Image</label>
                                @if(isset($adhesive->adhesive_image) && $adhesive->adhesive_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $adhesive->adhesive_image) }}" alt="Adhesive Image" style="max-width: 120px; max-height: 120px;">
                                    </div>
                                @else
                                    <div class="form-text">No image uploaded.</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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
