<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Lived Dream')</title>
    <link rel="icon" href="{{ asset('img/WhatsApp Image 2025-02-21 at 12.10.11 1.png') }}" type="image/png">

    <!-- CSRF Token for AJAX requests -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/quotation.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=menu" />

    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding-top: 60px; /* To offset fixed navbar */
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            z-index: 1300;
            background-color: #fff;
            padding: 0.5rem 1rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .navbar-brand {
            color: black;
            text-decoration: none;
            gap: 5%;
            display: flex;
            align-items: center;
        }
        @media (max-width: 991px) {
            .navbar {
                z-index: 1080;
                width: 100%;
            }
            .navbar-brand {
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
            }
        }

        .navbar-customer-name {
            font-weight: bold;
            margin-left: 10px;
        }
    </style>
</head>
<body>
<div id="content-wrapper" class="d-flex flex-column">
    <!-- Add this greeting inside your navbar or wherever you want to show the customer name -->
  
    <div id="container-fluid d-flex justify-content-between align-items-centr">
        <nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('img/WhatsApp Image 2025-02-21 at 12.10.11 1.png') }}" alt="Image" style="height:32px">
                <h4 class="mb-0 fs-5">Lived Dream</h4>
            </a>

            <!-- Universal Navigation for All Users -->
            <div class="d-none d-lg-flex ms-3 align-items-center">
                @php
                    $zones = \App\Models\Zone::select('id','zones','latitude','longitude')->get();
                    $currentZoneId = session('selected_zone_id');
                    $userType = auth()->check() ? (int)Auth::user()->usertype : 0;
                @endphp
                
                <!-- Zone Selection - Different for each user type -->
                @if($userType === 3 || auth()->guest())
                    <!-- Customer/Guest: Zone dropdown with search -->
                    <form class="d-flex align-items-center me-3" action="{{ route('quotations.product_list') }}" method="GET">
                        <select class="form-select form-select-sm me-2" name="zone" id="navbarZoneSelect" style="min-width: 180px;">
                            <option value="">Select Zone</option>
                            @foreach($zones as $zone)
                                <option value="{{ $zone->id }}" {{ (string)$currentZoneId === (string)$zone->id ? 'selected' : '' }}>{{ $zone->zones }}</option>
                            @endforeach
                        </select>
                        <input class="form-control form-control-sm me-2" type="text" name="q" placeholder="Search products">
                        <button class="btn btn-sm btn-outline-primary" type="submit">Search</button>
                    </form>
                @elseif($userType === 1 || $userType === 2)
                    <!-- Admin/Employee: No zone selection in left side (moved to right) -->
                @endif
                
                <!-- Product Pages - Accessible to All Users -->
                <!-- <div class="dropdown me-3">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" id="productsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-box me-1"></i>Products
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="productsDropdown">
                        <li><a class="dropdown-item" href="{{ route('quotations.product_list') }}">
                            <i class="fas fa-list me-2"></i>Product Catalog
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('common.ecommerce') }}">
                            <i class="fas fa-shopping-bag me-2"></i>Ecommerce Store
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('common.services') }}">
                            <i class="fas fa-tools me-2"></i>Services
                        </a></li>
                    </ul>
                </div> -->
                
                <!-- User-specific actions -->
                 @if($userType === 1 || $userType === 2)
                     <!-- Admin/Employee Actions -->
                     <!-- Cart button removed - moved to right side -->
                 @elseif($userType === 3)
                    <!-- Customer Actions -->
                    <a href="{{ route('ecommerce.cart') }}" class="btn btn-outline-primary btn-sm me-3 position-relative">
                        <i class="fas fa-shopping-cart me-1"></i>Cart
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartBadge">
                            0
                        </span>
                    </a>
                    
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                    </a>
                @else
                    <!-- Guest Actions -->
                    <a href="{{ route('ecommerce.cart') }}" class="btn btn-outline-primary btn-sm me-3">
                        <i class="fas fa-shopping-cart me-1"></i>Cart
                    </a>
                    
                    <a href="{{ route('login.customer') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-sign-in-alt me-1"></i>Login
                    </a>
                @endif
            </div>

            <ul class="navbar-nav ms-auto">
                @if($userType === 1 || $userType === 2)
                    <!-- Admin/Employee: Quick Actions and Location dropdowns -->
                    <li class="nav-item d-flex align-items-center me-3">
                        <div class="btn-group me-2">
                            <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" id="quickActionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-plus me-2"></i>Quick Actions
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="quickActionsDropdown">
                                <!-- <li><a class="dropdown-item" href="{{ route('quotations.new_quotation') }}">
                                    <i class="fas fa-file-invoice me-2"></i>New Quotation
                                </a></li> -->
                                <li><a class="dropdown-item" href="{{ route('quotations.index') }}">
                                    <i class="fas fa-list me-2"></i>All Quotations
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a></li>
                            </ul>
                        </div>
                        
                        <div class="btn-group">
                            <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" id="locationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                @if($currentZoneId)
                                    @php
                                        $currentZone = $zones->firstWhere('id', $currentZoneId);
                                        $displayText = $currentZone ? $currentZone->zones : 'Location';
                                    @endphp
                                    {{ $displayText }}
                                @else
                                    Location
                                @endif
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="locationDropdown">
                                <li><h6 class="dropdown-header">Location Options</h6></li>
                                <li>
                                    <a class="dropdown-item" href="#" onclick="detectLocation()">
                                        <i class="fas fa-crosshairs me-2 text-primary"></i>Detect My Location
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><h6 class="dropdown-header">Select Zone Manually</h6></li>
                                @foreach($zones as $zone)
                                    <li>
                                        <a class="dropdown-item {{ (string)$currentZoneId === (string)$zone->id ? 'active' : '' }}" 
                                           href="#" onclick="selectZone({{ $zone->id }}, '{{ $zone->zones }}')">
                                            <i class="fas fa-map-pin me-2 text-muted"></i>{{ $zone->zones }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        
                        <!-- Cart Icon -->
                        <a href="{{ route('quotations.product_cart') }}" class="nav-link position-relative me-3">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartBadge">
                                0
                            </span>
                        </a>
                @endif
                
                @guest
                    <li class="nav-item d-flex align-items-center">
                        <a class="nav-link" href="{{ route('login.customer') }}">Hello, <strong>Sign in</strong></a>
                    </li>
                @endguest

                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button"
                           data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="d-none d-lg-inline text-dark small me-2">
                                @php
                                    $u = auth()->user();
                                    $displayName = $u->username ?? null;
                                    $type = (int) ($u->usertype ?? 0);
                                    if (!$displayName) {
                                        if ($type === 1 && method_exists($u, 'admin') && $u->admin) {
                                            $displayName = $u->admin->username ?? $u->admin->email ?? 'Admin';
                                        } elseif ($type === 2 && method_exists($u, 'employee') && $u->employee) {
                                            $displayName = $u->employee->name ?? $u->employee->email ?? 'Employee';
                                        } elseif ($type === 3 && method_exists($u, 'customer') && $u->customer) {
                                            $displayName = $u->customer->name ?? $u->customer->email ?? 'Customer';
                                        }
                                    }
                                    if (!$displayName) { $displayName = 'User'; }
                                @endphp
                                <div class="text-end p-2">
                                    Hello, {{ $displayName }}
                                </div>
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); showLogoutPopup();">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </nav>
    </div>
