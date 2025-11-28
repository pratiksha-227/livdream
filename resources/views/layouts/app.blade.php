<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lived dream')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=menu" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/regular.min.css">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Include Select2 CSS -->
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>




    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Poppins", sans-serif;
            font-weight: 100;
            font-style: normal;
            width: 100%;
            transition: margin-left 0.3s ease-in-out;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            z-index: 1300;
            background-color: #ffffff;
            padding: 0.5rem 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            color: black;
            text-decoration: none;
            gap: 5%;
            display: flex;
            align-items: center;
        }

        .sidebar {
            width: 250px;
            background: #f8f9fa;
            color: #8E8E93;
            height: 100vh;
            position: fixed;
            top: 60px; /* Below navbar */
            left: 0;
            z-index: 1200;
            transform: translateX(0);
            transition: transform 0.3s ease-in-out;
            padding: 10px 0;
            overflow-y: auto; /* <-- add this */
            max-height: calc(100vh - 60px); /* <-- add this */
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none; 
            border-right: 1px solid #8E8E93;
            
            
        }
        .sidebar .nav-text {
            color: #8E8E93 !important;
        }

        .sidebar .nav-item {
            display: flex;
          
            gap: 10px;
            padding: 8px 7px;
            /* margin-bottom: 5px; */
            text-decoration: none;
            color: #8E8E93;
            font-weight: 600;
            border-radius: 5px;
            transition: all 0.3s ease-in-out;
        }

        /* .sidebar a:hover {
            background: #495057;
        } */

        #sidebar.collapsed {
            width: 80px;
        }

        #sidebar.collapsed .nav-text,
        #sidebar.collapsed .sidebar-title {
            display: none;

        }

        .main-content {
            margin-left: 250px;
            padding: 10px;
            width: calc(100% - 250px);
            transition: all 0.3s ease-in-out;
        }

        #sidebar.collapsed ~ .main-content {
            margin-left: 80px;
            width: calc(100% - 80px);
        }

        #sidebartoggle {
            font-size: 24px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            /* transition: left 0.3s ease-in-out, width 0.3s, height 0.3s; */
            position: fixed;
            left: 270px;
            transition: all 0.3s ease-in-out;
            cursor: pointer;
            z-index: 1100;
            background-color: white;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        #sidebar.collapsed ~ #sidebartoggle {
            left: 90px;
            width: 30px;
            height: 30px;
            font-size: 18px;
        }
        body.sidebar-collapsed .sidebar {
            transform: translateX(-100%);
        }
        .main-content {
           
            position: absolute;
            top: 60px; /* height of the navbar */
        
            right: 0;
            bottom: 0;
            overflow-y: auto;
            padding: 20px;
            transition: all 0.3s ease-in-out;
        }
        .dropdown {
            display: flex;
            flex-direction: column;
           
        }

        .dropdown-menu {
            display: none;
            flex-direction: column;
            list-style: none;
            padding-left: 30px;
            margin-top: 1px; 
            background-color:unset;
            position: relative;
        }

        .dropdown.open .dropdown-menu {
            display: flex;
        } 

         .dropdown-menu li {
            margin-left: auto;
            margin: 2px 0;
        } 

         .dropdown-icon {
            transition: transform 0.1s ease;
        } 

         .dropdown.open .dropdown-icon {
            transform: rotate(180deg);
        }
            #sidebar.collapsed .dropdown-icon {
            display: none;
        }
        .sidebar .nav-item:last-child {
            margin-bottom: 0; /* remove last item's extra space */
        }

        body.sidebar-collapsed .main-content {
            pointer-events: none;
            opacity: 0.5;
        }

      
        .sidebar .nav-item.active .nav-text {
            color: #007bff !important; /* Blue for active child only */
        }
        .sidebar .dropdown.active > .nav-item .nav-text,
        .sidebar .dropdown .nav-item.active .nav-text {
            color: #007bff !important; /* Blue for parent label and active child */
        }
        .sidebar .nav-text.active {
            color: #007bff !important;
        }




        

        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                width: 250px;
              
                top: 50px; /* remove extra gap */
                height: 100vh;
                

            }

            .main-content {
              
                top: 60px;
                width: 100% !important;
                height: calc(100% - 60px);
                    
          
            }
                  

            body.sidebar-collapsed .main-content {
                margin-left: 0 !important;
                width: 100% !important;
            }
            #sidebar.collapsed ~ .main-content {
                left: 0 !important;
            }

            #sidebartoggle {
                
                left: 10px;
               
            }

            .navbar-brand {
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
            }

            .sidebar {
                top: 60px;
                width: 250px;
                height: calc(100vh - 60px);
                transform: translateX(-100%);
            }

            body.sidebar-collapsed .sidebar {
                transform: translateX(0);
            }

            #sidebar.collapsed .nav-text,
            #sidebar.collapsed .sidebar-title {
                display: inline;
            }

            .navbar {
                z-index: 1080;
            }
        }

        /* Hide scrollbar for Chrome, Safari and Opera */
        .sidebar::-webkit-scrollbar {
            display: none;
        }

        
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-0 static-top shadow position-relative">
    <button id="sidebartoggle" class="btn">
        <span class="material-symbols-outlined">menu</span>
    </button>

    <a class="navbar-brand d-flex ms-2">
        <div class="brand">
            <img src="img/WhatsApp Image 2025-02-21 at 12.10.11 1.png" alt="" class="logo" style="height: 2rem;">
        </div>
        <h4 class="ms-2 mb-0">Lived Dream</h4>
    </a>

    @auth
        @if((int) (auth()->user()->usertype ?? 0) === 1)
            @php
                $u = auth()->user();
                $displayName = $u->username ?? null;
                if (!$displayName && method_exists($u, 'admin') && $u->admin) {
                    $displayName = $u->admin->username ?? $u->admin->email ?? 'Admin';
                }
                if (!$displayName) { $displayName = 'Admin'; }
            @endphp
            <div class="ms-auto me-3">
                <span class="text-dark small">Hello, {{ $displayName }}</span>
            </div>
        @endif
    @endauth

    <!-- <ul class="navbar-nav ms-auto">
        <div class="topbar-divider d-none d-sm-block"></div>
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Douglas McGee</span>
                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="userDropdown">
                <li><a class="dropdown-item" href="#"><i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i> Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="fas fa-cogs fa-sm fa-fw me-2 text-gray-400"></i> Settings</a></li>
                <li><a class="dropdown-item" href="#"><i class="fas fa-list fa-sm fa-fw me-2 text-gray-400"></i> Activity Log</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i> Logout
                </a></li>
            </ul>
        </li>
    </ul> -->
