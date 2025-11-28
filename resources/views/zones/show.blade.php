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
            <!-- Zone Details Card -->
            <div class="card border-0 shadow-sm hover-lift">
                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-center mb-4 p-4 pb-0">
                    <div>
                        <h2 class="fw-bold mb-1 text-primary">Zone Details</h2>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('zones.edit', $zone->id) }}" class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm hover-lift">
                            <i class="fas fa-edit"></i>
                            <span>Edit Zone</span>
                        </a>
                        <a href="{{ route('zones.index') }}" class="btn btn-outline-secondary px-4 py-2 d-flex align-items-center gap-2 shadow-sm hover-lift">
                            <i class="fas fa-arrow-left"></i>
                            <span>Back to Zones</span>
                        </a>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="mb-4">
                        <h5 class="mb-0 text-primary">Zone Information</h5>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Zone Name</label>
                        <input type="text" 
                               class="form-control" 
                               value="{{ $zone->zones }}"
                               readonly>
                    </div>

                    <!-- Geolocation Section -->
                    <div class="mb-4">
                        <h6 class="mb-3 text-primary fw-bold">Geolocation Information</h6>
                        
                        <!-- Location Display Options -->
                        <div class="mb-4">
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="viewMethod" id="coordinatesView" value="coordinates" checked>
                                <label class="btn btn-outline-primary" for="coordinatesView">
                                    <i class="fas fa-coordinates"></i> View Coordinates
                                </label>

                                <input type="radio" class="btn-check" name="viewMethod" id="mapView" value="map" {{ $zone->latitude && $zone->longitude ? '' : 'disabled' }}>
                                <label class="btn btn-outline-primary" for="mapView" {{ $zone->latitude && $zone->longitude ? '' : 'style="opacity: 0.5;"' }}>
                                    <i class="fas fa-map-marked-alt"></i> View on Map
                                </label>
                            </div>
                        </div>

                        <!-- Coordinates View Section -->
                        <div id="coordinatesViewSection" class="location-section">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">Latitude</label>
                                        <input type="text" 
                                               class="form-control" 
                                               value="{{ $zone->latitude ? number_format($zone->latitude, 8) : 'Not set' }}"
                                               readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">Longitude</label>
                                        <input type="text" 
                                               class="form-control" 
                                               value="{{ $zone->longitude ? number_format($zone->longitude, 8) : 'Not set' }}"
                                               readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">Coverage Radius (km)</label>
                                <input type="text" 
                                       class="form-control" 
                                       value="{{ $zone->radius ?? 'Not set' }}"
                                       readonly>
                            </div>

                            @if($zone->latitude && $zone->longitude)
                            <div class="mb-3">
                                <button type="button" class="btn btn-outline-primary btn-sm" id="copyCoordinates">
                                    <i class="fas fa-copy"></i> Copy Coordinates
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm ms-2" id="openInMaps">
                                    <i class="fas fa-external-link-alt"></i> Open in Maps
                                </button>
                            </div>
                            @endif
                        </div>

                        <!-- Map View Section -->
                        <div id="mapViewSection" class="location-section" style="display: none;">
                            @if($zone->latitude && $zone->longitude)
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">Zone Location</label>
                                <div id="map" style="height: 400px; width: 100%; border-radius: 8px; border: 1px solid #dee2e6;"></div>
                                <small class="form-text text-muted">Zone location on map</small>
                            </div>
                            @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                No location coordinates available for this zone.
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Global variables
    let map = null;
    let marker = null;
    
    // DOM elements
    const coordinatesViewRadio = document.getElementById('coordinatesView');
    const mapViewRadio = document.getElementById('mapView');
    const coordinatesViewSection = document.getElementById('coordinatesViewSection');
    const mapViewSection = document.getElementById('mapViewSection');
    const copyCoordinatesBtn = document.getElementById('copyCoordinates');
    const openInMapsBtn = document.getElementById('openInMaps');

    // View method toggle
    coordinatesViewRadio.addEventListener('change', function() {
        if (this.checked) {
            coordinatesViewSection.style.display = 'block';
            mapViewSection.style.display = 'none';
            if (map) {
                map.remove();
                map = null;
            }
        }
    });

    mapViewRadio.addEventListener('change', function() {
        if (this.checked) {
            coordinatesViewSection.style.display = 'none';
            mapViewSection.style.display = 'block';
            initializeMap();
        }
    });

    // Initialize map
    function initializeMap() {
        if (map) return;

        const zoneLat = {{ $zone->latitude ?? 'null' }};
        const zoneLng = {{ $zone->longitude ?? 'null' }};
        
        if (!zoneLat || !zoneLng) {
            showAlert('No coordinates available for this zone.', 'warning');
            return;
        }

        const zoneCenter = [zoneLat, zoneLng];
        
        map = L.map('map').setView(zoneCenter, 13);

        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Add zone marker
        marker = L.marker(zoneCenter).addTo(map);
        marker.bindPopup(`
            <strong>{{ $zone->zones }}</strong><br>
            Latitude: ${zoneLat.toFixed(8)}<br>
            Longitude: ${zoneLng.toFixed(8)}<br>
            Radius: {{ $zone->radius ?? 'Not set' }} km
        `).openPopup();

        // Add circle to show coverage radius
        @if($zone->radius)
        const radius = {{ $zone->radius }} * 1000; // Convert km to meters
        L.circle(zoneCenter, {
            color: '#0d6efd',
            fillColor: '#0d6efd',
            fillOpacity: 0.2,
            radius: radius
        }).addTo(map);
        @endif
    }

    // Copy coordinates functionality
    if (copyCoordinatesBtn) {
        copyCoordinatesBtn.addEventListener('click', function() {
            const lat = {{ $zone->latitude ?? 'null' }};
            const lng = {{ $zone->longitude ?? 'null' }};
            
            if (lat && lng) {
                const coordinates = `${lat.toFixed(8)}, ${lng.toFixed(8)}`;
                navigator.clipboard.writeText(coordinates).then(function() {
                    showAlert('Coordinates copied to clipboard!', 'success');
                }).catch(function() {
                    // Fallback for older browsers
                    const textArea = document.createElement('textarea');
                    textArea.value = coordinates;
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    showAlert('Coordinates copied to clipboard!', 'success');
                });
            }
        });
    }

    // Open in external maps
    if (openInMapsBtn) {
        openInMapsBtn.addEventListener('click', function() {
            const lat = {{ $zone->latitude ?? 'null' }};
            const lng = {{ $zone->longitude ?? 'null' }};
            
            if (lat && lng) {
                const mapsUrl = `https://www.google.com/maps?q=${lat},${lng}`;
                window.open(mapsUrl, '_blank');
            }
        });
    }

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
});
</script>

<style>
.location-section {
    transition: all 0.3s ease;
}

#map {
    cursor: default;
}

.btn-check:checked + .btn-outline-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
}

.btn-check:disabled + .btn-outline-primary {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>

@endsection