</div>

<div class="main-content">
    <div class="container mt-4">
        @yield('content')
    </div>
</div>

<!-- Custom Logout Popup -->
<div id="custom-logout-popup" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.3); z-index:2000; align-items:center; justify-content:center;">
    <div style="background:#fff; padding:40px 32px; border-radius:14px; box-shadow:0 2px 24px rgba(0,0,0,0.18); min-width:380px; min-height:180px; text-align:center;">
        <div style="font-size:1.3rem; margin-bottom:32px;">Are you sure you want to logout?</div>
        <div style="display:flex; justify-content:center; gap:24px;">
            <button id="logout-yes" class="custom-logout-btn btn btn-primary" style="min-width:110px; min-height:48px; font-size:1.1rem;">Yes</button>
            <button id="logout-no" class="custom-logout-btn btn btn-secondary" style="min-width:110px; min-height:48px; font-size:1.1rem;">No</button>
        </div>
    </div>
</div>

<!-- Hidden Logout Form -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Show custom logout popup
    function showLogoutPopup() {
        document.getElementById('custom-logout-popup').style.display = 'flex';
    }

    // Hide popup when "No" clicked
    document.getElementById('logout-no').addEventListener('click', function() {
        document.getElementById('custom-logout-popup').style.display = 'none';
    });

    // Submit form when "Yes" clicked
    document.getElementById('logout-yes').addEventListener('click', function() {
        document.getElementById('logout-form').submit();
    });