</nav>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

    <!-- Dashboard -->
    <a href="{{ route('dashboard') }}" class="nav-item{{ request()->routeIs('dashboard') ? ' active' : '' }}" style="margin-left:8px;margin-bottom:10px">
        <img src="{{ asset('img/hugeicons_menu-square.png') }}" alt="" style="width: 20px; height: 20px;">
        <span class="nav-text">Dashboard</span>
    </a>

    <!-- Quotations Dropdown -->
   <div class="nav-item dropdown">
    <a href="#" class="nav-item{{ request()->routeIs('quotations.*') ? ' active' : '' }}" onclick="toggleDropdown(this)">
        <span>
            <img src="{{ asset('img/vector.png') }}" style="width: 20px; height: 20px; margin-right: 8px;">
            <span class="nav-text">Quotations</span>
        </span>
        <i class="fas fa-angle-down dropdown-icon" style="color: #8E8E93;"></i>
    </a>
    <ul class="dropdown-menu">
        <li><a href="{{ route('quotations.create_quotation') }}" class="nav-item{{ request()->routeIs('quotations.create_quotation') ? ' active' : '' }}">Start New Quotation</a></li>
        <li><a href="{{ route('quotations.index') }}" class="nav-item{{ request()->routeIs('quotations.index') ? ' active' : '' }}">Quotation List</a></li>
    </ul>
