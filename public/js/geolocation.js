class GeolocationManager {
    constructor() {
        this.isSupported = 'geolocation' in navigator;
        this.apiUrl = '/api/detect-zone';
        this.zonesApiUrl = '/api/zones-with-distance';
        this.isDetecting = false;
    }

    /**
     * Request user's current location
     */
    async requestLocation() {
        if (!this.isSupported) {
            this.showError('Geolocation is not supported by this browser.');
            return false;
        }

        if (this.isDetecting) {
            this.showError('Location detection is already in progress.');
            return false;
        }

        this.isDetecting = true;
        this.showLoading('Detecting your location...');

        const options = {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 300000 // 5 minutes
        };

        try {
            const position = await this.getCurrentPosition(options);
            const success = await this.detectZone(position.coords.latitude, position.coords.longitude);
            this.isDetecting = false;
            return success;
        } catch (error) {
            this.isDetecting = false;
            this.handleGeolocationError(error);
            return false;
        }
    }

    /**
     * Get current position using Promise
     */
    getCurrentPosition(options) {
        return new Promise((resolve, reject) => {
            navigator.geolocation.getCurrentPosition(resolve, reject, options);
        });
    }

    /**
     * Detect zone based on coordinates
     */
    async detectZone(latitude, longitude) {
        try {
            const response = await fetch(this.apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    latitude: latitude,
                    longitude: longitude
                })
            });

            const data = await response.json();

            if (data.success) {
                this.updateZoneSelection(data.zone);
                this.showSuccess(`Location detected: ${data.zone.name}`);
                return true;
            } else {
                this.showError(data.message);
                return false;
            }
        } catch (error) {
            console.error('Error detecting zone:', error);
            this.showError('Failed to detect your location zone.');
            return false;
        }
    }

    /**
     * Get all zones with distances from current location
     */
    async getZonesWithDistance(latitude, longitude) {
        try {
            const response = await fetch(this.zonesApiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    latitude: latitude,
                    longitude: longitude
                })
            });

            const data = await response.json();
            return data.success ? data.zones : [];
        } catch (error) {
            console.error('Error getting zones with distance:', error);
            return [];
        }
    }

    /**
     * Update zone selection in UI
     */
    updateZoneSelection(zone) {
        const zoneSelect = document.getElementById('navbarZoneSelect');
        if (zoneSelect) {
            zoneSelect.value = zone.id;
            // Trigger change event to update session
            zoneSelect.dispatchEvent(new Event('change'));
        }

        // Update any other zone display elements
        const zoneDisplay = document.getElementById('current-zone');
        if (zoneDisplay) {
            zoneDisplay.textContent = zone.name;
        }
    }

    /**
     * Handle geolocation errors
     */
    handleGeolocationError(error) {
        let message = 'Unable to retrieve your location. ';
        
        switch(error.code) {
            case error.PERMISSION_DENIED:
                message += 'Please allow location access to automatically detect your zone.';
                break;
            case error.POSITION_UNAVAILABLE:
                message += 'Location information is unavailable.';
                break;
            case error.TIMEOUT:
                message += 'Location request timed out.';
                break;
            default:
                message += 'An unknown error occurred.';
                break;
        }
        
        this.showError(message);
    }

    /**
     * Show success notification
     */
    showSuccess(message) {
        this.showNotification(message, 'success');
    }

    /**
     * Show error notification
     */
    showError(message) {
        this.showNotification(message, 'error');
    }

    /**
     * Show loading notification
     */
    showLoading(message) {
        this.showNotification(message, 'info');
    }

    /**
     * Show notification toast
     */
    showNotification(message, type) {
        // Remove existing notifications
        const existingToasts = document.querySelectorAll('.geolocation-toast');
        existingToasts.forEach(toast => toast.remove());

        // Create toast notification
        const toast = document.createElement('div');
        toast.className = `geolocation-toast alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px; max-width: 400px;';
        
        const iconClass = type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'spinner fa-spin';
        
        toast.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-${iconClass} me-2"></i>
                <span>${message}</span>
                ${type === 'info' ? '<div class="spinner-border spinner-border-sm ms-2" role="status"></div>' : ''}
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Auto remove after delay
        const delay = type === 'info' ? 0 : 5000;
        if (delay > 0) {
            setTimeout(() => {
                toast.remove();
            }, delay);
        }
    }

    /**
     * Check if geolocation is supported
     */
    isGeolocationSupported() {
        return this.isSupported;
    }
}

// Initialize geolocation manager
window.geolocationManager = new GeolocationManager();
