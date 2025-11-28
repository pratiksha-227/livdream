@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary">Relation Details</h2>
                <a href="{{ route('relation.edit', $relation->id) }}" class="btn btn-primary">
                    <i class="fas fa-pencil-alt"></i> Edit Relation
                </a>
            </div>

            <div class="card border-0 shadow-sm hover-lift">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h5 class="mb-0 text-primary">Relation Info</h5>
                    </div>

                    <form>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Relation Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ $relation->name }}"
                                   readonly>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Description</label>
                            <textarea class="form-control"
                                      name="description"
                                      rows="3"
                                      readonly>{{ $relation->description }}</textarea>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
