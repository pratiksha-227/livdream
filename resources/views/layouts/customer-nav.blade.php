<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lived Dream')</title>
    <link rel="icon" href="{{ asset('img/WhatsApp Image 2025-02-21 at 12.10.11 1.png') }}" type="image/png">

    
    <!-- CSRF Token for AJAX requests -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @php
        // Ensure zones variable is available
        if (!isset($zones)) {
            $zones = \App\Models\Zone::select('id', 'zones', 'latitude', 'longitude', 'radius')->get();
        }
    @endphp

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/quotation.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=menu" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2c5530;
            --secondary-color: #ff6b35;
            --accent-blue: #007bff;
            --light-gray: #f8f9fa;
            --white: #ffffff;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 4px 20px rgba(0, 0, 0, 0.15);
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 70px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--light-gray);
            min-height: 100vh;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hide any admin sidebar elements that might be present */
        .sidebar:not(.customer-sidebar) {
            display: none !important;
        }

        #sidebar:not(.customer-sidebar) {
            display: none !important;
        }

        /* Ensure only customer sidebar is visible */
        .customer-sidebar {
            display: block !important;
        }

        /* Location Button Styles */
        .location-btn {
            position: relative;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 249, 250, 0.95) 100%);
            border: 2px solid rgba(44, 85, 48, 0.15);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 1.2rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08), 0 2px 8px rgba(44, 85, 48, 0.1);
            backdrop-filter: blur(15px);
            overflow: hidden;
        }

        .location-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s;
        }

        .location-btn:hover::before {
            left: 100%;
        }

        .location-btn:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12), 0 3px 12px rgba(44, 85, 48, 0.15);
            border-color: rgba(44, 85, 48, 0.25);
            background: linear-gradient(135deg, rgba(255, 255, 255, 1) 0%, rgba(248, 249, 250, 1) 100%);
        }

        .location-btn:active {
            transform: translateY(0) scale(0.98);
        }

        .location-btn .location-status {
            position: absolute;
            top: -2px;
            right: -2px;
            font-size: 0.8rem;
        }

        .location-btn i.fa-map-marker-alt {
            color: #28a745;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }


        /* Wishlist Button Styles */
        .wishlist-btn {
            position: relative;
        }

        .wishlist-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--secondary-color);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .wishlist-btn:hover .wishlist-count {
            background: #e55a2b;
        }

        /* Cart Button Styles */
        .cart-btn {
            position: relative;
        }

        /* Top Navigation Bar - Responsive Design */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 70px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1030;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: visible;
        }

        .navbar .container-fluid {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1rem;
            overflow: visible;
        }

        /* Logo and Brand */
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            color: #000;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .navbar-brand .logo {
            height: 2rem;
            width: auto;
            transition: all 0.3s ease;
        }

        .navbar-brand .brand-text {
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Desktop Actions */
        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: transparent;
            border: none;
            color: #333;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
        }

        .action-btn:hover {
            background: rgba(0, 0, 0, 0.05);
            color: var(--primary-color);
            transform: translateY(-1px);
        }

        /* Mobile Actions */
        .mobile-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
        }

        .mobile-btn {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: transparent;
            border: none;
            color: #333;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
        }

        .mobile-btn:hover {
            background: rgba(0, 0, 0, 0.05);
            color: var(--primary-color);
        }

        /* Hamburger Menu */
        .navbar-toggler {
            background: transparent;
            border: none;
            color: #333;
            font-size: 1.2rem;
            padding: 0.5rem;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1050;
        }

        .navbar-toggler:hover {
            color: var(--primary-color);
            background: rgba(0, 0, 0, 0.05);
        }

        .navbar-toggler:focus {
            outline: none;
            box-shadow: none;
        }

        .navbar-toggler:active {
            transform: scale(0.95);
        }

        /* Sidebar Toggle Button - CERAMA Style */
        .sidebar-toggle {
            position: fixed;
            top: 12px;
            left: 25px;
            z-index: 1060;
            background: transparent;
            border: none;
            color: #000;
            font-size: 1.2rem;
            width: auto;
            height: auto;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            user-select: none;
            padding: 8px;
            font-weight: 400;
        }

        .sidebar-toggle:hover {
            background: rgba(0, 0, 0, 0.05);
            color: #000;
        }

        .sidebar-toggle:active {
            transform: scale(0.95);
        }

        .sidebar-toggle:focus {
            outline: none;
        }

        /* Customer Sidebar */
        .customer-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
            z-index: 1040;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateX(-100%);
            border-right: 1px solid rgba(0, 0, 0, 0.08);
            overflow-y: auto;
            overflow-x: hidden;
            will-change: transform;
            backface-visibility: hidden;
        }

        .customer-sidebar.show {
            transform: translateX(0) !important;
            visibility: visible !important;
            opacity: 1 !important;
            pointer-events: auto !important;
        }

        .customer-sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .customer-sidebar.hidden {
            transform: translateX(-100%) !important;
            visibility: hidden;
        }

        /* Sidebar Backdrop */
        .sidebar-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1030;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .sidebar-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        /* Sidebar Header */
        .sidebar-header {
            padding: 2rem 1.5rem 1rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            background: var(--primary-color);
            color: var(--white);
            text-align: center;
            position: relative;
        }

        /* Mobile Close Button - Desktop Style */
        .sidebar-close-mobile {
            position: absolute;
            top: 1rem;
            left: 1rem;
            z-index: 10;
        }

        .sidebar-close-btn {
            width: 35px;
            height: 35px;
            background: transparent;
            border: none;
            color: #000;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .sidebar-close-btn:hover {
            background: rgba(0, 0, 0, 0.05);
            color: #000;
        
        }

        .sidebar-close-btn:active {
            transform: scale(0.95);
        }

        .sidebar-close-btn:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.3);
        }

        .sidebar-logo {
            width: 60px;
            height: 60px;
            /* background: var(--secondary-color); */
            /* border-radius: 50%; */
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .sidebar-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            transition: all 0.3s ease;
        }

        .sidebar-subtitle {
            font-size: 0.85rem;
            opacity: 0.8;
            transition: all 0.3s ease;
        }

        /* Sidebar Navigation */
        .sidebar-nav {
            padding: 1.5rem 0;
            flex: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: var(--primary-color);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            position: relative;
            margin: 0.25rem 0;
        }

        .nav-item:hover {
            background: rgba(44, 85, 48, 0.1);
            color: var(--primary-color);
            border-left-color: var(--primary-color);
        }

        .nav-item.active {
            background: rgba(44, 85, 48, 0.1);
            color: var(--primary-color);
            border-left-color: var(--primary-color);
            font-weight: 600;
        }

        .nav-item i {
            width: 20px;
            font-size: 1.1rem;
            margin-right: 1rem;
            transition: all 0.3s ease;
        }

        .nav-text {
            font-weight: 500;
            transition: all 0.3s ease;
        }

        /* Cart Badge */
        .cart-badge {
            background: var(--secondary-color);
            color: var(--white);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: auto;
            text-align: center;
            transition: all 0.3s ease;
        }

        /* Zone Selector */
        .zone-selector {
            padding: 1.5rem;
            border-top: 1px solid rgba(0, 0, 0, 0.08);
            background: rgba(0, 123, 255, 0.05);
        }

        .zone-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .zone-select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            background: var(--white);
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        /* Main Content Area - Responsive */
        .main-content {
            margin-left: 0;
            margin-top: 70px;
            min-height: calc(100vh - 70px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #ffffff;
            padding: 2rem 1.5rem;
            width: 100%;
            box-sizing: border-box;
        }

        .main-content.sidebar-show {
            margin-left: 0;
        }

        .main-content.sidebar-collapsed {
            margin-left: var(--sidebar-collapsed-width);
        }

        .main-content.sidebar-hidden {
            margin-left: 0;
        }

        /* Content spacing improvements */
        .main-content h1,
        .main-content h2,
        .main-content h3,
        .main-content h4,
        .main-content h5,
        .main-content h6 {
            margin-bottom: 1.5rem;
        }

        .main-content .container-fluid {
            padding: 0;
        }

        .main-content .row {
            margin-left: 0;
            margin-right: 0;
        }

        .main-content .col-12 {
            padding-left: 0;
            padding-right: 0;
        }

        /* Top Bar Actions - CERAMA Style */
        .top-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-left: auto;
        }

        .top-actions .btn {
            padding: 0;
            border: none;
            background: transparent;
            color: #000;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .top-actions .btn:hover {
            background: rgba(0, 0, 0, 0.05);
            transform: none;
            box-shadow: none;
        }

        .top-actions .btn i {
            font-size: 1.2rem;
        }

        /* Dropdown styling for profile */
        .dropdown-toggle::after {
            display: none;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            padding: 0.5rem 0;
            z-index: 1055;
            min-width: 200px;
            position: absolute;
            right: 0;
            left: auto;
            display: none;
        }

        .dropdown-menu.show {
            display: block;
        }


        .dropdown-header {
            padding: 0.5rem 1rem;
            font-weight: 600;
            color: var(--primary-color);
            background-color: rgba(44, 85, 48, 0.05);
            border-bottom: 1px solid rgba(44, 85, 48, 0.1);
        }

        /* Mobile Collapse Menu */
        .navbar-collapse {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            z-index: 1020;
        }

        .navbar-nav {
            padding: 1rem;
        }

        .navbar-nav .nav-item {
            margin: 0.25rem 0;
        }

        .navbar-nav .nav-link {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            color: #333;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(44, 85, 48, 0.1);
            color: var(--primary-color);
        }

        /* Responsive Design */
        @media (max-width: 991px) {
            .customer-sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width);
            }

            .customer-sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                margin-top: 70px;
                padding: 1.5rem 1rem;
                width: 100%;
            }

            .sidebar-toggle {
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1060;
            }

            /* Mobile navbar adjustments */
            .navbar {
                height: 60px;
            }

            .navbar-brand .logo {
                height: 1.5rem;
            }

            .navbar-brand .brand-text {
                font-size: 1rem;
            }

            .mobile-btn {
                width: 32px;
                height: 32px;
                font-size: 0.9rem;
            }

            .navbar-toggler {
                width: 35px;
                height: 35px;
                font-size: 1.1rem;
            }

            /* Mobile sidebar close button */
            .sidebar-close-btn {
                width: 32px;
                height: 32px;
                font-size: 0.9rem;
            }

            .sidebar-close-mobile {
                top: 0.75rem;
                left: 0.75rem;
            }
            .dropdown-menu {
                min-width: 150px;
                z-index: 1055;
                background-color: #fff;
                border-radius: 12px;
                padding: 0.5rem 0;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
                border: none;
                margin-top: 0.5rem;
                right: 10px;
                left: auto;
                transform: none;
                position: absolute;
                top: 100%;
                display: none;
            }
            
            .dropdown-menu.show {
                display: block;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 1.25rem 0.75rem;
            }

            .navbar .container-fluid {
                padding: 0 0.75rem;
            }

            .navbar-brand .logo {
                height: 1.3rem;
            }

            .navbar-brand .brand-text {
                font-size: 0.9rem;
            }

            .mobile-btn {
                width: 30px;
                height: 30px;
                font-size: 0.8rem;
            }

            .navbar-toggler {
                width: 32px;
                height: 32px;
                font-size: 1rem;
            }

            .mobile-actions {
                gap: 0.25rem;
            }

            /* Smaller mobile sidebar close button */
            .sidebar-close-btn {
                width: 30px;
                height: 30px;
                font-size: 0.8rem;
            }

            .sidebar-close-mobile {
                top: 0.5rem;
                left: 0.5rem;
            }
            .dropdown-menu {
                min-width: 150px;
                z-index: 1055;
                background-color: #fff;
                border-radius: 12px;
                padding: 0.5rem 0;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
                border: none;
                margin-top: 0.5rem;
                right: 10px;
                left: auto;
                transform: none;
                position: absolute;
                top: 100%;
                display: none;
            }
            
            .dropdown-menu.show {
                display: block;
            }

        }

        /* Desktop specific styles */
        @media (min-width: 992px) {
            .navbar {
                height: 70px;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .navbar-brand .logo {
                height: 2rem;
            }

            .action-btn {
                width: 42px;
                height: 42px;
                font-size: 1.2rem;
            }

            .navbar-actions {
                gap: 1rem;
            }

             
        }


        /* Hide scrollbar for sidebar */
        .customer-sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .customer-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .customer-sidebar::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 2px;
        }

        .customer-sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.3);
        }

        /* Animation for smooth transitions */
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Mandatory Zone Selection Styles */
        .zone-selection-btn {
            transition: all 0.3s ease;
            border: 2px solid #e9ecef;
        }

        .zone-selection-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
            border-color: #007bff;
        }

        .zone-selection-btn:active {
            transform: translateY(0);
        }

        #mandatoryZoneModal .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }

        #mandatoryZoneModal .modal-header {
            border-bottom: none;
            padding: 2rem 2rem 1rem;
        }

        #mandatoryZoneModal .modal-body {
            padding: 2rem;
        }

        #mandatoryZoneModal .modal-footer {
            border-top: none;
            padding: 1rem 2rem 2rem;
        }

        /* Zone Selection Overlay */
        #zone-selection-overlay {
            backdrop-filter: blur(5px);
            animation: fadeIn 0.5s ease-in-out;
        }

        #zone-selection-overlay .btn {
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        #zone-selection-overlay .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }

       





        

    

    </style>
    
    @stack('styles')
