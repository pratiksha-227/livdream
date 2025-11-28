@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1 text-primary">Application Area Details</h2>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('application_areas.edit', $application_area->id) }}" class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm hover-lift">
                        <i class="fas fa-edit"></i>
                        <span>Edit Area</span>
                    </a>
                    <a href="{{ route('application_areas.index') }}" class="btn btn-secondary px-4 py-2 d-flex align-items-center gap-2 shadow-sm hover-lift">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to List</span>
                    </a>
                </div>
            </div>

            <!-- Application Area Details Card -->
            <div class="card border-0 shadow-sm hover-lift">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h5 class="mb-0 text-primary">Area Information</h5>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Area Name</label>
                                <p class="form-control-plaintext">{{ $application_area->name }}</p>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Description</label>
                                <p class="form-control-plaintext">{{ $application_area->description ?: 'No description provided' }}</p>
                            </div>

                          
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
