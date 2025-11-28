@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1 text-primary">Companies</h2>
                    <p class="text-muted mb-0">Manage your company records</p>
                </div>
                <a class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm hover-lift" href="{{ route('companies.create') }}">
                    <i class="fas fa-plus"></i> Add New Company
                </a>
            </div>

            <!-- Search & Filter Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <!-- Search -->
                        <div class="input-group search-group" style="max-width: 400px;">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="fa-solid fa-magnifying-glass text-primary"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 ps-0" id="searchInput" placeholder="Search companies...">
                        </div>
                        <!-- Action Buttons -->
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary d-flex align-items-center gap-2 hover-lift" id="filterBtn">
                                <i class="fa-solid fa-filter"></i>
                                <span>Filter</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Companies Table Card -->
            <div class="card border-0 shadow-sm hover-lift">
                <div class="card-body p-0">
                    <div id="companiesTableContainer">
                        @include('companies.partials.table', ['companies' => $companies])
                    </div>
                </div>
            </div>
            <div id="companiesPaginationContainer">
                @include('companies.partials.pagination', ['companies' => $companies])
            </div>
        </div>
    </div>
</div>

<!-- Filter Sidebar -->
<div id="filterSidebar" class="position-fixed bg-white shadow-lg" style="right: -350px; top: 0; height: 100vh; width: 350px; transition: 0.3s; z-index: 1050;">
    <div class="p-4" style="overflow-y: auto; max-height: 90vh;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 text-primary">Filter Companies</h5>
            <button class="btn btn-light btn-sm hover-lift" id="closeFilter">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="companyFilterForm">
            <div class="accordion" id="filterAccordion">
                <!-- Zone Filter -->
                <div class="accordion-item mb-2">
                    <h6 class="accordion-header" id="headingZone">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseZone" aria-expanded="false" aria-controls="collapseZone">
                            Zone
                        </button>
                    </h6>
                    <div id="collapseZone" class="accordion-collapse collapse" aria-labelledby="headingZone">
                        <div class="accordion-body">
                            @foreach($zones as $zone)
                                <div class="form-check mb-2">
                                    <input class="form-check-input zone-filter" type="checkbox" name="zone_ids[]" value="{{ $zone->id }}" id="zone_{{ $zone->id }}">
                                    <label class="form-check-label" for="zone_{{ $zone->id }}">{{ $zone->zones }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <!-- Service Type Filter -->
                <div class="accordion-item mb-2">
                    <h6 class="accordion-header" id="headingServiceType">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseServiceType" aria-expanded="false" aria-controls="collapseServiceType">
                            Service Type
                        </button>
                    </h6>
                    <div id="collapseServiceType" class="accordion-collapse collapse" aria-labelledby="headingServiceType">
                        <div class="accordion-body">
                            @foreach($serviceTypes as $type)
                                <div class="form-check mb-2">
                                    <input class="form-check-input service-type-filter" type="checkbox" name="service_types[]" value="{{ $type }}" id="service_type_{{ $type }}">
                                    <label class="form-check-label" for="service_type_{{ $type }}">{{ $type }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <!-- Company Name Filter -->
                <div class="accordion-item mb-2">
                    <h6 class="accordion-header" id="headingCompanyName">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCompanyName" aria-expanded="false" aria-controls="collapseCompanyName">
                            Company Name
                        </button>
                    </h6>
                    <div id="collapseCompanyName" class="accordion-collapse collapse" aria-labelledby="headingCompanyName">
                        <div class="accordion-body">
                            <input type="text" class="form-control" name="company_name" placeholder="Company Name">
                        </div>
                    </div>
                </div>
                <!-- Status Filter -->
                <div class="accordion-item mb-2">
                    <h6 class="accordion-header" id="headingStatus">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseStatus" aria-expanded="false" aria-controls="collapseStatus">
                            Status
                        </button>
                    </h6>
                    <div id="collapseStatus" class="accordion-collapse collapse" aria-labelledby="headingStatus">
                        <div class="accordion-body">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="status[]" value="active" id="status_active">
                                <label class="form-check-label" for="status_active">Active</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="status[]" value="inactive" id="status_inactive">
                                <label class="form-check-label" for="status_inactive">Inactive</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" name="company_name" id="companyNameInput">
            <div class="d-grid gap-2 mt-3">
                <button type="submit" class="btn btn-primary shadow-sm hover-lift">Apply Filters</button>
                <button type="button" class="btn btn-outline-secondary shadow-sm hover-lift" id="resetCompanyFilters">Reset Filters</button>
            </div>
        </form>
    </div>
</div>
<!-- Overlay for Filter Sidebar -->
<div id="filterOverlay" class="position-fixed bg-dark bg-opacity-50" style="top: 0; left: 0; width: 100%; height: 100%; display: none; z-index: 1040;"></div>

<style>
.hover-lift {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}
.hover-lift:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter Sidebar Elements
    const filterBtn = document.getElementById('filterBtn');
    const filterSidebar = document.getElementById('filterSidebar');
    const closeFilterBtn = document.getElementById('closeFilter');
    const filterOverlay = document.getElementById('filterOverlay');

    // Populate filters from URL parameters on page load
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('company_name')) {
        const searchVal = urlParams.get('company_name');
        document.getElementById('searchInput').value = searchVal;
        document.getElementById('companyNameInput').value = searchVal;
    }
    urlParams.getAll('zone_ids[]').forEach(zoneId => {
        const checkbox = document.querySelector(`input[name="zone_ids[]"][value="${zoneId}"]`);
        if (checkbox) checkbox.checked = true;
    });
    urlParams.getAll('service_types[]').forEach(type => {
        const checkbox = document.querySelector(`input[name="service_types[]"][value="${type}"]`);
        if (checkbox) checkbox.checked = true;
    });
    urlParams.getAll('status[]').forEach(status => {
        const checkbox = document.querySelector(`input[name="status[]"][value="${status}"]`);
        if (checkbox) checkbox.checked = true;
    });

    filterBtn.addEventListener('click', function() {
        filterSidebar.style.right = '0';
        filterOverlay.style.display = 'block';
        document.body.style.overflow = 'hidden';
    });

    const closeFilter = () => {
        filterSidebar.style.right = '-350px';
        filterOverlay.style.display = 'none';
        document.body.style.overflow = 'auto';
    };

    closeFilterBtn.addEventListener('click', closeFilter);
    filterOverlay.addEventListener('click', closeFilter);

    // AJAX filter logic (reuse your previous fetchCompanies logic)
    const filterForm = document.getElementById('companyFilterForm');
    const tableContainer = document.getElementById('companiesTableContainer');
    const paginationContainer = document.getElementById('companiesPaginationContainer');
    const resetBtn = document.getElementById('resetCompanyFilters');
    const searchInput = document.getElementById('searchInput');
    const companyNameInput = document.getElementById('companyNameInput');
    let searchTimeout;

    function fetchCompanies(url = "{{ route('companies.index') }}") {
        const formData = new FormData(filterForm);
        const params = new URLSearchParams();
        
        // Get existing URL parameters (like page number)
        if (url.includes('?')) {
            const urlObj = new URL(url, window.location.origin);
            urlObj.searchParams.forEach((value, key) => {
                params.append(key, value);
            });
        }
        
        // Add form data (filters)
        for (const [key, value] of formData.entries()) {
            // Don't duplicate page parameter
            if (key !== 'page' || !params.has('page')) {
                params.append(key, value);
            }
        }
        
        const baseUrl = url.split('?')[0];
        fetch(baseUrl + '?' + params.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            tableContainer.innerHTML = data.html;
            paginationContainer.innerHTML = data.pagination;
        })
        .catch(error => console.error('Error:', error));
    }

    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
      
        companyNameInput.value = searchInput.value;
        fetchCompanies();
    });

    resetBtn.addEventListener('click', function() {
        filterForm.reset();
        companyNameInput.value = '';
        searchInput.value = '';
        fetchCompanies();
    });

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            companyNameInput.value = searchInput.value;
            filterForm.dispatchEvent(new Event('submit'));
        }, 300); // 300ms debounce
    });

    // AJAX pagination - improved event delegation
    document.addEventListener('click', function(e) {
        // Check if clicked element or its parent is a pagination link
        let target = e.target;
        if (target.classList.contains('page-link') || target.closest('.page-link')) {
            const link = target.classList.contains('page-link') ? target : target.closest('.page-link');
            const url = link.getAttribute('href');
            
            // Only prevent default and fetch if there's a valid URL (not disabled links)
            if (url && url !== '#' && !link.closest('.page-item').classList.contains('disabled')) {
                e.preventDefault();
                fetchCompanies(url);
            }
        }
    });
});
</script>
@endsection