</script>
<script>
    // Persist zone selection immediately when customer or guest changes it in navbar
    (function() {
        const sel = document.getElementById('navbarZoneSelect');
        if (sel) {
            sel.addEventListener('change', function() {
                const zoneId = this.value;
                if (!zoneId) return;
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('quotations.set_selected_zone') }}";
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                const zid = document.createElement('input');
                zid.type = 'hidden';
                zid.name = 'zone_id';
                zid.value = zoneId;
                form.appendChild(csrf);
                form.appendChild(zid);
                document.body.appendChild(form);
                form.submit();
            });
        }
    })();

    // Zone selection function for admin/employee
    function selectZone(zoneId, zoneName) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('quotations.set_selected_zone') }}";
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        const zid = document.createElement('input');
        zid.type = 'hidden';
        zid.name = 'zone_id';
        zid.value = zoneId;
        form.appendChild(csrf);
        form.appendChild(zid);
        document.body.appendChild(form);
        form.submit();
    }

    // Geolocation detection function
    function detectLocation() {
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by this browser.');
            return;
        }

        // Show loading state
        const button = document.querySelector('#locationDropdown');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Detecting...';
        button.disabled = true;

        navigator.geolocation.getCurrentPosition(
            function(position) {
                findNearestZone(position.coords.latitude, position.coords.longitude);
            },
            function(error) {
                alert('Unable to detect location. Please try again or select manually.');
                button.innerHTML = originalText;
                button.disabled = false;
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 300000
            }
        );
    }

    // Find nearest zone based on coordinates
    function findNearestZone(latitude, longitude) {
        const zones = @json($zones);
        let nearestZone = null;
        let minDistance = Infinity;

        zones.forEach(zone => {
            if (zone.latitude && zone.longitude) {
                const distance = calculateDistance(latitude, longitude, zone.latitude, zone.longitude);
                if (distance < minDistance) {
                    minDistance = distance;
                    nearestZone = zone;
                }
            }
        });

        if (nearestZone) {
            // Show success message
            const button = document.querySelector('#locationDropdown');
            button.innerHTML = `<i class="fas fa-check me-1"></i>${nearestZone.zones}`;
            button.classList.remove('btn-outline-secondary');
            button.classList.add('btn-success');
            
            // Set the zone
            selectZone(nearestZone.id, nearestZone.zones);
            
            // Reset button after 2 seconds
            setTimeout(() => {
                button.innerHTML = `<i class="fas fa-map-marker-alt me-1"></i>${nearestZone.zones}`;
                button.classList.remove('btn-success');
                button.classList.add('btn-outline-secondary');
                button.disabled = false;
            }, 2000);
        } else {
            alert('No zones found near your location. Please select manually.');
            const button = document.querySelector('#locationDropdown');
            button.innerHTML = '<i class="fas fa-map-marker-alt me-1"></i>Location';
            button.disabled = false;
        }
    }

    // Calculate distance between two coordinates using Haversine formula
    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371; // Earth's radius in kilometers
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    // Update cart badge count
    function updateCartBadge() {
        // This would typically fetch cart count from an API
        // For now, we'll use localStorage or sessionStorage
        const cartCount = localStorage.getItem('cartCount') || 0;
        const cartBadge = document.getElementById('cartBadge');
        if (cartBadge) {
            cartBadge.textContent = cartCount;
            cartBadge.style.display = cartCount > 0 ? 'inline' : 'none';
        }
    }

    // Initialize cart badge on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateCartBadge();
    });
</script>
@stack('scripts')
</body>
</html>