</head>
<body>
        <!-- Top Navigation Bar - Responsive Design -->
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <!-- Mobile Hamburger Menu (Left) -->
                <button class="navbar-toggler d-lg-none" type="button" id="mobileSidebarToggle">
                <i class="fas fa-bars"></i>
            </button>

                <!-- Logo and Brand (Center) -->
                <a class="navbar-brand mx-auto" href="{{ route('customer.dashboard') }}">
                    <img src="{{ asset('img/WhatsApp Image 2025-02-21 at 12.10.11 1.png') }}" alt="Lived Dream" class="logo">
                    <span class="brand-text">Lived Dream</span>
                </a>

                <!-- Desktop Actions (Right) -->
                <div class="navbar-actions d-none d-lg-flex align-items-center">
                    <!-- Location Selector -->
                        <button class="btn location-btn" onclick="showZoneSelectionModal()" title="Select Location">
                            <i class="fa-solid fa-location-dot"></i>
                            @if(session('selected_zone_id'))
                                <span class="location-status"></span>
                            @endif
                        </button>

                 
                    <!-- <a href="#" class="btn action-btn" title="Search">
                            <i class="fas fa-search"></i>
                        </a>

                    <a href="#" class="btn action-btn wishlist-btn" title="Wishlist" id="wishlistBtn">
                            <i class="fas fa-heart"></i>
                            <span class="wishlist-count" id="wishlist-count" style="display:none;">0</span>
                        </a>

                 
                    <a href="{{ route('ecommerce.cart') }}" class="btn action-btn cart-btn" title="Cart">
                            <i class="fas fa-shopping-bag"></i>
                            @php
                                $cartCount = 0;
                                $cart = session('ecommerce_cart', []);
                                foreach($cart as $item) {
                                    $cartCount += $item['quantity'];
                                }
                            @endphp
                            @if($cartCount > 0)
                            <span class="cart-badge">{{ $cartCount }}</span>
                            @endif
                    </a> -->

                    <!-- Profile -->
                        @auth('client')
                        <div class="dropdown">
                            <button class="btn action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" title="Profile">
                                <i class="fas fa-user"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="dropdown-header">
                                    <i class="fas fa-user me-2"></i>{{ auth('client')->user()->name }}
                                </li>
                                <li><hr class="dropdown-divider"></li>      
                                <li><a class="dropdown-item" href="{{ route('quotations.index') }}">Quotations</a></li>
                                <li><a class="dropdown-item" href="{{ route('customer.dashboard') }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="#" id="wishlist-menu-item">My Wishlist</a></li>
                                <li><a class="dropdown-item" href="{{ route('ecommerce.cart') }}">My Cart</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('client.logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                        @else
                        <div class="d-flex align-items-center">
                            <span id="welcomeMessage" class="me-2 text-muted small" style="display: none;"></span>
                            <button class="btn action-btn" title="Login" onclick="showClientLoginModal()">
                                <i class="fas fa-user"></i>
                            </button>
                        </div>
                        @endauth
                </div>

                <!-- Mobile Actions (Right) -->
                <div class="mobile-actions d-lg-none">
                    <!-- Location -->
                    <button class="btn mobile-btn" onclick="showZoneSelectionModal()" title="Location">
                        <i class="fa-solid fa-location-dot"></i>
                    </button>

                  
                    <!-- <a href="{{ route('ecommerce.cart') }}" class="btn mobile-btn cart-btn" title="Cart">
                        <i class="fas fa-shopping-bag"></i>
                        @if($cartCount > 0)
                            <span class="cart-badge">{{ $cartCount }}</span>
                        @endif
                    </a> -->

                    <!-- Profile -->
                    @auth('client')
                        <div class="dropdown">
                            <button class="btn mobile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" title="Profile">
                                <i class="fas fa-user"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="dropdown-header">
                                    <i class="fas fa-user me-2"></i>{{ auth('client')->user()->name }}
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('quotations.index') }}">Quotations</a></li>
                                <li><a class="dropdown-item" href="{{ route('customer.dashboard') }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="#" id="wishlist-menu-item">My Wishlist</a></li>
                                <li><a class="dropdown-item" href="{{ route('ecommerce.cart') }}">My Cart</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('client.logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="d-flex align-items-center">
                            <span id="welcomeMessageMobile" class="me-2 text-muted small" style="display: none;"></span>
                            <button class="btn mobile-btn" title="Login" onclick="showClientLoginModal()">
                                <i class="fas fa-user"></i>
                            </button>
                        </div>
                    @endauth
                </div>

                <!-- Mobile Collapse Menu -->
               
            </div>
        </nav>


    <!-- Sidebar Toggle Button - CERAMA Style (Desktop only) -->
    <button class="sidebar-toggle d-none d-lg-block" id="sidebarToggle">
        <span style="font-weight: 400; font-size: 0.9rem;">MENU</span>
    </button>

    <!-- Sidebar Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Customer Sidebar -->
    <div class="customer-sidebar" id="customerSidebar">
        <!-- Sidebar Header -->
        <div class="sidebar-header">
            <div class="sidebar-close-mobile d-lg-none">
                <button class="btn sidebar-close-btn" id="sidebarCloseMobile" title="Close Sidebar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="sidebar-logo">
                <img src="{{ asset('img/WhatsApp Image 2025-02-21 at 12.10.11 1.png') }}" alt="Lived Dream Logo" >
            </div>
            <div class="sidebar-title">Lived Dream</div>
            <!-- <div class="sidebar-subtitle">Customer Portal</div> -->
        </div>

        <!-- Sidebar Navigation -->
        <nav class="sidebar-nav">
            <a href="{{ route('customer.dashboard') }}" class="nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span class="nav-text">Dashboard</span>
            </a>
            
            
            <a href="{{ route('ecommerce.cart') }}" class="nav-item">
                <i class="fas fa-shopping-bag"></i>
                <span class="nav-text">My Cart</span>
                @php
                    $sidebarCartCount = 0;
                    $sidebarCart = session('ecommerce_cart', []);
                    foreach($sidebarCart as $item) {
                        $sidebarCartCount += $item['quantity'];
                    }
                @endphp
                @if($sidebarCartCount > 0)
                    <span class="cart-badge">{{ $sidebarCartCount }}</span>
                @endif
            </a>
            
            <a href="#" class="nav-item">
                <i class="fas fa-heart"></i>
                <span class="nav-text">Wishlist</span>
            </a>
            
            <a href="#" class="nav-item">
                <i class="fas fa-box"></i>
                <span class="nav-text">Orders</span>
            </a>
            
            <a href="{{ route('quotations.index') }}" class="nav-item {{ request()->routeIs('quotations.index') ? 'active' : '' }}">
                <i class="fas fa-file-invoice"></i>
                <span class="nav-text">Quotations</span>
            </a>

            <a href="{{ route('common.services') }}" class="nav-item">
                <i class="fas fa-tools"></i>
                <span class="nav-text">Service Products</span>
            </a>

            <a href="{{ route('quotations.product_list') }}" class="nav-item">
                <i class="fas fa-box"></i>
                <span class="nav-text">Product Catalog</span>
            </a>
            
            <a href="{{ route('common.ecommerce') }}" class="nav-item">
                <i class="fas fa-shopping-bag"></i>
                <span class="nav-text">Ecommerce Store</span>
            </a>
            
            <!-- <a href="#" class="nav-item">
                <i class="fas fa-headset"></i>
                <span class="nav-text">Support</span>
            </a>
             -->
           
        </nav>

        <!-- Zone Selector -->
        <!-- <div class="zone-selector">
            <div class="zone-label">Select Your Zone</div>
            <select class="zone-select" id="zoneSelect" onchange="updateZone(this.value)">
                <option value="">Choose Zone</option>
                @foreach(isset($zones) ? $zones : [] as $zone)
                    <option value="{{ $zone->id }}" {{ session('selected_zone_id') == $zone->id ? 'selected' : '' }}>
                        {{ $zone->zones }}
                    </option>
                @endforeach
            </select>
            @if(session('selected_zone_id'))
                <div class="zone-info mt-2">
                    <small class="text-muted">Current: {{ isset($zones) ? ($zones->where('id', session('selected_zone_id'))->first()->zones ?? 'Unknown') : 'Unknown' }}</small>
                </div>
            @endif -->
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content" id="mainContent">
        @yield('content')
    </div>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- Client Phone Login Modal -->
    <div class="modal fade" id="clientLoginModal" tabindex="-1" aria-labelledby="clientLoginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="clientLoginModalLabel">
                        <i class="fas fa-user-circle me-2 text-primary"></i>Sign In / Register
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-2">
                    <form id="clientPhoneLoginForm">
                        @csrf
                        <div class="mb-3">
                            <label for="clientPhone" class="form-label">
                                <i class="fas fa-phone me-1"></i>Phone Number <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="clientPhone" name="phone" 
                                   placeholder="Enter your phone number" required maxlength="20">
                            <div class="invalid-feedback" id="clientPhoneError"></div>
                        </div>
                        <div class="mb-3">
                            <label for="clientName" class="form-label">
                                <i class="fas fa-user me-1"></i>Name <span class="text-muted">(Optional)</span>
                            </label>
                            <input type="text" class="form-control" id="clientName" name="name" 
                                   placeholder="Enter your name (defaults to 'walkin')" maxlength="255">
                            <!-- <small class="text-muted">If not provided, your name will be set as "walkin"</small> -->
                        </div>
                        <div class="">
                            <button type="submit" class="btn btn-primary" id="submitClientLogin">
                                <i class="fas fa-sign-in-alt me-2"></i>Continue
                            </button>
                        </div>
                    </form>
                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            New customers will be automatically registered
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // After-login Add-To-Cart handler
        (function() {
            try {
                const key = 'postLoginAddToCart';
                const raw = localStorage.getItem(key);
                if (!raw) return;
                const data = JSON.parse(raw);
                if (!data || !data.product_id) return;
                
                // Check if this is a quotation cart addition (allow redirect)
                if (window.pendingCartItem) {
                    console.log('Quotation cart addition detected, allowing redirect');
                    localStorage.removeItem(key);
                    return;
                }
                
                // Clear early to avoid duplicate adds
                localStorage.removeItem(key);
                
                // Show loading message
                console.log('Adding product to cart after login...');
                
                // Since backend now redirects, we'll just redirect to cart page
                // The product should already be added during the login process
                console.log('Redirecting to cart page after login...');
                window.location.href = "{{ route('quotations.product_cart') }}";
            } catch (e) {
                console.error('Error in post-login cart handler:', e);
                // Ignore errors but still try to redirect to cart
                setTimeout(() => {
                    window.location.href = "{{ route('quotations.product_cart') }}";
                }, 1000);
            }
        })();
        // Clean, simple sidebar functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Hide any admin sidebar elements
            hideAdminSidebar();
            initializeSidebar();
            initializeWishlist();
            checkZoneSelection();
            
            // Test mobile hamburger after a short delay
            setTimeout(() => {
                const mobileToggle = document.getElementById('mobileSidebarToggle');
                if (mobileToggle) {
                    console.log('🔍 Mobile toggle button found and ready');
                    console.log('Button element:', mobileToggle);
                    console.log('Button classes:', mobileToggle.className);
                    console.log('Button display style:', window.getComputedStyle(mobileToggle).display);
                } else {
                    console.error('❌ Mobile toggle button not found!');
                }
            }, 1000);
        });

        function hideAdminSidebar() {
            // Hide admin sidebar elements
            const adminSidebar = document.getElementById('sidebar');
            if (adminSidebar && !adminSidebar.classList.contains('customer-sidebar')) {
                adminSidebar.style.display = 'none';
            }
            
            // Hide admin sidebar toggle
            const adminToggle = document.getElementById('sidebartoggle');
            if (adminToggle) {
                adminToggle.style.display = 'none';
            }
            
            // Remove admin sidebar classes from body
            document.body.classList.remove('sidebar-collapsed');
        }

        function initializeSidebar() {
            const sidebar = document.getElementById('customerSidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            const mobileToggleBtn = document.getElementById('mobileSidebarToggle');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (!sidebar || (!toggleBtn && !mobileToggleBtn)) {
                console.error('Sidebar elements not found!');
                return;
            }

            console.log('✅ Sidebar initialized successfully');

            // Initialize hidden state
            updateSidebar('hidden');

            // Event listeners
            if (toggleBtn) {
                console.log('✅ Desktop toggle button found');
                toggleBtn.addEventListener('click', handleToggleClick);
            }
            if (mobileToggleBtn) {
                console.log('✅ Mobile toggle button found');
                mobileToggleBtn.addEventListener('click', handleToggleClick);
            }
            if (backdrop) {
                console.log('✅ Backdrop found');
                backdrop.addEventListener('click', handleBackdropClick);
            }
            
            // Mobile close button
            const mobileCloseBtn = document.getElementById('sidebarCloseMobile');
            if (mobileCloseBtn) {
                console.log('✅ Mobile close button found');
                mobileCloseBtn.addEventListener('click', handleCloseClick);
            }
            
            document.addEventListener('click', handleOutsideClick);

            // Global functions
            window.forceShowSidebar = () => updateSidebar('show');
            window.forceHideSidebar = () => updateSidebar('hidden');
            window.debugSidebar = debugSidebar;
            window.testSidebar = testSidebar;
            window.testMobileSidebar = testMobileSidebar;

            console.log('🎉 Sidebar ready! Use: forceShowSidebar(), forceHideSidebar(), debugSidebar(), testSidebar(), testMobileSidebar()');

            function handleToggleClick(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('🍔 Hamburger clicked!');
                const currentState = sidebar.classList.contains('show') ? 'hidden' : 'show';
                console.log('Current state:', currentState);
                updateSidebar(currentState);
            }

            function handleBackdropClick(e) {
                e.preventDefault();
                e.stopPropagation();
                updateSidebar('hidden');
            }

            function handleCloseClick(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('❌ Mobile close button clicked!');
                updateSidebar('hidden');
            }

            function handleOutsideClick(e) {
                if (sidebar && toggleBtn && backdrop) {
                    const isClickOnSidebar = sidebar.contains(e.target);
                    const isClickOnToggle = toggleBtn.contains(e.target);
                    const isClickOnBackdrop = backdrop.contains(e.target);
                    
                    if (!isClickOnSidebar && !isClickOnToggle && isClickOnBackdrop) {
                        updateSidebar('hidden');
                    }
                }
            }

            function updateSidebar(state) {
                if (!sidebar) {
                    console.error('❌ Sidebar not found!');
                    return;
                }

                console.log('🔄 Updating sidebar to:', state);

                // Remove all state classes
                sidebar.classList.remove('collapsed', 'show', 'hidden');
                if (backdrop) backdrop.classList.remove('show');

                // Apply new state
                setTimeout(() => {
                    switch(state) {
                        case 'show':
                            sidebar.classList.add('show');
                            if (backdrop) backdrop.classList.add('show');
                            if (toggleBtn) toggleBtn.innerHTML = '<i class="fas fa-times"></i>';
                            if (mobileToggleBtn) mobileToggleBtn.innerHTML = '<i class="fas fa-times"></i>';
                            console.log('✅ Sidebar shown');
                            break;
                        case 'hidden':
                            sidebar.classList.add('hidden');
                            if (toggleBtn) toggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
                            if (mobileToggleBtn) mobileToggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
                            console.log('✅ Sidebar hidden');
                            break;
                        default:
                            if (toggleBtn) toggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
                            if (mobileToggleBtn) mobileToggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
                            break;
                    }
                }, 10);
            }

            function debugSidebar() {
                console.log('=== SIDEBAR DEBUG ===');
                console.log('Sidebar:', sidebar);
                console.log('Toggle:', toggleBtn);
                console.log('Backdrop:', backdrop);
                console.log('Classes:', sidebar ? sidebar.className : 'NOT FOUND');
                console.log('Transform:', sidebar ? sidebar.style.transform : 'NOT FOUND');
                console.log('=====================');
            }

            function testSidebar() {
                console.log('🧪 Testing sidebar...');
                if (!sidebar || !toggleBtn) {
                    console.error('❌ Elements not found!');
                    return false;
                }
                console.log('✅ Elements found');
                toggleBtn.click();
                setTimeout(() => {
                    const isVisible = sidebar.classList.contains('show');
                    console.log(isVisible ? '✅ Opened!' : '❌ Failed');
                }, 500);
                return true;
            }

            function testMobileSidebar() {
                console.log('🧪 Testing mobile sidebar...');
                if (!sidebar || !mobileToggleBtn) {
                    console.error('❌ Mobile elements not found!');
                    return false;
                }
                console.log('✅ Mobile elements found');
                mobileToggleBtn.click();
                setTimeout(() => {
                    const isVisible = sidebar.classList.contains('show');
                    console.log(isVisible ? '✅ Mobile sidebar opened!' : '❌ Mobile sidebar failed');
                    
                    // Test close button if sidebar opened
                    if (isVisible) {
                        const closeBtn = document.getElementById('sidebarCloseMobile');
                        if (closeBtn) {
                            console.log('🧪 Testing mobile close button...');
                            closeBtn.click();
                            setTimeout(() => {
                                const isHidden = sidebar.classList.contains('hidden');
                                console.log(isHidden ? '✅ Mobile sidebar closed!' : '❌ Mobile close failed');
                            }, 500);
                        }
                    }
                }, 500);
                return true;
            }
        }

        // Zone update function
        window.updateZone = function(zoneId) {
            if (!zoneId) return;

            console.log('Updating zone to:', zoneId);
            
            fetch('{{ route("quotations.set_selected_zone") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ zone_id: zoneId })
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    return response.json();
                } else {
                    // If not JSON, read as text to see what we got
                    return response.text().then(text => {
                        console.log('Non-JSON response:', text);
                        throw new Error('Server returned non-JSON response');
                    });
                }
            })
            .then(data => {
                console.log('Zone update response:', data);
                if (data && data.success) {
                    showToast('Zone updated successfully!', 'success');
                    // Enable navigation after successful zone selection
                    enableNavigation();
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast('Zone updated (no confirmation)', 'success');
                    // Enable navigation after zone selection
                    enableNavigation();
                    setTimeout(() => window.location.reload(), 1000);
                }
            })
            .catch(error => {
                console.error('Error updating zone:', error);
                // Even if there's an error, try to update the UI and enable navigation
                const zoneName = getZoneNameById(zoneId);
                showToast('Zone selected: ' + zoneName, 'success');
                enableNavigation();
                setTimeout(() => window.location.reload(), 1000);
            });
        };

        // Wishlist functionality
        function initializeWishlist() {
            const wishlistBtn = document.getElementById('wishlistBtn');
            const wishlistCount = document.getElementById('wishlist-count');
            const wishlistMenuItem = document.getElementById('wishlist-menu-item');
            
            // Load wishlist from localStorage
            let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
            updateWishlistDisplay();
            
            // Wishlist button click handler
            if (wishlistBtn) {
                wishlistBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    showWishlistModal();
                });
            }
            
            // Wishlist menu item click handler
            if (wishlistMenuItem) {
                wishlistMenuItem.addEventListener('click', function(e) {
                    e.preventDefault();
                    showWishlistModal();
                });
            }
            
            function updateWishlistDisplay() {
                if (wishlistCount) {
                    const count = wishlist.length;
                    if (count > 0) {
                        wishlistCount.textContent = count;
                        wishlistCount.style.display = 'flex';
                    } else {
                        wishlistCount.style.display = 'none';
                    }
                }
            }
            
            function showWishlistModal() {
                // Create wishlist modal
                const modal = document.createElement('div');
                modal.className = 'modal fade';
                modal.id = 'wishlistModal';
                modal.innerHTML = `
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-heart me-2 text-danger"></i>My Wishlist
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div id="wishlist-items">
                                    ${wishlist.length === 0 ? 
                                        '<div class="text-center py-5"><i class="fas fa-heart fa-3x text-muted mb-3"></i><p class="text-muted">Your wishlist is empty</p></div>' : 
                                        wishlist.map(item => `
                                            <div class="wishlist-item d-flex align-items-center p-3 border-bottom">
                                                <img src="${item.image || '/img/placeholder.jpg'}" alt="${item.name}" class="wishlist-image me-3" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1">${item.name}</h6>
                                                    <p class="text-muted mb-1">${item.category || 'Product'}</p>
                                                    <span class="text-primary fw-bold">Rs. ${item.price || '0.00'}</span>
                                                </div>
                                                <div class="wishlist-actions">
                                                    <button class="btn btn-sm btn-outline-primary me-2" onclick="addToCartFromWishlist(${item.id})">
                                                        <i class="fas fa-shopping-cart"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromWishlist(${item.id})">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        `).join('')
                                    }
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary" onclick="clearWishlist()">Clear All</button>
                            </div>
                        </div>
                    </div>
                `;
                
                document.body.appendChild(modal);
                const bsModal = new bootstrap.Modal(modal);
                bsModal.show();
                
                // Remove modal when hidden
                modal.addEventListener('hidden.bs.modal', function() {
                    modal.remove();
                });
            }
            
            // Global functions for wishlist
            window.addToWishlist = function(productId, productName, productPrice, productImage, productCategory) {
                const item = {
                    id: productId,
                    name: productName,
                    price: productPrice,
                    image: productImage,
                    category: productCategory,
                    addedAt: new Date().toISOString()
                };
                
                // Check if already in wishlist
                if (!wishlist.find(item => item.id === productId)) {
                    wishlist.push(item);
                    localStorage.setItem('wishlist', JSON.stringify(wishlist));
                    updateWishlistDisplay();
                    showToast('Added to wishlist!', 'success');
                } else {
                    showToast('Already in wishlist!', 'info');
                }
            };
            
            window.removeFromWishlist = function(productId) {
                wishlist = wishlist.filter(item => item.id !== productId);
                localStorage.setItem('wishlist', JSON.stringify(wishlist));
                updateWishlistDisplay();
                showToast('Removed from wishlist!', 'success');
                
                // Refresh wishlist modal if open
                const modal = document.getElementById('wishlistModal');
                if (modal) {
                    modal.querySelector('#wishlist-items').innerHTML = wishlist.length === 0 ? 
                        '<div class="text-center py-5"><i class="fas fa-heart fa-3x text-muted mb-3"></i><p class="text-muted">Your wishlist is empty</p></div>' : 
                        wishlist.map(item => `
                            <div class="wishlist-item d-flex align-items-center p-3 border-bottom">
                                <img src="${item.image || '/img/placeholder.jpg'}" alt="${item.name}" class="wishlist-image me-3" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">${item.name}</h6>
                                    <p class="text-muted mb-1">${item.category || 'Product'}</p>
                                    <span class="text-primary fw-bold">Rs. ${item.price || '0.00'}</span>
                                </div>
                                <div class="wishlist-actions">
                                    <button class="btn btn-sm btn-outline-primary me-2" onclick="addToCartFromWishlist(${item.id})">
                                        <i class="fas fa-shopping-cart"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromWishlist(${item.id})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        `).join('');
                }
            };
            
            window.clearWishlist = function() {
                if (confirm('Are you sure you want to clear your wishlist?')) {
                    wishlist = [];
                    localStorage.setItem('wishlist', JSON.stringify(wishlist));
                    updateWishlistDisplay();
                    showToast('Wishlist cleared!', 'success');
                    
                    // Refresh wishlist modal if open
                    const modal = document.getElementById('wishlistModal');
                    if (modal) {
                        modal.querySelector('#wishlist-items').innerHTML = '<div class="text-center py-5"><i class="fas fa-heart fa-3x text-muted mb-3"></i><p class="text-muted">Your wishlist is empty</p></div>';
                    }
                }
            };
            
            window.addToCartFromWishlist = function(productId) {
                // This would integrate with your existing addToCart function
                showToast('Product added to cart!', 'success');
                removeFromWishlist(productId);
            };
        }
        
        // Add test function to global scope for debugging
        window.testGeolocation = function() {
            console.log('Testing geolocation...');
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        console.log('Test successful:', position.coords.latitude, position.coords.longitude);
                        alert(`Location: ${position.coords.latitude}, ${position.coords.longitude}`);
                    },
                    function(error) {
                        console.log('Test failed:', error);
                        alert('Geolocation test failed: ' + error.message);
                    }
                );
            } else {
                alert('Geolocation not supported');
            }
        };

        // Geolocation functionality
        function initializeGeolocation() {
            // Check if geolocation is supported
            if (!navigator.geolocation) {
                console.log('Geolocation is not supported by this browser.');
                return;
            }

            // Check if user has already selected a zone
            const selectedZoneId = '{{ session("selected_zone_id") }}';
            if (selectedZoneId && selectedZoneId !== '') {
                console.log('Zone already selected:', selectedZoneId);
                return;
            }

            // Get current position
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    console.log('Location detected:', position.coords.latitude, position.coords.longitude);
                    findNearestZone(position.coords.latitude, position.coords.longitude);
                },
                function(error) {
                    console.log('Geolocation error:', error.message);
                    showToast('Unable to detect location. Please select manually.', 'info');
                    showMandatoryZoneSelectionModal();
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 300000 // 5 minutes
                }
            );
        }

        function findNearestZone(latitude, longitude) {
            console.log('Finding nearest zone for coordinates:', latitude, longitude);
            
            // Get zones data from PHP
            const zones = @json(isset($zones) ? $zones : []);
            console.log('Found', zones.length, 'zones');
            
            // Filter zones that have coordinates
            const zonesWithCoords = zones.filter(zone => zone.latitude && zone.longitude);
            console.log('Zones with coordinates found:', zonesWithCoords.length);

            if (zonesWithCoords.length === 0) {
                console.log('No zones with coordinates found - showing mandatory zone selection');
                showToast('Location detected! Please select your zone from the list.', 'info');
                showMandatoryZoneSelectionModal();
                return;
            }

            // Find nearest zone
            let nearestZone = null;
            let minDistance = Infinity;

            zonesWithCoords.forEach(zone => {
                const distance = calculateDistance(latitude, longitude, zone.latitude, zone.longitude);
                console.log(`Distance to ${zone.zones}: ${distance.toFixed(2)} km`);
                if (distance < minDistance) {
                    minDistance = distance;
                    nearestZone = zone;
                }
            });

            if (nearestZone) {
                console.log('Nearest zone found:', nearestZone.zones, 'Distance:', minDistance.toFixed(2), 'km');
                
                // Show nearest zone suggestion but don't auto-select
                showToast(`Location detected! Nearest zone: ${nearestZone.zones} (${minDistance.toFixed(1)}km away). Please select your preferred zone.`, 'info');
                showMandatoryZoneSelectionModal();
            } else {
                showToast('No nearby zones found. Please select manually.', 'info');
                showMandatoryZoneSelectionModal();
            }
        }

        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; // Radius of the Earth in kilometers
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = 
                Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
                Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            const distance = R * c;
            return distance;
        }


        // Show zone selection modal
        function showZoneSelectionModal() {
            // Get zones data from PHP
            const zones = @json(isset($zones) ? $zones : []);
            
            if (!zones || zones.length === 0) {
                showToast('No zones available', 'error');
                return;
            }

            let zonesHtml = '<div class="row">';
            
            zones.forEach((zone, index) => {
                const zoneName = zone.zones || 'Zone ' + zone.id;
                zonesHtml += `
                    <div class="col-md-6 mb-2">
                        <button class="btn btn-outline-primary w-100 zone-selection-btn" 
                                data-zone-id="${zone.id}" 
                                data-zone-name="${zoneName}">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            ${zoneName}
                        </button>
                    </div>
                `;
            });
            
            zonesHtml += '</div>';

            const modalHtml = `
                <div class="modal fade" id="zoneSelectionModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    Select Your Location
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-muted mb-3">Choose your preferred location to see relevant products and pricing:</p>
                                ${zonesHtml}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" onclick="detectLocation()">
                                    <i class="fas fa-crosshairs me-2"></i>
                                    Detect My Location
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Remove existing modal if any
            const existingModal = document.getElementById('zoneSelectionModal');
            if (existingModal) {
                existingModal.remove();
            }

            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('zoneSelectionModal'));
            modal.show();

            // Add click handlers for zone buttons
            document.querySelectorAll('.zone-selection-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const zoneId = this.dataset.zoneId;
                    const zoneName = this.dataset.zoneName;
                    
                    // Update zone
                    updateZone(zoneId);
                    
                    // Close modal
                    modal.hide();
                    
                    // Show success message
                    showToast(`Location selected: ${zoneName}`, 'success');
                });
            });
        }

        // Manual location detection function
        function detectLocation() {
            // Check if zones are available
            const zones = @json(isset($zones) ? $zones : []);
            if (!zones || zones.length === 0) {
                console.error('No zones available');
                showToast('No zones available', 'error');
                return;
            }

            // Check if geolocation is supported
            if (!navigator.geolocation) {
                showToast('Geolocation is not supported by this browser.', 'error');
                return;
            }

            // Show loading state
            const detectBtn = event.target;
            const originalContent = detectBtn.innerHTML;
            detectBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            detectBtn.disabled = true;

            console.log('Starting geolocation detection...');

            // Get current position
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    console.log('Location detected successfully:', position.coords.latitude, position.coords.longitude);
                    findNearestZone(position.coords.latitude, position.coords.longitude);
                    detectBtn.innerHTML = originalContent;
                    detectBtn.disabled = false;
                },
                function(error) {
                    console.error('Geolocation error:', error);
                    let errorMessage = 'Unable to detect location. ';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage += 'Please allow location access in your browser settings.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage += 'Location information is unavailable. Please check your GPS/network.';
                            break;
                        case error.TIMEOUT:
                            errorMessage += 'Location request timed out. Please try again.';
                            break;
                        default:
                            errorMessage += 'Please try again or select location manually.';
                            break;
                    }
                    showToast(errorMessage, 'error');
                    detectBtn.innerHTML = originalContent;
                    detectBtn.disabled = false;
                },
                {
                    enableHighAccuracy: true,
                    timeout: 20000,
                    maximumAge: 0 // Force fresh location
                }
            );
        }

        // Zone Selection Management
        function checkZoneSelection() {
            const selectedZoneId = '{{ session("selected_zone_id") }}';
            
            if (!selectedZoneId || selectedZoneId === '') {
                console.log('No zone selected - modal will only show when manually triggered');
                // Don't automatically show modal or disable navigation
                // User can manually select zone using the location button
            } else {
                console.log('Zone already selected:', selectedZoneId);
                enableNavigation();
            }
        }

        // Helper function to get zone name by ID
        function getZoneNameById(zoneId) {
            const zones = @json(isset($zones) ? $zones : []);
            const zone = zones.find(z => z.id == zoneId);
            return zone ? (zone.zones || 'Zone ' + zoneId) : 'Zone ' + zoneId;
        }

        function showMandatoryZoneSelectionModal() {
            // Get zones data from PHP
            const zones = @json(isset($zones) ? $zones : []);
            
            if (!zones || zones.length === 0) {
                showToast('No zones available', 'error');
                return;
            }

            let zonesHtml = '<div class="row">';
            
            zones.forEach((zone, index) => {
                const zoneName = zone.zones || 'Zone ' + zone.id;
                zonesHtml += `
                    <div class="col-md-6 mb-3">
                        <button class="btn btn-outline-primary w-100 zone-selection-btn" 
                                data-zone-id="${zone.id}" 
                                data-zone-name="${zoneName}"
                                style="padding: 1rem; border-radius: 10px; transition: all 0.3s ease;">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            ${zoneName}
                        </button>
                    </div>
                `;
            });
            
            zonesHtml += '</div>';

            const modalHtml = `
                <div class="modal fade" id="mandatoryZoneModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title">
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    Select Your Location First
                                </h5>
                            </div>
                            <div class="modal-body text-center">
                                <div class="mb-4">
                                    <i class="fas fa-info-circle fa-3x text-primary mb-3"></i>
                                    <h4>Location Required</h4>
                                    <p class="text-muted">Please select your location to access products and pricing information.</p>
                                </div>
                                <div class="mb-4">
                                    <h6 class="text-start mb-3">Choose your preferred location:</h6>
                                    ${zonesHtml}
                                </div>
                                <div class="alert alert-info">
                                    <i class="fas fa-lightbulb me-2"></i>
                                    <strong>Tip:</strong> You can also use the location detection feature to automatically find your nearest zone.
                                </div>
                            </div>
                            <div class="modal-footer justify-content-center">
                                <button type="button" class="btn btn-primary" onclick="detectLocation()">
                                    <i class="fas fa-crosshairs me-2"></i>
                                    Detect My Location
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Remove existing modal if any
            const existingModal = document.getElementById('mandatoryZoneModal');
            if (existingModal) {
                existingModal.remove();
            }

            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('mandatoryZoneModal'));
            modal.show();

            // Add click handlers for zone buttons
            document.querySelectorAll('.zone-selection-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const zoneId = this.dataset.zoneId;
                    const zoneName = this.dataset.zoneName;
                    
                    // Update zone
                    updateZone(zoneId);
                    
                    // Close modal
                    modal.hide();
                    
                    // Enable navigation
                    enableNavigation();
                    
                    // Show success message
                    showToast(`Location selected: ${zoneName}`, 'success');
                });
            });
        }

        function disableNavigation() {
            // Disable sidebar toggle
            const sidebarToggle = document.getElementById('sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.style.opacity = '0.5';
                sidebarToggle.style.pointerEvents = 'none';
            }

            // Disable navigation links
            const navLinks = document.querySelectorAll('.nav-item');
            navLinks.forEach(link => {
                if (!link.href.includes('dashboard')) {
                    link.style.opacity = '0.5';
                    link.style.pointerEvents = 'none';
                    link.style.cursor = 'not-allowed';
                }
            });

            // Disable top action buttons
            const topActions = document.querySelectorAll('.top-actions .btn');
            topActions.forEach(btn => {
                if (!btn.onclick || !btn.onclick.toString().includes('detectLocation')) {
                    btn.style.opacity = '0.5';
                    btn.style.pointerEvents = 'none';
                }
            });

            // Add overlay to main content
            const mainContent = document.getElementById('mainContent');
            if (mainContent) {
                const overlay = document.createElement('div');
                overlay.id = 'zone-selection-overlay';
                overlay.style.cssText = `
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(255, 255, 255, 0.8);
                    z-index: 1000;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    flex-direction: column;
                `;
                overlay.innerHTML = `
                    <div class="text-center">
                        <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Please select your location first</h4>
                        <p class="text-muted">Choose your location to access all features</p>
                        <button class="btn btn-primary" onclick="showMandatoryZoneSelectionModal()">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Select Location
                        </button>
                    </div>
                `;
                mainContent.style.position = 'relative';
                mainContent.appendChild(overlay);
            }
        }

        function enableNavigation() {
            // Enable sidebar toggle
            const sidebarToggle = document.getElementById('sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.style.opacity = '1';
                sidebarToggle.style.pointerEvents = 'auto';
            }

            // Enable navigation links
            const navLinks = document.querySelectorAll('.nav-item');
            navLinks.forEach(link => {
                link.style.opacity = '1';
                link.style.pointerEvents = 'auto';
                link.style.cursor = 'pointer';
            });

            // Enable top action buttons
            const topActions = document.querySelectorAll('.top-actions .btn');
            topActions.forEach(btn => {
                btn.style.opacity = '1';
                btn.style.pointerEvents = 'auto';
            });

            // Remove overlay
            const overlay = document.getElementById('zone-selection-overlay');
            if (overlay) {
                overlay.remove();
            }
        }

        // Toast notification function
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
            toast.style.cssText = 'top: 90px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                    ${message}
                </div>
            `;
            
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        // Client Phone Login Modal Functions
        function showClientLoginModal() {
            const modal = new bootstrap.Modal(document.getElementById('clientLoginModal'));
            modal.show();
        }

        // Update welcome message when name is entered
        function updateWelcomeMessage() {
            const nameInput = document.getElementById('clientName');
            const welcomeMessage = document.getElementById('welcomeMessage');
            const welcomeMessageMobile = document.getElementById('welcomeMessageMobile');
            
            if (nameInput && welcomeMessage && welcomeMessageMobile) {
                const name = nameInput.value.trim();
                
                if (name && name !== 'walkin') {
                    welcomeMessage.textContent = `Welcome, ${name}`;
                    welcomeMessage.style.display = 'inline';
                    welcomeMessageMobile.textContent = `Welcome, ${name}`;
                    welcomeMessageMobile.style.display = 'inline';
                } else {
                    welcomeMessage.style.display = 'none';
                    welcomeMessageMobile.style.display = 'none';
                }
            }
        }

        // Handle client phone login form submission
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listener to name input for welcome message
            const nameInput = document.getElementById('clientName');
            if (nameInput) {
                nameInput.addEventListener('input', updateWelcomeMessage);
            }

            const clientLoginForm = document.getElementById('clientPhoneLoginForm');
            if (clientLoginForm) {
                clientLoginForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const submitBtn = document.getElementById('submitClientLogin');
                    const originalBtnText = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
                    
                    const phone = document.getElementById('clientPhone').value.trim();
                    const name = document.getElementById('clientName').value.trim() || 'walkin';
                    
                    // Clear previous errors
                    document.getElementById('clientPhone').classList.remove('is-invalid');
                    document.getElementById('clientPhoneError').textContent = '';
                    
                    // Basic phone validation
                    if (!phone || phone.length < 10) {
                        document.getElementById('clientPhone').classList.add('is-invalid');
                        document.getElementById('clientPhoneError').textContent = 'Please enter a valid phone number';
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnText;
                        return;
                    }
                    
                    // Send AJAX request
                    fetch('{{ route("client.phone-login") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            phone: phone,
                            name: name,
                            redirect_to: 'dashboard' // Default redirect to dashboard for general navigation login
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message, 'success');
                            
                            // Reset button state before any action
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnText;
                            
                            // Hide the modal
                            const modalInstance = bootstrap.Modal.getInstance(document.getElementById('clientLoginModal'));
                            if (modalInstance) {
                                modalInstance.hide();
                            }
                            
                            // Update login state globally
                            console.log('Attempting to update login state...');
                            if (typeof window.updateLoginState === 'function') {
                                console.log('updateLoginState function found, calling it...');
                                window.updateLoginState(true);
                            } else {
                                console.log('updateLoginState function not found!');
                            }
                            
                            // Double-check authentication status
                            if (typeof window.checkAuthStatus === 'function') {
                                console.log('Double-checking authentication status...');
                                setTimeout(() => {
                                    window.checkAuthStatus();
                                }, 200);
                            }
                            
                            // Check if there's a pending cart item to add
                            console.log('Login successful, checking for pending cart item:', window.pendingCartItem);
                            if (typeof window.addPendingCartItem === 'function' && window.pendingCartItem) {
                                console.log('Found pending cart item, adding to quotation cart');
                                // Add pending cart item to quotation cart
                                setTimeout(() => {
                                    window.addPendingCartItem();
                                }, 500);
                            } else {
                                console.log('No pending cart item, proceeding with redirect/reload');
                                // Check if redirect should be prevented (e.g., after cart addition)
                                if (window.preventRedirectAfterLogin) {
                                    console.log('Redirect prevented due to preventRedirectAfterLogin flag');
                                    return;
                                }
                                
                                // Always reload or redirect to ensure the Blade template re-renders with authenticated state
                                const currentPath = window.location.pathname;
                                const dashboardPath = '{{ route("customer.dashboard") }}';
                                
                                setTimeout(() => {
                                    if (currentPath === dashboardPath || currentPath.includes('/customer/dashboard')) {
                                        // If already on dashboard, reload the page to show authenticated UI
                                        console.log('Reloading dashboard to show authenticated state...');
                                        window.location.reload();
                                    } else {
                                        // Redirect to dashboard or specified page
                                        window.location.href = data.redirect || dashboardPath;
                                    }
                                }, 1000);
                            }
                        } else {
                            showToast(data.message || 'Authentication failed', 'error');
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnText;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('An error occurred. Please try again.', 'error');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnText;
                    });
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
