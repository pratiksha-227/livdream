@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fw-bold text-primary">Relation Management</h2>
                <a href="{{ route('relations.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Relation
                </a>
            </div>

            <form action="{{ route('relations.index') }}" method="GET" class="mb-3">
                <div class="card p-3 shadow-sm">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa fa-search text-primary"></i>
                                </span>
                                <input type="text" name="search" class="form-control"
                                    placeholder="Search relations..." value="{{ request('search') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <div class="card shadow-sm">
                <table class="table">
                    <thead class="table-light">
                        <tr>
                            <th>Sr No</th>
                            <th>Relation Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($relations as $index => $relation)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $relation->name }}</td>
                                <td>
                                    <a href="{{ route('relations.show', $relation->id) }}" class="text-info me-2"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('relations.edit', $relation->id) }}" class="text-warning me-2"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('relations.destroy', $relation->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Delete this relation?')" class="btn btn-link text-danger p-0 m-0"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center">No relations found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