</div>
    <!-- Products Dropdown -->
    <div class="nav-item dropdown">
        <a href="#" class="nav-item" onclick="toggleDropdown(this)">
            <span>
                <img src="{{ asset('img/Vector (1).png') }}" style="width: 20px; height: 20px; margin-right: 8px;">
                <span class="nav-text{{ request()->routeIs('products.*', 'product.create') ? ' active' : '' }}">Products</span>
            </span>
            <i class="fas fa-angle-down dropdown-icon"  style="color: #8E8E93;;"></i>
        </a>
        <ul class="dropdown-menu">
            <li>
                <a href="{{ route('product.create') }}" class="nav-item{{ request()->routeIs('product.create') ? ' active' : '' }}">
                    <span class="nav-text">Add New Product</span>
                </a>
            </li>
            <li>
                <a href="{{ route('products.show') }}" class="nav-item{{ request()->routeIs('products.show') ? ' active' : '' }}">
                    <span class="nav-text">Product List</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Companies Dropdown -->
    <div class="nav-item dropdown">
        <a href="#" class="nav-item" onclick="toggleDropdown(this)">
            <span>
                <img src="{{ asset('img/Vector (2).png') }}" style="width: 20px; height: 20px; margin-right: 8px;">
                <span class="nav-text{{ request()->routeIs('companies.*') ? ' active' : '' }}">Companies</span>
            </span>
            <i class="fas fa-angle-down dropdown-icon"  style="color: #8E8E93;;"></i>
        </a>
        <ul class="dropdown-menu">
            <li>
                <a href="{{ route('companies.create') }}" class="nav-item{{ request()->routeIs('companies.create') ? ' active' : '' }}">
                    <span class="nav-text">Add New Company</span>
                </a>
            </li>
            <li>
                <a href="{{ route('companies.index') }}" class="nav-item{{ request()->routeIs('companies.index') ? ' active' : '' }}">
                    <span class="nav-text">Company List</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Categories Dropdown -->
    <!-- Categories Dropdown -->
<div class="nav-item dropdown">
    <a href="#" class="nav-item" onclick="toggleDropdown(this)">
        <span>
            <img src="{{ asset('img/Vector (3).png') }}" style="width: 20px; height: 20px; margin-right: 8px;">
            <span class="nav-text{{ request()->routeIs('categories.*', 'category.create') ? ' active' : '' }}">Categories</span>
        </span>
        <i class="fas fa-angle-down dropdown-icon"  style="color: #8E8E93;"></i>
    </a>
    <ul class="dropdown-menu">
        <li>
            <a href="{{ route('category.create') }}" class="nav-item{{ request()->routeIs('category.create') ? ' active' : '' }}">
                <span class="nav-text">Add Category</span>
            </a>
        </li>
        <li>
            <a href="{{ route('categories.index') }}" class="nav-item{{ request()->routeIs('categories.index') ? ' active' : '' }}">
                <span class="nav-text">Category List</span>
            </a>
        </li>
    </ul>
</div>

<!-- Product Categories Dropdown -->
<div class="nav-item dropdown">
    <a href="#" class="nav-item" onclick="toggleDropdown(this)">
        <span>
            <img src="{{ asset('img/icons8-product-24 (2).png') }}" style="width: 20px; height: 20px; margin-right: 8px;">
            <span class="nav-text{{ request()->routeIs('productcategories.*', 'productcategories.create') ? ' active' : '' }}">Product Categories</span>
        </span>
        <i class="fas fa-angle-down dropdown-icon"  style="color: #8E8E93;"></i>
    </a>
    <ul class="dropdown-menu">
        <li>
            <a href="{{ route('productcategories.create') }}" class="nav-item{{ request()->routeIs('productcategories.create') ? ' active' : '' }}">
                <span class="nav-text">Add Product Category</span>
            </a>
        </li>
        <li>
            <a href="{{ route('productcategories.index') }}" class="nav-item{{ request()->routeIs('productcategories.index') ? ' active' : '' }}">
                <span class="nav-text">Product Category List</span>
            </a>
        </li>
    </ul>
</div>


 

