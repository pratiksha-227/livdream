@extends('layouts.app')

@section('content')
<form action="{{ route('application_areas.update', $application_area) }}" method="POST" id="applicationAreaForm" class="needs-validation" novalidate>
    @csrf
    @method('PUT')

    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1 text-primary">Edit Application Area</h2>
                    </div>
                    <button class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm hover-lift" type="submit" id="applicationArea">
                        <i class="fas fa-save"></i>
                        <span>Update Area</span>
                    </button>
                </div>

                <!-- Form Card -->
                 
                <div class="card border-0 shadow-sm hover-lift">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <h5 class="mb-0 text-primary">Area Details</h5>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Area Name<span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   class="form-control" 
                                   value="{{ old('name', $application_area->name) }}"
                                   required>
                            <div class="invalid-feedback">
                                Please enter an Area Name.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Description</label>
                            <textarea class="form-control" 
                                      name="description" 
                                      rows="3">{{ old('description', $application_area->description) }}</textarea>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById('applicationAreaForm');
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