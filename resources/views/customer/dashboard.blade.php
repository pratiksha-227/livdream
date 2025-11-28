@extends('layouts.customer-nav')

@section('title', 'Lived Dream')

@section('content')
<!-- Payment Success Message -->
@if(request()->get('payment') === 'success')
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border: none; border-radius: 12px; margin-bottom: 1.5rem;">
        <i class="fas fa-check-circle me-2"></i>
        <strong>Payment Successful!</strong> Your payment has been processed successfully. Thank you for your business!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
    </div>
@endif

<style>
/* Import styles from new_quotation for consistency */
:root {
    --primary-color: #2c5530;
    --secondary-color: #ff6b35;
    --accent-blue: #007bff;
    --accent-pink: #ff6b9d;
    --light-gray: #f8f9fa;
    --dark-gray: #6c757d;
    --white: #ffffff;
    --shadow: 0 4px 15px rgba(0,0,0,0.08);
    --shadow-hover: 0 12px 30px rgba(0,0,0,0.15);
}

/* Category Cards */
.category-card {
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: var(--shadow);
    background: var(--white);
}

.category-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-hover);
}

.category-card .card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    width: 100%;
    height: 300px;
    position: relative;
    padding: 0;
    background: var(--white);
}

.category-thumb-wrapper {
    width: 100%;
    height: 100%;
    position: relative;
}

.category-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
}

.category-title {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    margin: 0;
    padding: 1.5rem 1rem;
    text-align: center;
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--white);
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
}

.category-card:hover .category-thumb {
    transform: scale(1.05);
}

.category-selector.selected {
    outline: 3px solid var(--accent-blue);
    outline-offset: 2px;
}

/* Product Cards */
.ecommerce-product-card {
    background: var(--white);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: all 0.3s ease;
    cursor: pointer;
    border: 1px solid #f0f0f0;
    margin-bottom: 2rem;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.ecommerce-product-card.compact {
    max-width: 320px;
    margin: 0 auto 2rem auto;
    min-height: 320px;
}

.ecommerce-product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    border-color: var(--primary-color);
}

.ecommerce-product-card:hover img {
    transform: scale(1.08);
}

.ecommerce-product-card:hover .add-to-cart-overlay {
    opacity: 1 !important;
}

.ecommerce-product-card:hover .add-to-cart-overlay button {
    transform: translateY(0) !important;
}

.product-image-container {
    height: 200px;
    overflow: hidden;
    position: relative;
    background: var(--light-gray);
    border-radius: 18px 18px 0 0;
}

