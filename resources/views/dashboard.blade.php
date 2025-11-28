@extends('layouts.app')

@section('content')
<style>
    /* Pastel Card Colors */
    .bg-primary-custom   { background-color: #A5C9FF !important; color: #333; }
    .bg-secondary-custom { background-color: #C7C9E9 !important; color: #333; }
    .bg-success-custom   { background-color: #AEE1C9 !important; color: #333; }
    .bg-info-custom      { background-color: #A8E6E9 !important; color: #333; }
    .bg-warning-custom   { background-color: #FFE5A5 !important; color: #333; }
    .bg-danger-custom    { background-color: #FFB5B5 !important; color: #333; }

    /* Card Styling */
    .stat-card {
        border-radius: 12px;
        padding: 14px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border: 1px solid rgba(255,255,255,0.3);
    }
    .stat-card .value {
        font-size: 1.6rem;
        font-weight: bold;
    }
    .stat-card .label {
        font-size: 0.85rem;
        text-transform: uppercase;
        opacity: 0.8;
    }

    /* Dashboard Layout */
    body {
        background-color: #F7F7F7;
    }
</style>

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>

    <div class="d-flex flex-column">

        <!-- Chart Section -->
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold" style="color:#3C3C3C;">Statistics Overview</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="statsChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row">
        @php
    $cards = [
        [
            'title' => 'Total Companies',
            'value' => $stats['total_companies'],
            'bg_class' => 'bg-primary-custom',
            'img' => 'img/Group 289551.png',
            'route' => 'companies.index'
        ],
        [
            'title' => 'Total Products',
            'value' => $stats['total_products'],
            'bg_class' => 'bg-secondary-custom',
            'img' => 'img/Group 289551 (1).png',
            'route' => 'products.show'
        ],
        [
            'title' => 'Total Categories',
            'value' => $stats['total_categories'],
            'bg_class' => 'bg-success-custom',
            'img' => 'img/Group 289551 (2).png',
            'route' => 'categories.index'
        ],
        [
            'title' => 'Total Adhesives',
            'value' => $stats['total_adhesives'],
            'bg_class' => 'bg-info-custom',
            'img' => 'img/Group 289551 (3).png',
            'route' => 'adhesive.index'
        ],
        [
            'title' => 'Total Zones',
            'value' => $stats['total_zones'],
            'bg_class' => 'bg-warning-custom',
            'img' => 'img/Group 289551 (4).png',
            'route' => 'zones.index'
        ],
        [
            'title' => 'Total Quotations',
            'value' => $stats['total_quotations'],
            'bg_class' => 'bg-danger-custom',
            'img' => 'img/Group 289552.png',
            'route' => 'quotations.index'
        ],
        [
            'title' => 'Homepage Settings',
            'value' => 'Configure',
            'bg_class' => 'bg-info-custom',
            'img' => 'img/Group 289551 (3).png',
            'route' => 'admin.homepage-settings.index'
        ],
                ];
            @endphp

            <div class="row">
                @foreach($cards as $card)
                    <div class="col-xl-2 col-lg-12 mb-4">
                        <a href="{{ route($card['route']) }}" style="text-decoration: none; color: inherit;">
                        <div class="stat-card {{ $card['bg_class'] }}">
                            
                            <div class="label">{{ $card['title'] }}</div>
                                <div class="row">
                                    <div class="col-12 d-flex flex-row align-items-center">
                                        <img src="{{ $card['img'] }}" alt="Icon" width="50" height="50" class="me-2">
                                        <div class="value counter" data-count="{{ $card['value'] }}">0</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>


        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('statsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [
                'Companies', 'Products', 'Categories', 'Adhesives', 'Zones', 'Quotations', 'Homepage Settings'
            ],
            datasets: [{
                label: 'Count',
                data: [
                    {{ $stats['total_companies'] }},
                    {{ $stats['total_products'] }},
                    {{ $stats['total_categories'] }},
                    {{ $stats['total_adhesives'] }},
                    {{ $stats['total_zones'] }},
                    {{ $stats['total_quotations'] }},
                    1
                ],
                backgroundColor: [
                    '#A5C9FF', '#C7C9E9', '#AEE1C9', '#A8E6E9', '#FFE5A5', '#FFB5B5', '#A8E6E9'
                ],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#CCCCCC' } },
                x: { grid: { color: '#CCCCCC' } }
            }
        }
    });

    // Counter animation
    document.querySelectorAll('.counter').forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-count');
            const count = +counter.innerText;
            const speed = 50;
            const increment = Math.ceil(target / speed);

            if (count < target) {
                counter.innerText = count + increment;
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target.toLocaleString();
            }
        };
        updateCount();
    });
</script>
@endsection
