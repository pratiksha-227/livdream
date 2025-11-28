@extends('layouts.app')

@section('content')
<form action="{{ route('relations.update', $relation->id) }}" method="POST" id="relationForm" class="needs-validation" novalidate>
    @csrf
    @method('PUT')

    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold text-primary">Edit Relation</h2>
                    <button class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm" type="submit">
                        <i class="fas fa-save"></i>
                        <span>Update Relation</span>
                    </button>
                </div>

                <!-- Form Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <h5 class="text-primary">Relation Details</h5>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Relation Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $relation->name) }}"
                                   placeholder="Enter Relation Name"
                                   required>
                            <div class="invalid-feedback">
                                Please enter a Relation Name.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Description</label>
                            <textarea class="form-control"
                                      name="description"
                                      rows="3"
                                      placeholder="Enter Relation Description">{{ old('description', $relation->description) }}</textarea>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById('relationForm');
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
