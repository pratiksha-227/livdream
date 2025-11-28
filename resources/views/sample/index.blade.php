@extends('layouts.app')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 p-4">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fw-bold text-primary">Samples</h2>
                <a href="{{ route('sample.create') }}" class="btn btn-primary px-3 hover-lift">
                    <i class="fas fa-plus"></i> Create New Sample
                </a>
            </div>

            <!-- Search & Filter Section -->
            <form action="{{ route('sample.index') }}" method="GET" class="mb-3">
                <div class="card p-3 border-0 shadow-sm w-100">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-6">
                            <div class="input-group" style="width: 100%; max-width: 400px;">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fa-solid fa-magnifying-glass text-primary"></i>
                                </span>
                                <input type="text" class="form-control border-start-0"
                                    placeholder="Search samples..." name="search" 
                                    value="{{ request('search') }}">
                                <button type="submit" class="btn btn-primary d-none" id="searchSubmitBtn"></button>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                <button type="button" class="btn btn-outline-danger hover-lift btn-sm" id="toggleBulkDelete">
                                    <i class="fa-solid fa-trash"></i> Bulk Delete
                                </button>

                                <!-- confirmDeleteBtn toggled by JS, initially hidden -->
                                <button type="submit" class="btn btn-danger hover-lift btn-sm d-none"
                                    id="confirmDeleteBtn" form="bulkDeleteForm">
                                    <i class="fa-solid fa-trash"></i> Delete Selected
                                </button>

                                <button class="btn btn-outline-primary hover-lift btn-sm" id="filterBtn" type="button">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Samples Table -->
            <form action="{{ route('samples.bulk-delete') }}" method="POST" id="bulkDeleteForm">
                @csrf
                <div class="card mt-3 border-0 shadow-sm table-responsive custom-card">
                    <table class="table align-middle">
                        <thead class="table-light">
                        <tr>
                            <th class="bulk-checkbox-header d-none">
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>Sr No</th>
                            <th>Company</th>
                            <th>Sample Img</th>
                            <th>Sample Name</th>
                            <th>Sample Cost</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($samples as $index => $sample)
                        <tr>
                            <td class="bulk-checkbox-cell d-none">
                                <input type="checkbox" class="selectItem" name="selected_samples[]" form="bulkDeleteForm"
                                    value="{{ $sample->id }}">
                            </td>
                            <td>{{ $sample->id }}</td>
                            <td>{{ $sample->company?->name ?? 'N/A' }}</td>
                            <td>
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    @if ($sample->product_image)
                                        <img src="{{ asset('storage/sample_images/' . $sample->product_image) }}" alt="Sample Image" style="width: 50px; height: 50px;">
                                    @else
                                        <img src="{{ asset('images/no-image.png') }}" alt="No Image" style="width: 50px; height: 50px;">
                                    @endif
                                </div>
                            </td>
                            <td>{{ $sample->sample_name }}</td>
                            <td>₹{{ $sample->sample_cost }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <div class="view">
                                        <a class="dropdown-item text-info" href="{{ route('samples.show', $sample->id) }}">
                                        <i class="fas fa-eye"></i></i>
                                        </a>
                                    </div>
                                    <div class="edit">
                                        <a class="dropdown-item hover-lift" href="{{ route('samples.edit', $sample->id) }}">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                    </div>
                                    <div class="delet">
                                        
                                        <form action="{{ route('samples.destroy', $sample->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this sample?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="dropdown-item text-danger border-0 bg-transparent" type="submit" title="Delete">
                                                <i class="fa-solid fa-trash fa-lg" style="color: #ec1313;"></i> 
                                            </button>
                                        </form>
                                    </div>
                                   
                                </div>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No samples found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Filter Sidebar -->
            <div id="filterSidebar" class="position-fixed bg-white shadow-lg p-4"
                 style="right: -300px; top: 0; height: 100vh; width: 300px; transition: 0.3s; z-index: 1050;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 text-primary">Filter Options</h5>
                    <button class="btn btn-light btn-sm hover-lift" id="closeFilter">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <hr>
                <div>
                    <h6 class="fw-bold mb-2">Company</h6>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="company1">
                        <label class="form-check-label" for="company1">Company A</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="company2">
                        <label class="form-check-label" for="company2">Company B</label>
                    </div>
                </div>
                <div class="mt-3">
                    <h6 class="fw-bold mb-2">Product</h6>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="product1">
                        <label class="form-check-label" for="product1">Product X</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="product2">
                        <label class="form-check-label" for="product2">Product Y</label>
                    </div>
                </div>
                <button class="btn btn-primary w-100 mt-4 hover-lift">Apply Filter</button>
                <button class="btn btn-outline-secondary w-100 mt-2 hover-lift" id="closeFilterBtn">
                    Close
                </button>
            </div>

            <!-- Overlay -->
            <div id="filterOverlay" class="position-fixed bg-dark bg-opacity-50"
                 style="top: 0; left: 0; width: 100%; height: 100%; display: none; z-index: 1040;"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const selectAllCheckbox = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.selectItem');
    const toggleBulkDeleteBtn = document.getElementById('toggleBulkDelete');
    const bulkCheckboxHeaders = document.querySelectorAll('.bulk-checkbox-header');
    const bulkCheckboxCells = document.querySelectorAll('.bulk-checkbox-cell');
    const bulkDeleteForm = document.getElementById('bulkDeleteForm');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    let bulkDeleteVisible = false;

    // Toggle checkbox columns and confirm button
    if (toggleBulkDeleteBtn) {
        toggleBulkDeleteBtn.addEventListener('click', function () {
            bulkDeleteVisible = !bulkDeleteVisible;

            bulkCheckboxHeaders.forEach(el => el.classList.toggle('d-none', !bulkDeleteVisible));
            bulkCheckboxCells.forEach(el => el.classList.toggle('d-none', !bulkDeleteVisible));
            confirmDeleteBtn.classList.toggle('d-none', !bulkDeleteVisible);

            toggleBulkDeleteBtn.textContent = bulkDeleteVisible ? 'Cancel' : 'Bulk Delete';

            // Clear selected checkboxes when hiding
            if (!bulkDeleteVisible) {
                if (selectAllCheckbox) selectAllCheckbox.checked = false;
                checkboxes.forEach(cb => cb.checked = false);
            }
        });
    }

    // Handle "Select All" checkbox
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function () {
            checkboxes.forEach(cb => cb.checked = selectAllCheckbox.checked);
        });
    }

    // Auto uncheck "Select All" if any single item is unchecked
    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            if (selectAllCheckbox) {
                if (!cb.checked) {
                    selectAllCheckbox.checked = false;
                } else {
                    const allChecked = Array.from(checkboxes).every(c => c.checked);
                    selectAllCheckbox.checked = allChecked;
                }
            }
        });
    });

    // Prevent submission if no items selected
    if (bulkDeleteForm) {
        bulkDeleteForm.addEventListener('submit', function (e) {
            e.preventDefault(); // Prevent default form submission
            
            const selected = document.querySelectorAll('.selectItem:checked');
            if (selected.length === 0) {
                alert('Please select at least one sample to delete.');
                return;
            }
            
            if (!confirm('Are you sure you want to delete the selected samples?')) {
                return;
            }

            // Get selected sample IDs
            const selectedIds = Array.from(selected).map(checkbox => checkbox.value);

            // Send AJAX request
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    selected_samples: selectedIds
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert(data.message || 'Error deleting samples');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while deleting samples. Please try again.');
            });
        });
    }

    // Filter Sidebar Toggle
    const filterBtn = document.getElementById('filterBtn');
    const filterSidebar = document.getElementById('filterSidebar');
    const filterOverlay = document.getElementById('filterOverlay');
    const closeFilter = document.getElementById('closeFilter');
    const closeFilterBtn = document.getElementById('closeFilterBtn');

    function openFilter() {
        filterSidebar.style.right = '0';
        filterOverlay.style.display = 'block';
    }
    function closeFilterFunc() {
        filterSidebar.style.right = '-300px';
        filterOverlay.style.display = 'none';
    }

    if(filterBtn){
        filterBtn.addEventListener('click', openFilter);
    }
    if(closeFilter){
        closeFilter.addEventListener('click', closeFilterFunc);
    }
    if(closeFilterBtn){
        closeFilterBtn.addEventListener('click', closeFilterFunc);
    }
    if(filterOverlay){
        filterOverlay.addEventListener('click', closeFilterFunc);
    }
});
</script>

@endsection
