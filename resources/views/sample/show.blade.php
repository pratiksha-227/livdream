@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4 px-4">
        <div>
            <h2 class="fw-bold mb-1 text-primary">View Display Cost</h2>
        </div>
        <div class="text-end px-4 mt-4">
            <a href="{{ route('samples.edit', $sample->id) }}" class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm hover-lift">
                <i class="fas fa-pen"></i>
                <span>Edit Sample</span>
            </a>
        </div>
    </div>

    <div class="row g-4 px-4">
        <!-- Sample Details -->
        <div class="col-lg-6 col-md-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="mb-3 text-primary">Sample Details</h5>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Company</label>
                        <input type="text" class="form-control" value="{{ $sample->company->name ?? '-' }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Sample Name</label>
                        <input type="text" class="form-control" value="{{ $sample->sample_name }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Sample Cost</label>
                        <input type="text" class="form-control" value="₹{{ $sample->sample_cost }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Sample Color</label>
                        <input type="text" class="form-control" value="{{ $sample->sample_color }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Display Area Required</label>
                        <div class="row">
                            <div class="col-4">
                                <label class="form-label">Length</label>
                                <input type="text" class="form-control" value="{{ $sample->length ?? '-' }}" readonly>
                            </div>
                            <div class="col-4">
                                <label class="form-label">Width</label>
                                <input type="text" class="form-control" value="{{ $sample->width ?? '-' }}" readonly>
                            </div>
                            <div class="col-4">
                                <label class="form-label">Thickness</label>
                                <input type="text" class="form-control" value="{{ $sample->thickness ?? '-' }}" readonly>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Display Product Image -->
        <div class="col-lg-6 col-md-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-center align-items-center">
                    <h5 class="mb-3 text-primary">Display Product Image</h5>

                    <div id="imagePreview" class="mt-4">
                        @if ($sample->product_image)
                            <img src="{{ asset('storage/sample_images/' . $sample->product_image) }}" alt="Sample Image" style="max-height: 150px; border-radius: 0.5rem;" />
                        @else
                            <img src="{{ asset('images/no-image.png') }}" alt="No Image" style="max-height: 150px; border-radius: 0.5rem;" />
                        @endif
                    </div>

                    <p class="text-muted mt-3 mb-0">Image format: .jpg, .png, .webp</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
