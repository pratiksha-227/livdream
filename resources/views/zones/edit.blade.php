@extends('layouts.app')
@section('content')

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
      crossorigin=""/>

<!-- Leaflet JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Zone Form Card -->
            <form action="{{ route('zones.update', $zone->id) }}" method="POST" class="needs-validation" novalidate>
                @csrf
                @method('PUT')

                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1 text-primary">Edit Zone</h2>
                    </div>
                    <button class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm hover-lift" type="submit">
                        <i class="fas fa-save"></i>
                        <span>Update Zone</span>
                    </button>
                </div>

                <div class="card border-0 shadow-sm hover-lift">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <h5 class="mb-0 text-primary">Zone Details</h5>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Zone Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="zones" 
                                   class="form-control" 
                                   placeholder="Enter Zone Name"
                                   value="{{ old('zones', $zone->zones) }}"
                                   required>
                            <div class="invalid-feedback">
                                Please enter a Zone Name.
                            </div>
                        </div>

                        <!-- Geolocation Section -->
                        <div class="mb-4">
                            <h6 class="mb-3 text-primary fw-bold">Geolocation Settings</h6>
                            
                            <!-- Location Selection Options -->
                            <div class="mb-4">
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="locationMethod" id="currentLocation" value="current" {{ old('locationMethod', $zone->latitude && $zone->longitude ? 'select' : 'current') == 'current' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary" for="currentLocation">
                                        <i class="fas fa-location-arrow"></i> Use Current Location
                                    </label>

                                    <input type="radio" class="btn-check" name="locationMethod" id="selectLocation" value="select" {{ old('locationMethod', $zone->latitude && $zone->longitude ? 'select' : 'current') == 'select' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary" for="selectLocation">
                                        <i class="fas fa-map-marked-alt"></i> Select on Map
                                    </label>
                                </div>
                            </div>

                            <!-- Current Location Section -->
                            <div id="currentLocationSection" class="location-section" style="display: {{ old('locationMethod', $zone->latitude && $zone->longitude ? 'select' : 'current') == 'current' ? 'block' : 'none' }};">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold text-dark">Latitude</label>
                                            <input type="number" 
                                                   name="latitude" 
                                                   class="form-control" 
                                                   placeholder="e.g., 28.6139"
                                                   step="any"
                                                   min="-90"
                                                   max="90"
                                                   value="{{ old('latitude', $zone->latitude) }}">
                                            <small class="form-text text-muted">Enter latitude coordinate (-90 to 90)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold text-dark">Longitude</label>
                                            <input type="number" 
                                                   name="longitude" 
                                                   class="form-control" 
                                                   placeholder="e.g., 77.2090"
                                                   step="any"
                                                   min="-180"
                                                   max="180"
                                                   value="{{ old('longitude', $zone->longitude) }}">
                                            <small class="form-text text-muted">Enter longitude coordinate (-180 to 180)</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <button type="button" class="btn btn-primary btn-sm" id="getCurrentLocation">
                                        <i class="fas fa-map-marker-alt"></i> Get Current Location
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm ms-2" id="clearLocation">
                                        <i class="fas fa-times"></i> Clear Location
                                    </button>
                                </div>
                            </div>

                            <!-- Map Selection Section -->
                            <div id="mapLocationSection" class="location-section" style="display: {{ old('locationMethod', $zone->latitude && $zone->longitude ? 'select' : 'current') == 'select' ? 'block' : 'none' }};">
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-dark">Search Location</label>
                                    <div class="input-group">
                                        <input type="text" 
                                               id="locationSearch" 
                                               class="form-control" 
                                               placeholder="Search for a location...">
                                        <button class="btn btn-outline-primary" type="button" id="searchLocation">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Map Container -->
                                <div class="mb-3">
                                    <div id="map" style="height: 400px; width: 100%; border-radius: 8px; border: 1px solid #dee2e6;"></div>
                                    <small class="form-text text-muted">Click on the map to select location</small>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold text-dark">Selected Latitude</label>
                                            <input type="number" 
                                                   id="selectedLatitude" 
                                                   class="form-control" 
                                                   readonly
                                                   value="{{ old('latitude', $zone->latitude) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold text-dark">Selected Longitude</label>
                                            <input type="number" 
                                                   id="selectedLongitude" 
                                                   class="form-control" 
                                                   readonly
                                                   value="{{ old('longitude', $zone->longitude) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">Coverage Radius (km)</label>
                                <input type="number" 
                                       name="radius" 
                                       class="form-control" 
                                       placeholder="10"
                                       min="1"
                                       max="1000"
                                       value="{{ old('radius', $zone->radius ?? 10) }}">
                                <small class="form-text text-muted">Radius in kilometers for zone coverage</small>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector('.needs-validation');
    form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });

    // Global variables
    let map = null;
    let marker = null;
    let currentLocationMarker = null;
    
    // DOM elements
    const getCurrentLocationBtn = document.getElementById('getCurrentLocation');
    const clearLocationBtn = document.getElementById('clearLocation');
    const latitudeInput = document.querySelector('input[name="latitude"]');
    const longitudeInput = document.querySelector('input[name="longitude"]');
    const selectedLatitudeInput = document.getElementById('selectedLatitude');
    const selectedLongitudeInput = document.getElementById('selectedLongitude');
    const locationSearchInput = document.getElementById('locationSearch');
    const searchLocationBtn = document.getElementById('searchLocation');
    const currentLocationRadio = document.getElementById('currentLocation');
    const selectLocationRadio = document.getElementById('selectLocation');
    const currentLocationSection = document.getElementById('currentLocationSection');
    const mapLocationSection = document.getElementById('mapLocationSection');

    // Location method toggle
    currentLocationRadio.addEventListener('change', function() {
        if (this.checked) {
            currentLocationSection.style.display = 'block';
            mapLocationSection.style.display = 'none';
            if (map) {
                map.remove();
                map = null;
            }
        }
    });

    selectLocationRadio.addEventListener('change', function() {
        if (this.checked) {
            currentLocationSection.style.display = 'none';
            mapLocationSection.style.display = 'block';
            initializeMap();
        }
    });

    // Initialize map
    function initializeMap() {
        if (map) return;

        // Use existing coordinates or default center
        const existingLat = parseFloat(selectedLatitudeInput.value) || 28.6139;
        const existingLng = parseFloat(selectedLongitudeInput.value) || 77.2090;
        const defaultCenter = [existingLat, existingLng];
        
        map = L.map('map').setView(defaultCenter, 10);

        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Add existing marker if coordinates exist
        if (selectedLatitudeInput.value && selectedLongitudeInput.value) {
            marker = L.marker([existingLat, existingLng]).addTo(map);
        }

        // Add click event to map
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            
            // Update selected coordinates
            selectedLatitudeInput.value = lat.toFixed(8);
            selectedLongitudeInput.value = lng.toFixed(8);
            
            // Update main form inputs
            latitudeInput.value = lat.toFixed(8);
            longitudeInput.value = lng.toFixed(8);
            
            // Add or update marker
            if (marker) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng]).addTo(map);
            }
            
            showAlert('Location selected on map!', 'success');
        });

        // Try to get user's current location for initial map center
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    
                    // Only center if no existing coordinates
                    if (!selectedLatitudeInput.value || !selectedLongitudeInput.value) {
                        map.setView([userLat, userLng], 13);
                    }
                    
                    // Add current location marker
                    if (currentLocationMarker) {
                        currentLocationMarker.remove();
                    }
                    currentLocationMarker = L.marker([userLat, userLng], {
                        icon: L.divIcon({
                            className: 'current-location-marker',
                            html: '<i class="fas fa-location-arrow text-primary" style="font-size: 20px;"></i>',
                            iconSize: [20, 20],
                            iconAnchor: [10, 10]
                        })
                    }).addTo(map);
                    
                    currentLocationMarker.bindPopup('Your current location').openPopup();
                },
                function(error) {
                    console.log('Could not get current location for map center');
                }
            );
        }
    }

    // Search location functionality
    searchLocationBtn.addEventListener('click', function() {
        const query = locationSearchInput.value.trim();
        if (!query) {
            showAlert('Please enter a location to search.', 'warning');
            return;
        }

        // Use Nominatim API for geocoding
        const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`;
        
        searchLocationBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        searchLocationBtn.disabled = true;

        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data && data.length > 0) {
                    const result = data[0];
                    const lat = parseFloat(result.lat);
                    const lng = parseFloat(result.lon);
                    
                    // Update map view
                    map.setView([lat, lng], 15);
                    
                    // Update coordinates
                    selectedLatitudeInput.value = lat.toFixed(8);
                    selectedLongitudeInput.value = lng.toFixed(8);
                    latitudeInput.value = lat.toFixed(8);
                    longitudeInput.value = lng.toFixed(8);
                    
                    // Add marker
                    if (marker) {
                        marker.setLatLng([lat, lng]);
                    } else {
                        marker = L.marker([lat, lng]).addTo(map);
                    }
                    
                    showAlert(`Location found: ${result.display_name}`, 'success');
                } else {
                    showAlert('Location not found. Please try a different search term.', 'warning');
                }
            })
            .catch(error => {
                console.error('Search error:', error);
                showAlert('Error searching for location. Please try again.', 'error');
            })
            .finally(() => {
                searchLocationBtn.innerHTML = '<i class="fas fa-search"></i>';
                searchLocationBtn.disabled = false;
            });
    });

    // Enter key search
    locationSearchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchLocationBtn.click();
        }
    });

    // Get current location (for current location method)
    getCurrentLocationBtn.addEventListener('click', function() {
        if (navigator.geolocation) {
            getCurrentLocationBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Getting Location...';
            getCurrentLocationBtn.disabled = true;

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    latitudeInput.value = position.coords.latitude.toFixed(8);
                    longitudeInput.value = position.coords.longitude.toFixed(8);
                    
                    getCurrentLocationBtn.innerHTML = '<i class="fas fa-map-marker-alt"></i> Get Current Location';
                    getCurrentLocationBtn.disabled = false;
                    
                    showAlert('Location obtained successfully!', 'success');
                },
                function(error) {
                    getCurrentLocationBtn.innerHTML = '<i class="fas fa-map-marker-alt"></i> Get Current Location';
                    getCurrentLocationBtn.disabled = false;
                    
                    let errorMessage = 'Unable to get your location. ';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage += 'Please allow location access.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage += 'Location information unavailable.';
                            break;
                        case error.TIMEOUT:
                            errorMessage += 'Location request timed out.';
                            break;
                        default:
                            errorMessage += 'An unknown error occurred.';
                            break;
                    }
                    showAlert(errorMessage, 'error');
                }
            );
        } else {
            showAlert('Geolocation is not supported by this browser.', 'error');
        }
    });

    // Clear location
    clearLocationBtn.addEventListener('click', function() {
        latitudeInput.value = '';
        longitudeInput.value = '';
        if (selectedLatitudeInput) selectedLatitudeInput.value = '';
        if (selectedLongitudeInput) selectedLongitudeInput.value = '';
        if (marker) {
            marker.remove();
            marker = null;
        }
        showAlert('Location cleared.', 'info');
    });

    // Show alert function
    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Insert before the form
        const container = document.querySelector('.container-fluid');
        container.insertBefore(alertDiv, container.firstChild);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }

    // Initialize map if select location is already selected
    if (selectLocationRadio.checked) {
        initializeMap();
    }
});
</script>

<style>
.current-location-marker {
    background: transparent;
    border: none;
}

.location-section {
    transition: all 0.3s ease;
}

#map {
    cursor: crosshair;
}

.btn-check:checked + .btn-outline-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
}
</style>

@endsection