<!-- Zones Dropdown -->
<div class="nav-item dropdown">
    <a href="#" class="nav-item" onclick="toggleDropdown(this)">
        <span>
            <img src="{{ asset('img/Vector (4).png') }}" style="width: 20px; height: 20px; margin-right: 8px;">
            <span class="nav-text{{ request()->routeIs('zones.*') ? ' active' : '' }}">Zones</span>
        </span>
        <i class="fas fa-angle-down dropdown-icon" style="color: #8E8E93;"></i>
    </a>
    <ul class="dropdown-menu">
        <li>
            <a href="{{ route('zones.create') }}" class="nav-item{{ request()->routeIs('zones.create') ? ' active' : '' }}">
                <span class="nav-text">Add Zone</span>
            </a>
        </li>
        <li>
            <a href="{{ route('zones.index') }}" class="nav-item{{ request()->routeIs('zones.index') ? ' active' : '' }}">
                <span class="nav-text">Zone List</span>
            </a>
        </li>
    </ul>
</div>

<!-- Adhesive Dropdown -->
<div class="nav-item dropdown">
    <a href="#" class="nav-item" onclick="toggleDropdown(this)">
        <span>
            <img src="{{ asset('img/Vector (5).png') }}" style="width: 20px; height: 20px; margin-right: 8px;">
            <span class="nav-text{{ request()->routeIs('adhesive.*') ? ' active' : '' }}">Adhesive</span>
        </span>
        <i class="fas fa-angle-down dropdown-icon" style="color: #8E8E93;"></i>
    </a>
    <ul class="dropdown-menu">
        <li>
            <a href="{{ route('adhesive.create') }}" class="nav-item{{ request()->routeIs('adhesive.create') ? ' active' : '' }}">
                <span class="nav-text">Add Adhesive</span>
            </a>
        </li>
        <li>
            <a href="{{ route('adhesive.index') }}" class="nav-item{{ request()->routeIs('adhesive.index') ? ' active' : '' }}">
                <span class="nav-text">Adhesive List</span>
            </a>
        </li>
    </ul>
</div>

<!-- Samples Dropdown -->
<div class="nav-item dropdown">
    <a href="#" class="nav-item" onclick="toggleDropdown(this)">
        <span style="display: flex; align-items: center;">
            <img src="{{ asset('img/Vector (6).png') }}" style="width: 20px; height: 20px; margin-right: 8px;">
            <span class="nav-text{{ request()->routeIs('sample.*') ? ' active' : '' }}">Samples</span>
        </span>
        <i class="fas fa-angle-down dropdown-icon" style="color: #8E8E93;"></i>
    </a>
    <ul class="dropdown-menu">
        <li>
            <a href="{{ route('sample.create') }}" class="nav-item{{ request()->routeIs('sample.create') ? ' active' : '' }}">
                <span class="nav-text">Add Sample</span>
            </a>
        </li>
        <li>
            <a href="{{ route('sample.index') }}" class="nav-item{{ request()->routeIs('sample.index') ? ' active' : '' }}">
                <span class="nav-text">Sample List</span>
            </a>
        </li>
    </ul>
</div>

<!-- Relation Dropdown -->
<div class="nav-item dropdown">
    <a href="#" class="nav-item" onclick="toggleDropdown(this)">
        <span style="display: flex; align-items: center;">
            <img src="{{ asset('img/hands icon.svg') }}" style="width: 20px; height: 20px; margin-right: 8px;">
            <span class="nav-text{{ request()->routeIs('relations.*') ? ' active' : '' }}">Relation</span>
        </span>
        <i class="fas fa-angle-down dropdown-icon" style="color: #8E8E93;"></i>
    </a>
    <ul class="dropdown-menu">
        <li>
            <a href="{{ route('relations.create') }}" class="nav-item{{ request()->routeIs('relations.create') ? ' active' : '' }}">
                <span class="nav-text">Add Relation</span>
            </a>
        </li>
        <li>
            <a href="{{ route('relations.index') }}" class="nav-item{{ request()->routeIs('relations.index') ? ' active' : '' }}">
                <span class="nav-text">Relation List</span>
            </a>
        </li>
    </ul>
</div>