.ecommerce-product-card.compact .product-image-container {
    height: 180px;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.add-to-cart-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(44, 85, 48, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s ease;
}

.add-to-cart-btn {
    background: var(--secondary-color);
    color: white;
    border: none;
    padding: 0.8rem 1.5rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s ease;
    transform: translateY(20px);
}

.ecommerce-product-card.compact .add-to-cart-btn {
    padding: 0.6rem 1.2rem;
    font-size: 0.85rem;
    border-radius: 18px;
}

.add-to-cart-btn:hover {
    background: #e55a2b;
    transform: translateY(0);
}

.product-info {
    padding: 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.ecommerce-product-card.compact .product-info {
    padding: 1rem;
}

.product-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--primary-color);
    margin-bottom: 0.75rem;
    line-height: 1.4;
    height: 2.8rem;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.ecommerce-product-card.compact .product-title {
    font-size: 0.95rem;
    height: 2.6rem;
    margin-bottom: 0.5rem;
}

.product-price {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.ecommerce-product-card.compact .product-price {
    font-size: 1.1rem;
}

.product-price .original-price {
    color: var(--dark-gray);
    text-decoration: line-through;
    font-size: 0.9rem;
    margin-left: 0.5rem;
}

.ecommerce-product-card.compact .product-price .original-price {
    font-size: 0.85rem;
}


.product-content {
    flex: 1;
}

.product-price-section {
    margin-top: auto;
    padding-top: 0.5rem;
}


.stock-badge {
    position: absolute;
    top: 0.8rem;
    right: 0.8rem;
    padding: 0.4rem 0.8rem;
    border-radius: 15px;
    font-size: 0.75rem;
    font-weight: 600;
    z-index: 2;
}

.ecommerce-product-card.compact .stock-badge {
    top: 0.6rem;
    right: 0.6rem;
    padding: 0.3rem 0.6rem;
    font-size: 0.7rem;
}

.stock-badge.in-stock {
    background: #28a745;
    color: white;
}

.stock-badge.out-of-stock {
    background: #dc3545;
    color: white;
}

/* Section Headers */
.section-header {
    text-align: center;
    margin: 4rem 0 3rem;
    width: 100%;
    padding: 0 2rem;
}

.section-subtitle {
    font-size: 1rem;
    color: var(--secondary-color);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.5rem;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.section-description {
    font-size: 1.1rem;
    color: var(--dark-gray);
    max-width: 600px;
    margin: 0 auto;
}

/* Category Grid Styles */
.category-card-wrapper {
    transition: all 0.3s ease;
}

.category-card-wrapper:hover {
    transform: translateY(-8px);
}

.category-card-wrapper .category-card .card {
    height: 280px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.category-card-wrapper:hover .category-card .card {
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    border-color: var(--primary-color);
    transform: scale(1.02);
}

    /* Responsive design for category grid */
    @media (max-width: 768px) {
        .category-card-wrapper .category-card .card {
            height: 250px;
        }
    }

    @media (max-width: 576px) {
        .category-card-wrapper .category-card .card {
            height: 220px;
        }
    }

    /* Responsive Product Cards */
    @media (max-width: 1200px) {
        .ecommerce-product-card.compact .product-image-container {
            height: 170px;
        }
    }

    @media (max-width: 992px) {
        .ecommerce-product-card.compact .product-image-container {
            height: 160px;
        }
        
        .ecommerce-product-card.compact .product-info {
            padding: 0.9rem;
        }
    }

    @media (max-width: 768px) {
        .ecommerce-product-card.compact .product-image-container {
            height: 180px;
        }
        
        .ecommerce-product-card.compact .product-title {
            font-size: 1rem;
            height: 3rem;
        }
        
        .ecommerce-product-card.compact .product-price {
            font-size: 1.15rem;
        }
    }

    @media (max-width: 576px) {
        .ecommerce-product-card.compact .product-image-container {
            height: 160px;
        }
        
        .ecommerce-product-card.compact .product-info {
            padding: 0.8rem;
        }
        
        .ecommerce-product-card.compact .product-title {
            font-size: 0.9rem;
            height: 2.4rem;
        }
        
        .ecommerce-product-card.compact .add-to-cart-btn {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
        }
    }

    /* Floating Cart Summary Styles */
    .floating-cart-summary {
        position: fixed;
        top: 50%;
        right: 20px;
        transform: translateY(-50%);
        width: 350px;
        max-height: 80vh;
        background: white;
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        z-index: 1050;
        border: 2px solid var(--primary-color);
        animation: slideInRight 0.3s ease-out;
    }

    .cart-summary-header {
        background: linear-gradient(135deg, var(--primary-color), #1e3d22);
        color: white;
        padding: 1rem;
        border-radius: 13px 13px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-close-cart {
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .btn-close-cart:hover {
        background: rgba(255,255,255,0.2);
    }

    .cart-summary-body {
        padding: 1rem;
        max-height: 60vh;
        overflow-y: auto;
    }

    .cart-item {
        display: flex;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid #eee;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .cart-item img {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 8px;
        margin-right: 0.75rem;
    }

    .cart-item-details {
        flex: 1;
    }

    .cart-item-name {
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
        color: var(--primary-color);
    }

    .cart-item-price {
        font-size: 0.8rem;
        color: var(--dark-gray);
    }

    .cart-total {
        border-top: 2px solid #eee;
        padding-top: 1rem;
        margin-top: 1rem;
    }

    .floating-cart-toggle {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--secondary-color), #e55a2b);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4);
        z-index: 1040;
        transition: all 0.3s ease;
        font-size: 1.5rem;
    }

    .floating-cart-toggle:hover {
        transform: scale(1.1);
        box-shadow: 0 12px 35px rgba(255, 107, 53, 0.6);
    }

    .cart-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #dc3545;
        color: white;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: bold;
        border: 2px solid white;
    }

    @keyframes slideInRight {
        from {
            transform: translateY(-50%) translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateY(-50%) translateX(0);
            opacity: 1;
        }
    }

    .cart-empty-state {
        text-align: center;
        padding: 2rem 1rem;
        color: var(--dark-gray);
    }

    .cart-empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    /* Mobile responsive */
    @media (max-width: 768px) {
        .floating-cart-summary {
            width: 90vw;
            right: 5vw;
            max-height: 70vh;
        }
        
        .floating-cart-toggle {
            bottom: 80px;
            right: 15px;
            width: 55px;
            height: 55px;
            font-size: 1.3rem;
        }
    }


    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }

    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
    }

    /* Quick Action Button Hover Effects */
    .quick-action-btn {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .quick-action-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.6s;
        z-index: 1;
    }

    .quick-action-btn:hover::before {
        left: 100%;
    }

    .quick-action-btn:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }

    .quick-action-btn i {
        transition: transform 0.3s ease;
    }

    .quick-action-btn:hover i {
        transform: scale(1.1);
    }

    /* Hero Banner Styles - CERAMA Style */
    .hero-banner {
        background: url('{{ asset("img/background img.png") }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
        overflow: hidden;
        min-height: 70vh;
        display: flex;
        align-items: center;
        width: 100%;
        margin-bottom: 0;
    }

    /* CERAMA Style Hero Content */
    .hero-content {
        position: absolute;
        z-index: 2;
        width: 100%;
        height: 50%;
        /* display: flex;
        align-items: center;
        justify-content: center; */
        padding: 0 8rem;
    }

    .hero-text-box {
        background: rgba(255, 255, 255, 0.95);
        padding: 2rem;
        border-radius: 0;
        max-width:100%;
        backdrop-filter: blur(10px);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        position: absolute;
        top: 43%;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 500px;
       
    }

    .hero-title {
        font-size: 2.5rem !important;
        font-weight: 30 !important;
        margin-bottom: 1.5rem;
        color: #000 !important;
        letter-spacing: 1px;
        line-height: 1.2;
        text-shadow: none !important;
        background: none !important;
        -webkit-text-fill-color: #000 !important;
    }

    .hero-subtitle {
        font-size: 1rem !important;
        margin-bottom: 2rem;
        color: #666 !important;
        line-height: 1.6;
        font-weight: 400;
        opacity: 1 !important;
        text-shadow: none !important;
    }

    .hero-cta {
        display: flex;
        justify-content: center;
    }

    .hero-btn {
        padding: 1rem 2rem !important;
        border-radius: 0 !important;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: #000 !important;
        color: #fff !important;
        border: none;
        cursor: pointer;
        letter-spacing: 1px;
        text-transform: uppercase;
        box-shadow: none !important;
        display: inline-flex;
        align-items: center;
        gap: 0;
    }

    .hero-btn:hover {
        background: #333 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2) !important;
        color: #fff !important;
    }

    /* Responsive Hero Styles */
    @media (max-width: 768px) {
        .hero-content {
            padding: 0 2rem;
            justify-content: center;
        }

        .hero-text-box {
            max-width: 100%;
            padding: 2rem;
            text-align: center;
        }

        .hero-title {
            font-size: 2rem !important;
        }

        .hero-subtitle {
            font-size: 0.9rem !important;
        }

        .hero-cta {
            justify-content: center;
        }
    }

    .hero-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, 
            rgba(44, 85, 48, 0.8) 0%, 
            rgba(255, 107, 53, 0.6) 100%);
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        color: white;
        text-align: center;
        padding: 3rem 2rem;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        animation: fadeInUp 1s ease-out;
    }

    .hero-subtitle {
        font-size: 1.3rem;
        margin-bottom: 2rem;
        opacity: 0.95;
        animation: fadeInUp 1s ease-out 0.2s both;
    }

    .hero-cta {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
        animation: fadeInUp 1s ease-out 0.4s both;
    }

    .hero-btn {
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    .hero-btn-primary {
        background: var(--secondary-color);
        color: white;
        border: none;
    }

    .hero-btn-primary:hover {
        background: #e55a2b;
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.3);
        color: white;
    }

    .hero-btn-outline {
        background: transparent;
        color: white;
        border: 2px solid white;
    }

    .hero-btn-outline:hover {
        background: white;
        color: var(--primary-color);
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.3);
    }

    /* Statistics Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .stat-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
    }

    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .stat-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2rem;
        color: white;
        position: relative;
    }

    .stat-icon.primary {
        background: linear-gradient(135deg, var(--primary-color), #1e3d22);
    }

    .stat-icon.success {
        background: linear-gradient(135deg, #28a745, #1e7e34);
    }

    .stat-icon.info {
        background: linear-gradient(135deg, var(--accent-blue), #0056b3);
    }

    .stat-icon.warning {
        background: linear-gradient(135deg, #ffc107, #e0a800);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 1.1rem;
        color: var(--dark-gray);
        font-weight: 600;
    }

    /* Floating Elements Animation */
    .floating {
        animation: floating 3s ease-in-out infinite;
    }

    .floating:nth-child(2n) {
        animation-delay: 0.5s;
    }

    .floating:nth-child(3n) {
        animation-delay: 1s;
    }

    @keyframes floating {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Pulse Animation for Icons */
    .pulse-animation {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    /* Gradient Text */
    .gradient-text {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Enhanced Section Headers */
    .enhanced-section-header {
        text-align: center;
        margin: 4rem 0 3rem;
        position: relative;
    }

    .enhanced-section-header::before {
        content: '';
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        border-radius: 2px;
    }

    /* Responsive Hero */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
        }
        
        .hero-cta {
            flex-direction: column;
            align-items: center;
        }
        
        .hero-btn {
            width: 100%;
            max-width: 300px;
            justify-content: center;
        }
    }

    /* Additional Responsive Hero Styles */
    /* Large Tablet (≤ 1245px) */
    @media (max-width: 1300px) {
        .hero-text-box {
            top: 30% !important;
            max-width: 370px !important;
           
        }

        .hero-title {
            font-size: 1.8rem !important;
            font-weight: 800;
            margin-bottom: 1rem !important;
            letter-spacing: 1.5px !important;
           
        }

        .hero-btn {
            width: 60% !important;
            max-width: fit-content;
          
            color: white !important;
           
        }
    }

    /* Tablet (≤ 954px) */
    @media (max-width: 954px) {
        .hero-text-box {
            top: 38% !important;
            max-width: 330px !important;
            /* background-color: orange !important; */
        }

        .hero-title {
            font-size: 1.5rem !important;
         
            margin-bottom: 1rem !important;
            letter-spacing: 2px !important;
           
        }
    }

    /* Small Tablet (≤ 590px) */            
    @media (max-width: 590px) && (min-width: 400px){
        .hero-text-box {
            width: 53% !important;
           
        }

        .hero-title {
            font-size: 1.5rem !important;
            letter-spacing: 1px !important;
           
            color: white !important;
        }

        .hero-btn {
            width: 72% !important;
            max-width: fit-content;
            justify-content: center !important;
            text-align: center !important;
           
        }
    }

    /* Mobile (≤ 369px) */
    @media (max-width: 369px) {
        .hero-text-box {
            top: 32% !important;
            width: 76% !important;
            max-width: 454px !important;
           
        }

        .hero-title {
            font-size: 1.5rem !important;
          
            letter-spacing: 1px !important;
            
        }

        .hero-btn {
            width: 64% !important;
            max-width: 245px !important;
            padding: 1rem 0 !important;
            justify-content: center !important;
            text-align: center !important;
          
        }
    }

    /* Enhanced Visual Effects */
    .sparkle {
        position: relative;
        overflow: hidden;
    }

    .sparkle::after {
        content: '✨';
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 1.2rem;
        animation: sparkle 2s infinite;
    }

    @keyframes sparkle {
        0%, 100% { opacity: 0; transform: scale(0.8); }
        50% { opacity: 1; transform: scale(1.2); }
    }

    /* Glow Effect for Important Elements */
    .glow-effect {
        box-shadow: 0 0 20px rgba(44, 85, 48, 0.3);
        transition: box-shadow 0.3s ease;
    }

    .glow-effect:hover {
        box-shadow: 0 0 30px rgba(44, 85, 48, 0.5);
    }

    /* Gradient Border Effect */
    .gradient-border {
        position: relative;
        background: white;
        border-radius: 20px;
        padding: 2px;
    }

    .gradient-border::before {
        content: '';
        position: absolute;
        inset: 0;
        padding: 2px;
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        border-radius: inherit;
        mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        mask-composite: exclude;
    }

    /* Shimmer Effect */
    .shimmer {
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        background-size: 200% 100%;
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    /* Enhanced Card Hover Effects */
    .enhanced-card {
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .enhanced-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.6s ease;
        z-index: 1;
    }

    .enhanced-card:hover::before {
        left: 100%;
    }

    .enhanced-card:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }0

</style>

<!-- Hero Banner Section - CERAMA Style -->
<div class="hero-banner">
        <div class="hero-content">
            <div class="hero-text-box">
                <p class="hero-title">Redefining interiors for modern living</p >
                <!-- <p class="hero-subtitle">Transform your space with our premium collection. Quality that speaks to your heart and comfort for your family.</p> -->
                <div class="hero-cta">
                    <a href="#" class="hero-btn" onclick="handleShopNowClick(event)">
                        SHOP NOW
                    </a>
                </div>
            </div>
        </div>
    </div>

   

    

    <!-- Service Selection Section -->
    <div class="enhanced-section-header" >
        <div style="flex:1; text-align:center;">
            <h2 class="section-title gradient-text">Various Services</h2>
            <p class="section-description">Choose from our wide range of professional services</p>
        </div>
      
    </div>

    <div class="container">
        <div class="row g-4 mb-4">
            @foreach($categories as $category)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="category-card-wrapper floating" data-category="{{ $category->name }}" data-category-id="{{ $category->id }}">
                        <div class="category-card">
                            <div class="card category-selector">
                                <div class="category-thumb-wrapper">
                                    @php
                                        $img = $category->image ?? '';
                                        $resolvedUrl = '';
                                        if (!empty($img)) {
                                            if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                                                $resolvedUrl = $img;
                                            } elseif (str_starts_with($img, 'public/')) {
                                                $resolvedUrl = Storage::url($img);
                                            } elseif (str_starts_with($img, 'storage/')) {
                                                $resolvedUrl = asset($img);
                                            } elseif (str_starts_with($img, 'categories/')) {
                                                $resolvedUrl = Storage::url('public/' . $img);
                                            } else {
                                                $resolvedUrl = asset('storage/categories/' . ltrim($img, '/'));
                                            }
                                        }
                                    @endphp
                                    @if(!empty($resolvedUrl))
                                        <img class="category-thumb" src="{{ $resolvedUrl }}" alt="{{ $category->name }}">
                                    @else
                                        <div class="category-thumb" style="background: linear-gradient(135deg, var(--light-gray) 0%, #e9ecef 100%); display: flex; align-items: center; justify-content: center; color: var(--dark-gray); font-size: 1.2rem;">
                                            <i class="fas fa-tools"></i>
                                        </div>
                                    @endif
                                    <h6 class="category-title">{{ strtoupper($category->name) }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-4">
            <a href="#" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-sm" onclick="handleViewAllServicesClick(event)">
                <i class="fas fa-th-large me-2"></i>
                VIEW ALL SERVICES
            </a>
        </div>
    </div>
                                        
   

    <!-- Ecommerce Products Section -->
    <!-- Debug: Checking ecommerce products count: {{ $ecommerceProducts->count() }} -->
    @if($ecommerceProducts->count() > 0)
        <!-- Debug: {{ $ecommerceProducts->count() }} ecommerce products found -->
    <div class="enhanced-section-header">
        <!-- <p class="section-subtitle">SHOP NOW</p> -->
        <h2 class="section-title gradient-text">Featured Products</h2>
        <p class="section-description">Direct Purchase Available - Premium Quality Products</p>
    </div>
    
    <div class="container-fluid px-4">
        <div class="row g-4 mb-5 justify-content-center">
            @foreach($ecommerceProducts as $product)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                    <div class="ecommerce-product-card compact floating">
                        <!-- Product Image -->
                        <div class="product-image-container">
                            @if($product->images->isNotEmpty() && $product->images->first()->image_path)
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                     alt="{{ $product->name }}" 
                                     class="product-image">
                            @else
                                <div class="product-image" style="background: linear-gradient(135deg, var(--light-gray) 0%, #e9ecef 100%); display: flex; align-items: center; justify-content: center; color: var(--dark-gray);">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif

                            <!-- Add to Cart Overlay -->
                            <div class="add-to-cart-overlay">
                                @if($product->stock_available)
                                    <button class="add-to-cart-btn" onclick="addToCart({{ $product->id }}, 1)">
                                        <i class="fas fa-shopping-cart me-2"></i>
                                        ADD TO CART
                                    </button>
                                @else
                                    <button class="add-to-cart-btn" disabled style="background: #6c757d; cursor: not-allowed;">
                                        <i class="fas fa-ban me-2"></i>
                                        Currently Unavailable
                                    </button>
                                @endif
                            </div>
                            
                            <!-- Stock Status Badge -->
                            @if($product->stock_available)
                                <div class="stock-badge in-stock">
                                    In Stock
                                </div>
                            @elseif($product->out_of_stock)
                                <div class="stock-badge out-of-stock">
                                    Out of Stock
                                </div>
                            @endif
                        </div>

                        <!-- Product Details -->
                        <div class="product-info">
                            <div class="product-content">
                                <!-- Product Title and View Icon -->
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="product-title">
                                        {{ $product->name }}
                                    </h5>
                                    <i class="fas fa-eye" 
                                       style="color: var(--accent-blue); font-size: 1rem; cursor: pointer; margin-left: 0.5rem; flex-shrink: 0;" 
                                       data-bs-toggle="modal" 
                                       data-bs-target="#productModal{{ $product->id }}"
                                       title="View Details"></i>
                                </div>
                                
                            </div>
                            
                            <!-- Price Section -->
                            <div class="product-price-section">
                                @php
                                    $selectedZoneId = session('selected_zone_id');
                                    $zonePrice = null;
                                    if ($selectedZoneId) {
                                        $zonePrice = $product->zonePrices->firstWhere('zone_id', $selectedZoneId);
                                    }
                                    $displayPrice = $zonePrice ? $zonePrice->selling_price : ($product->selling_price ?? 0);
                                    $displayDiscount = $zonePrice ? $zonePrice->discount_price : ($product->discount_price ?? 0);
                                @endphp
                                <div class="product-price">
                                    <span>Rs. {{ number_format($displayPrice, 2) }}</span>
                                    @if($displayDiscount && $displayDiscount < $displayPrice)
                                        <span class="original-price">Rs. {{ number_format($displayDiscount, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Show All Products Button -->
        <div class="text-center mt-4">
            <a href="{{ route('common.ecommerce') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-sm">
                <i class="fas fa-shopping-bag me-2"></i>
                SHOW ALL PRODUCTS
            </a>
        </div>
    </div>
    @else
        <!-- Debug: No ecommerce products found -->
        <div class="container">
            <div class="alert alert-info text-center">
                <h4>No Featured Products Available</h4>
                <p>Currently, there are no featured ecommerce products to display.</p>
                <a href="{{ route('common.ecommerce') }}" class="btn btn-primary">
                    <i class="fas fa-shopping-bag me-2"></i>
                    View All Products
                </a>
            </div>
        </div>
    @endif

    <!-- Product Detail Modals -->
    @foreach($ecommerceProducts as $product)
    <div class="modal fade" id="productModal{{ $product->id }}" tabindex="-1" aria-labelledby="productModalLabel{{ $product->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productModalLabel{{ $product->id }}">{{ $product->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Product Image -->
                        <div class="col-md-6">
                            @if($product->images->isNotEmpty() && $product->images->first()->image_path)
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                     alt="{{ $product->name }}" 
                                     class="img-fluid rounded" 
                                     style="width: 100%; height: 300px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 300px;">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Product Details -->
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <h6 class="text-muted mb-1">Company</h6>
                                    <p class="mb-0">{{ $product->company->name ?? 'N/A' }}</p>
                                </div>
                                
                                <div class="col-6 mb-3">
                                    <h6 class="text-muted mb-1">Stock Status</h6>
                                    <span class="badge {{ $product->stock_available ? 'bg-success' : 'bg-danger' }}">
                                        {{ $product->stock_available ? 'In Stock' : 'Out of Stock' }}
                                    </span>
                                </div>
                                
                                <div class="col-12 mb-3">
                                    <h6 class="text-muted mb-1">Description</h6>
                                    <p class="mb-0">{{ $product->product_description ?? 'No description available' }}</p>
                                </div>
                                
                                <div class="col-12 mb-3">
                                    <h6 class="text-muted mb-1">Price</h6>
                                    <div class="d-flex align-items-center">
                                        @php
                                            $selectedZoneId = session('selected_zone_id');
                                            $zonePrice = null;
                                            if ($selectedZoneId) {
                                                $zonePrice = $product->zonePrices->firstWhere('zone_id', $selectedZoneId);
                                            }
                                            $displayPrice = $zonePrice ? $zonePrice->selling_price : ($product->selling_price ?? 0);
                                            $displayDiscount = $zonePrice ? $zonePrice->discount_price : ($product->discount_price ?? 0);
                                        @endphp
                                        <span class="fw-bold text-primary" style="font-size: 1.5rem;">
                                            Rs. {{ number_format($displayPrice, 2) }}
                                        </span>
                                        @if($displayDiscount && $displayDiscount < $displayPrice)
                                            <span class="text-muted text-decoration-line-through ms-3">
                                                Rs. {{ number_format($displayDiscount, 2) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    @if($product->stock_available)
                        <button type="button" class="btn btn-primary" onclick="addToCart({{ $product->id }}, 1)">
                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                        </button>
                    @else
                        <button type="button" class="btn btn-secondary" disabled>
                            <i class="fas fa-times me-2"></i>Out of Stock
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<script>
    (function(){
        console.log('🚀 Dashboard JavaScript is starting...');
        console.log('📅 Current time:', new Date().toISOString());
        
        // Make isLoggedIn globally accessible - check both web and client guards
        window.isLoggedIn = {{ (auth()->check() || auth()->guard('client')->check()) ? 'true' : 'false' }};
        console.log('🔐 Initial login state:', window.isLoggedIn);
        console.log('🔐 Web guard check:', {{ auth()->check() ? 'true' : 'false' }});
        console.log('🔐 Client guard check:', {{ auth()->guard('client')->check() ? 'true' : 'false' }});
        
        // Test if JavaScript is working
        console.log('✅ JavaScript is working!');
        console.log('🌐 Current URL:', window.location.href);
        console.log('📄 Page title:', document.title);
        
        // Debug: Log that the script is loaded
        console.log('🔧 Dashboard script loaded successfully');
        
        // Function to update login state globally
        window.updateLoginState = function(loggedIn) {
            window.isLoggedIn = loggedIn;
            console.log('Login state updated to:', window.isLoggedIn);
            
            // Also update the global variable in the IIFE scope
            if (typeof isLoggedIn !== 'undefined') {
                isLoggedIn = loggedIn;
            }
            
            // Update any UI elements that depend on login state
            console.log('✅ Login state synchronized without page reload');
        };
        
        // Function to check current authentication status
        window.checkAuthStatus = function() {
            // Make an AJAX call to check authentication status
            fetch('{{ route("customer.check_auth") }}', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log('🔍 Auth status check result:', data);
                if (data.authenticated) {
                    window.isLoggedIn = true;
                    console.log('✅ User is authenticated, updating state');
                } else {
                    window.isLoggedIn = false;
                    console.log('❌ User is not authenticated');
                }
            })
            .catch(error => {
                console.log('❌ Error checking auth status:', error);
            });
        };
        
        // Function to check for addToCart conflicts
        window.checkAddToCartConflicts = function() {
            console.log('Checking for addToCart function conflicts...');
            console.log('Current addToCart function:', window.addToCart.toString().substring(0, 100) + '...');
            if (window.addToCart.toString().includes('DASHBOARD')) {
                console.log('✅ Our DASHBOARD addToCart function is active');
            } else {
                console.log('❌ Our DASHBOARD addToCart function has been overridden!');
            }
        };
        
        // Check for conflicts after a short delay to ensure all scripts are loaded
        setTimeout(() => {
            console.log('⏰ Running delayed checks...');
            window.checkAddToCartConflicts();
            
            // Test if addToCart function exists
            if (typeof window.addToCart === 'function') {
                console.log('✅ addToCart function exists');
            } else {
                console.log('❌ addToCart function does not exist!');
            }
            
            // Check authentication status to ensure it's accurate
            if (typeof window.checkAuthStatus === 'function') {
                console.log('🔍 Checking authentication status...');
                window.checkAuthStatus();
            }
        }, 1000);

        // Category Grid Click Functionality
        const categoryClickCards = document.querySelectorAll('.category-card-wrapper');
        console.log('Found category cards for click events:', categoryClickCards.length);
        
        categoryClickCards.forEach((card, index) => {
            console.log(`Setting up click handler for card ${index}:`, card);
            card.addEventListener('click', function() {
                console.log('Category card clicked!');
                const categoryName = this.getAttribute('data-category');
                const categoryId = this.getAttribute('data-category-id');
                console.log('Category name:', categoryName, 'Category ID:', categoryId);
                
                if (categoryName) {
                    // Check if zone is selected first
                    const selectedZoneId = '{{ session("selected_zone_id") }}';
                    
                    if (!selectedZoneId || selectedZoneId === '') {
                        // Show zone selection modal first
                        showToast('Please select your location first to view products', 'info');
                        
                        // Show zone selection modal
                        if (typeof showZoneSelectionModal === 'function') {
                            showZoneSelectionModal();
                        } else {
                            // Fallback: redirect to zone selection
                            alert('Please select your location first. You will be redirected to select your zone.');
                            window.location.href = "{{ route('quotations.new_quotation') }}";
                        }
                        return;
                    }
                    
                    // Remove selected class from all cards
                    categoryClickCards.forEach(c => {
                        const selector = c.querySelector('.category-selector');
                        if (selector) {
                            selector.classList.remove('selected');
                        }
                    });
                    
                    // Add selected class to clicked card
                    const clickedSelector = this.querySelector('.category-selector');
                    if (clickedSelector) {
                        clickedSelector.classList.add('selected');
                        console.log('Added selected class to clicked card');
                    }
                    
                    // Navigate to product list page with both zone and category filter
                    const redirectUrl = `{{ route('quotations.product_list') }}?category=${encodeURIComponent(categoryName)}&zone=${selectedZoneId}`;
                    console.log('Redirecting to:', redirectUrl);
                    window.location.href = redirectUrl;
                } else {
                    console.warn('No category name found for clicked card');
                }
            });
        });

        // Add to cart functionality for ecommerce products
        // Ensure this function is not overridden by other scripts
        window.addToCart = function(productId, quantity = 1) {
            console.log('DASHBOARD addToCart called with productId:', productId, 'quantity:', quantity, 'isLoggedIn:', window.isLoggedIn);
            console.log('window.isLoggedIn type:', typeof window.isLoggedIn, 'value:', window.isLoggedIn);
            console.log('Function source: DASHBOARD (should not be overridden)');
            console.log('Function timestamp:', new Date().toISOString());
            // Check if user is logged in first
            if (!window.isLoggedIn) {
                console.log('User not logged in, storing pending cart item and showing login modal');
                // Store the product info for after login
                window.pendingCartItem = {
                    productId: productId,
                    quantity: quantity
                };
                
                // Show login modal instead of redirecting
                const loginModal = new bootstrap.Modal(document.getElementById('clientLoginModal'));
                loginModal.show();
                return;
            }

            const zoneId = {{ session('selected_zone_id') ?? 'null' }};
            console.log('Zone ID:', zoneId);
            
            if (!zoneId) {
                console.log('No zone selected, showing alert');
                alert('Please select your zone first from the sidebar.');
                return;
            }
            
            console.log('Proceeding with cart addition...');

            // Show loading state
            const button = event ? event.target : null;
            let originalText = '';
            if (button) {
                originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...';
                button.disabled = true;
            }

            // Use fetch API to submit the form data
            console.log('Submitting to quotation cart via fetch...');
            
            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            formData.append('product_id', productId);
            formData.append('product_quantity', quantity);
            formData.append('adhesives', '');
            
            console.log('Form data prepared:', {
                product_id: productId,
                product_quantity: quantity,
                adhesives: ''
            });
            
            fetch('{{ route("quotations.add_to_cart") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Response received:', response.status, response.statusText);
                if (response.ok) {
                    console.log('✅ Successfully added to cart, redirecting...');
                    // Redirect to product cart page
                    window.location.href = '{{ route("quotations.product_cart") }}';
                } else {
                    console.log('❌ Error response:', response.status);
                    return response.text().then(text => {
                        console.log('Error response body:', text);
                        alert('Error adding product to cart. Please try again.');
                    });
                }
            })
            .catch(error => {
                console.log('❌ Fetch error:', error);
                alert('Network error. Please try again.');
            });
        };

        // Function to add pending cart item after login
        window.addPendingCartItem = function() {
            console.log('addPendingCartItem called, pendingCartItem:', window.pendingCartItem);
            console.log('Current login state:', window.isLoggedIn);
            if (window.pendingCartItem) {
                const { productId, quantity } = window.pendingCartItem;
                console.log('Adding product to quotation cart:', productId, 'quantity:', quantity);
                // Clear the pending item
                window.pendingCartItem = null;
                // Add to quotation cart (this will redirect to product cart page)
                addToCart(productId, quantity);
            } else {
                console.log('No pending cart item found');
            }
        };

        // Handle Shop Now button click
        function handleShopNowClick(event) {
            event.preventDefault();
            
            // Check if zone is selected first
            const selectedZoneId = '{{ session("selected_zone_id") }}';
            
            if (!selectedZoneId || selectedZoneId === '') {
                // Show zone selection modal first
                showToast('Please select your location first to start shopping', 'info');
                
                // Show zone selection modal
                if (typeof showZoneSelectionModal === 'function') {
                    showZoneSelectionModal();
                } else {
                    // Fallback: redirect to zone selection
                    alert('Please select your location first. You will be redirected to select your zone.');
                    window.location.href = "{{ route('quotations.new_quotation') }}";
                }
                return;
            }
            
            // If zone is selected, proceed to quotation setup
            window.location.href = "{{ route('quotations.new_quotation') }}";
        }

        // Handle View All Services button click
        function handleViewAllServicesClick(event) {
            event.preventDefault();
            
            // Check if zone is selected first
            const selectedZoneId = '{{ session("selected_zone_id") }}';
            
            if (!selectedZoneId || selectedZoneId === '') {
                // Show zone selection modal first
                showToast('Please select your location first to view all services', 'info');
                
                // Show zone selection modal
                if (typeof showZoneSelectionModal === 'function') {
                    showZoneSelectionModal();
                } else {
                    // Fallback: redirect to zone selection
                    alert('Please select your location first. You will be redirected to select your zone.');
                    window.location.href = "{{ route('quotations.new_quotation') }}";
                }
                return;
            }
            
            // If zone is selected, proceed to services page
            window.location.href = "{{ route('common.services') }}";
        }

        // Toast notification function
        window.showToast = function(message, type = 'info') {
            // Create toast element
            const toast = document.createElement('div');
            toast.className = `alert alert-${type === 'success' ? 'success' : type === 'info' ? 'info' : 'danger'} position-fixed`;
            toast.style.cssText = 'top: 90px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'info' ? 'info-circle' : 'exclamation-circle'} me-2"></i>
                    ${message}
                </div>
            `;
            
            document.body.appendChild(toast);
            
            // Remove toast after 3 seconds
            setTimeout(() => {
                toast.remove();
            }, 3000);
        };

        // Floating Cart Management
        window.cartData = {
            items: [],
            total: 0,
            count: 0
        };

        // Toggle cart summary visibility
        window.toggleCartSummary = function() {
            const cartSummary = document.getElementById('floatingCartSummary');
            if (cartSummary.style.display === 'none' || cartSummary.style.display === '') {
                updateCartDisplay();
                cartSummary.style.display = 'block';
            } else {
                cartSummary.style.display = 'none';
            }
        };

        // Update cart display
        window.updateCartDisplay = function() {
            fetchCartData().then(() => {
                const cartItemsList = document.getElementById('cartItemsList');
                const cartItemCount = document.getElementById('cartItemCount');
                const cartGrandTotal = document.getElementById('cartGrandTotal');
                const cartBadge = document.getElementById('cartBadge');

                // Update badge
                cartBadge.textContent = window.cartData.count;
                cartBadge.style.display = window.cartData.count > 0 ? 'flex' : 'none';

                // Update summary counts
                cartItemCount.textContent = window.cartData.count;
                cartGrandTotal.textContent = window.cartData.total.toFixed(2);

                // Update items list
                if (window.cartData.items.length === 0) {
                    cartItemsList.innerHTML = `
                        <div class="cart-empty-state">
                            <i class="fas fa-shopping-cart"></i>
                            <p>Your cart is empty</p>
                            <small>Add some products to get started!</small>
                        </div>
                    `;
                } else {
                    cartItemsList.innerHTML = window.cartData.items.map(item => `
                        <div class="cart-item">
                            <img src="${item.image}" alt="${item.name}" onerror="this.src='data:image/svg+xml,<svg xmlns=\\"http://www.w3.org/2000/svg\\" viewBox=\\"0 0 100 100\\"><rect fill=\\"#f0f0f0\\" width=\\"100\\" height=\\"100\\"/><text x=\\"50\\" y=\\"50\\" text-anchor=\\"middle\\" fill=\\"#999\\">IMG</text></svg>'">
                            <div class="cart-item-details">
                                <div class="cart-item-name">${item.name}</div>
                                <div class="cart-item-price">₹${item.price.toFixed(2)} × ${item.quantity} = ₹${(item.price * item.quantity).toFixed(2)}</div>
                            </div>
                        </div>
                    `).join('');
                }
            });
        };

        // Fetch cart data from server
        window.fetchCartData = async function() {
            try {
                // For authenticated users, we can make an AJAX call to get current cart
                // For now, we'll use session/localStorage to simulate cart data
                const isLoggedIn = window.isLoggedIn;
                
                if (!isLoggedIn) {
                    // Get guest cart from session storage simulation
                    const guestCart = JSON.parse(sessionStorage.getItem('guestCart') || '[]');
                    window.cartData.items = guestCart;
                    window.cartData.count = guestCart.reduce((sum, item) => sum + (item.quantity || 1), 0);
                    window.cartData.total = guestCart.reduce((sum, item) => sum + (item.price * (item.quantity || 1)), 0);
                } else {
                    // For authenticated users, we could fetch from server
                    // For now, simulate with localStorage
                    const userCart = JSON.parse(localStorage.getItem('userCart') || '[]');
                    window.cartData.items = userCart;
                    window.cartData.count = userCart.reduce((sum, item) => sum + (item.quantity || 1), 0);
                    window.cartData.total = userCart.reduce((sum, item) => sum + (item.price * (item.quantity || 1)), 0);
                }
            } catch (error) {
                console.error('Error fetching cart data:', error);
                window.cartData = { items: [], total: 0, count: 0 };
            }
        };

        // Add item to cart (enhanced)
        window.addItemToCart = function(productId, name, price, image, quantity = 1) {
            const cartItem = {
                id: productId,
                name: name,
                price: parseFloat(price),
                image: image,
                quantity: quantity,
                addedAt: new Date().toISOString()
            };

            const isLoggedIn = window.isLoggedIn;
            let cart = [];

            if (!isLoggedIn) {
                cart = JSON.parse(sessionStorage.getItem('guestCart') || '[]');
            } else {
                cart = JSON.parse(localStorage.getItem('userCart') || '[]');
            }

            // Check if item already exists
            const existingIndex = cart.findIndex(item => item.id === productId);
            if (existingIndex >= 0) {
                cart[existingIndex].quantity += quantity;
            } else {
                cart.push(cartItem);
            }

            // Save back to storage
            if (!isLoggedIn) {
                sessionStorage.setItem('guestCart', JSON.stringify(cart));
            } else {
                localStorage.setItem('userCart', JSON.stringify(cart));
            }

            // Update display
            updateCartDisplay();
            
            // Show success message
            window.showToast(`${name} added to cart!`, 'success');
        };

        // Initialize cart display on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateCartDisplay();
            
            // Update cart every 30 seconds to sync with any server changes
            setInterval(updateCartDisplay, 30000);
        });
    })();
</script>


@endsection
