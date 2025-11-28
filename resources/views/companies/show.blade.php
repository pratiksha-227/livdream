@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-1 text-primary">View Company</h3>
        <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-primary" id="saveCompany"><i class="fas fa-pencil-alt"></i> Edit Company</a>
    </div>

    <form class="needs-validation" novalidate>
        <div class="row g-4">
            <!-- Company Details -->
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 text-primary">Company Details</h5>
                    </div>
                    <div class="card-body">
                        @foreach([
                            ['label' => 'Company Name', 'name' => 'name'],
                            ['label' => 'Company Address', 'name' => 'address'],
                            ['label' => 'GST', 'name' => 'gst'],
                            ['label' => 'City', 'name' => 'city'],
                            ['label' => 'Pincode', 'name' => 'pincode']
                        ] as $field)
                            <div class="mb-3">
                                <label class="form-label fw-bold">{{ $field['label'] }}</label>
                                <div class="form-control-plaintext">
                                    {{ $company[$field['name']] ?? 'N/A' }}
                                </div>
                            </div>
                        @endforeach

                        <div class="mb-3">
                            <label class="form-label fw-bold">Company Type</label>
                            <div class="form-control-plaintext">
                                {{ $company->type ?? 'N/A' }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Our Relation</label>
                            <div class="form-control-plaintext">
                                @foreach($relations as $id => $name)
                                    @if($company->relation_id == $id)
                                        {{ $name }}
                                        @break
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Product Categories</label>
                            <div class="form-control-plaintext">
                                @if(!empty($selectedCategories))
                                    {{ implode(', ', $selectedCategories) }}
                                @else
                                    <span class="text-muted">No categories selected</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Zone</label>
                            <div class="form-control-plaintext">
                                @foreach($zones as $id => $name)
                                    @if($company->zone == $id)
                                        {{ $name }}
                                        @break
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <!-- Godown Details -->
                        <div class="mt-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 text-primary fw-bold">Godown Details</h6>
                            </div>
                            <div id="godownContainer">
                                @forelse($company->godowns as $godown)
                                    <div class="godown-item border rounded p-3 mb-3">
                                        <div class="mb-2">
                                            <label class="form-label fw-bold">Address</label>
                                            <div class="form-control-plaintext">
                                                {{ $godown->address ?? 'N/A' }}
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label fw-bold">City</label>
                                            <div class="form-control-plaintext">
                                                {{ $godown->city ?? 'N/A' }}
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label fw-bold">Pincode</label>
                                            <div class="form-control-plaintext">
                                                {{ $godown->pincode ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-muted text-center py-3">
                                        <i class="fas fa-warehouse fa-2x mb-2"></i>
                                        <p>No godown details available</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Person Details -->
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 text-primary">Contact Person Details</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $contacts = [
                                'sales_executive' => ['label' => 'Sales Executive', 'data' => $salesExecutive],
                                'channel_partner' => ['label' => 'Channel Partner', 'data' => $channelPartner],
                                'sales_rep' => ['label' => 'Sales Representative', 'data' => $salesRep],
                                'dealer' => ['label' => 'Dealer', 'data' => $dealer],
                                'distributor' => ['label' => 'Distributor', 'data' => $distributor],
                            ];
                        @endphp

                        @foreach($contacts as $role => $info)
                            <div class="mb-4">
                                <h6 class="text-primary mb-3 fw-bold">{{ $info['label'] }}</h6>
                                
                                @if($info['data'])
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Name</label>
                                        <div class="form-control-plaintext">
                                            {{ $info['data']->name ?? 'N/A' }}
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Mobile Number</label>
                                        <div class="form-control-plaintext">
                                            @php
                                                $phones = is_array($info['data']->phone) 
                                                    ? $info['data']->phone 
                                                    : json_decode($info['data']->phone, true);
                                            @endphp
                                            @if($phones && is_array($phones))
                                                {{ implode(', ', array_filter($phones)) }}
                                            @else
                                                {{ $info['data']->phone ?? 'N/A' }}
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Email</label>
                                        <div class="form-control-plaintext">
                                            {{ $info['data']->email ?? 'N/A' }}
                                        </div>
                                    </div>
                                @else
                                    <div class="text-muted text-center py-3">
                                        <i class="fas fa-user fa-2x mb-2"></i>
                                        <p>No {{ $info['label'] }} details available</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const mainContent = document.getElementById('mainContent');
    const saveBtn = document.getElementById('saveCompany');
    const scrollThreshold = 100;

    if (mainContent && saveBtn) {
        mainContent.addEventListener('scroll', () => {
            if (mainContent.scrollTop > scrollThreshold) {
                saveBtn.classList.add('fixed-save-btn');
            } else {
                saveBtn.classList.remove('fixed-save-btn');
            }
        });
    }
});
</script>

<style>
.form-control-plaintext {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 0.375rem 0.75rem;
    min-height: 38px;
    display: flex;
    align-items: center;
}

.godown-item {
    background-color: #f8f9fa;
    border-color: #dee2e6 !important;
}

.text-muted {
    color: #6c757d !important;
}

.fw-bold {
    font-weight: 600 !important;
}
</style>

@endsection