<!-- Application Area Dropdown -->
<div class="nav-item dropdown">
    <a href="#" class="nav-item" onclick="toggleDropdown(this)">
        <span style="display: flex; align-items: center;">
            <img src="{{ asset('img/bx_area.png') }}" style="width: 20px; height: 20px; margin-right: 8px;">
            <span class="nav-text{{ request()->routeIs('application_areas.*') ? ' active' : '' }}">Application Area</span>
        </span>
        <i class="fas fa-angle-down dropdown-icon" style="color: #8E8E93;"></i>
    </a>
    <ul class="dropdown-menu">
        <li>
            <a href="{{ route('application_areas.create') }}" class="nav-item{{ request()->routeIs('application_areas.create') ? ' active' : '' }}">
                <span class="nav-text">Add Application Area</span>
            </a>
        </li>
        <li>
            <a href="{{ route('application_areas.index') }}" class="nav-item{{ request()->routeIs('application_areas.index') ? ' active' : '' }}">
                <span class="nav-text">Application Area List</span>
            </a>
        </li>
    </ul>
</div>

    


    <!-- Users -->
    @if(auth()->check() && auth()->user()->usertype == 1)
    <a href="{{ route('user.create') }}" class="nav-item" style="margin-left:8px;margin-bottom:10px">
        <img src="{{ asset('img/solar_users-group-rounded-outline.png') }}" alt="" style="width: 20px; height: 20px;">
        <span class="nav-text">Users</span>
    </a>
    @endif


    <a href="{{ route('admin.homepage-settings.index') }}" class="nav-item" style="margin-left:8px;margin-bottom:10px">
        <img src="{{ asset('img/setting.png') }}" alt="" style="width: 20px; height: 20px;">
        <span class="nav-text">Settings</span>
    </a>

    <!-- Logout -->
    <a href="#" id="logout-link" class="nav-item" style="margin-left:8px;margin-bottom:10px">
        <img src="{{ asset('img/logout.png') }}" alt="Logout" style="width: 20px; height: 20px; filter: invert(54%) sepia(0%) saturate(0%) hue-rotate(202deg) brightness(92%) contrast(89%);">
        <span class="nav-text">Logout</span>
    </a>
    <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
        @csrf
    </form>

</div>



<!-- MAIN CONTENT -->
<div class="main-content" id="mainContent">
    <div class="container mt-4">
        @yield('content')
    </div>
</div>

<!-- Logout Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Ready to Leave?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-primary">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="custom-logout-popup" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.3); z-index:2000; align-items:center; justify-content:center;">
    <div style="background:#fff; padding:40px 32px; border-radius:14px; box-shadow:0 2px 24px rgba(0,0,0,0.18); min-width:380px; min-height:180px; text-align:center;">
        <div style="font-size:1.3rem; margin-bottom:32px;">Are you sure you want to logout?</div>
        <div style="display:flex; justify-content:center; gap:24px;">
            <button id="logout-yes" class="custom-logout-btn btn btn-primary" style="min-width:110px; min-height:48px; font-size:1.1rem;">Yes</button>
            <button id="logout-no" class="custom-logout-btn btn btn-secondary" style="min-width:110px; min-height:48px; font-size:1.1rem;">No</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const toggleButton = document.getElementById('sidebartoggle');
        const sidebar = document.getElementById('sidebar');
        const body = document.body;

        toggleButton.addEventListener('click', function () {
            if (window.innerWidth < 992) {
                body.classList.toggle('sidebar-collapsed');
            } else {
                sidebar.classList.toggle('collapsed');
            }
        });
    });

    
</script>
<script>
    function toggleDropdown(element) {
        const dropdown = element.closest('.dropdown');
        if (dropdown) {
            dropdown.classList.toggle('open');
        }
    }
</script>
<script>
    document.addEventListener('click', function (e) {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebartoggle');
    if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
        if (window.innerWidth < 992) {
            document.body.classList.remove('sidebar-collapsed');
        }
    }
});

</script>
<script>
document.getElementById('logout-link').addEventListener('click', function(event) {
    event.preventDefault();
    document.getElementById('custom-logout-popup').style.display = 'flex';
});

document.getElementById('logout-no').addEventListener('click', function() {
    document.getElementById('custom-logout-popup').style.display = 'none';
});

document.getElementById('logout-yes').addEventListener('click', function() {
    document.getElementById('logout-form').submit();
});
</script>

@stack('scripts')
</body>
</html>
