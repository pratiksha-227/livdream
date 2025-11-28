@extends('layouts.app') 

@section('content')
<div class="container-fluid py-4">
    <!-- Main Content Section -->
    <form id="sampleForm" class="needs-validation" novalidate enctype="multipart/form-data" method="POST" action="{{ route('sample.store') }}">
        @csrf

        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-4 px-4">
            <div>
                <h2 class="fw-bold mb-1 text-primary">Create New Display Cost</h2>
            </div>
            <div class="text-end px-4 mt-4">
                <button class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm hover-lift" type="submit">
                    <i class="fas fa-save"></i>
                    <span>Save Sample</span>
                </button>
            </div>
        </div>

        <div class="row g-4 px-4">
            <!-- Sample Details Card -->
            <div class="col-lg-6 col-md-12">
                <div class="card border-0 shadow-sm hover-lift h-100">
                    <div class="card-body p-4">
                        <h5 class="mb-3 text-primary">Sample Details</h5>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Company<span class="text-danger">*</span></label>
                            <select name="company_id" class="form-select" required>
                                <option value="">-- Select Company --</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">
                                Please select a company
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Sample Name<span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="sample_name" 
                                   class="form-control" 
                                   placeholder="Enter Sample Name"
                                   required>
                            <div class="invalid-feedback">
                                Please Enter The Sample Name
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Sample Cost<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="text" 
                                       name="sample_cost" 
                                       class="form-control" 
                                       placeholder="00.00"
                                       required>
                            </div>
                            <div class="invalid-feedback">
                                Please Enter The Sample Cost
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Sample Color</label>
                            <input type="text" 
                                   name="sample_color" 
                                   class="form-control" 
                                   placeholder="Enter Sample Color">
                            <div class="invalid-feedback">
                                Please Enter The Sample Color
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Display Area Required</label>
                            <div class="row g-3">
                                <div class="col-4">
                                    <label class="form-label">Length</label>
                                    <input type="text" 
                                           name="length" 
                                           class="form-control" 
                                           placeholder="00">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Width</label>
                                    <input type="text" 
                                           name="width" 
                                           class="form-control" 
                                           placeholder="00">
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Thickness</label>
                                    <input type="text" 
                                           name="thickness" 
                                           class="form-control" 
                                           placeholder="00">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Display Product Image Card -->
            <div class="col-lg-6 col-md-12">
                <div class="card border-0 shadow-sm hover-lift h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-center align-items-center">
                        <h5 class="mb-3 text-primary">Display Product Image</h5>
                        
                        <div class="upload-box text-center mt-3 w-100">
                            <!-- ✅ File Input -->
                            <input type="file" name="product_image" id="fileInput" accept=".jpg, .png, .webp" hidden>

                            <!-- ✅ Clickable Upload Area -->
                            <label for="fileInput" class="upload-area d-flex flex-column align-items-center justify-content-center p-5 border-2 border-dashed rounded-3" style="cursor: pointer; border-color: #e2e8f0;">
                                <i class="fa-solid fa-cloud-arrow-up fa-2xl mb-3" style="color: #437ca8;"></i>
                                <p class="mb-2">Drag your file(s) or <span class="text-primary">browse</span></p>
                                <small class="text-muted">Max 10 MB files are allowed</small>
                            </label>
                        </div>

                        <!-- ✅ Image Preview Area -->
                        <div id="imagePreview" class="mt-4">
                            <img id="previewImage" src="#" alt="Preview" style="display: none; max-height: 150px; border-radius: 0.5rem;" />
                        </div>

                        <p class="text-muted mt-3 mb-0">Only support .jpg, .png, and .webp files</p>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
<script>
    document.getElementById('fileInput').addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const preview = document.getElementById('previewImage');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>

@endsection
