@extends($layout)

@section('content')
<style>
    .client-details-container {
        background: transparent;
        min-height: 100vh;
        padding: 2rem 0;
    }
    
    .form-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        max-width: 700px;
        margin: 0 auto;
        overflow: hidden;
    }
    
    .form-header {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        padding: 2rem;
        text-align: center;
        margin: -1px -1px 0 -1px;
    }
    
    .form-header h2 {
        margin: 0;
        font-weight: 600;
        font-size: 1.8rem;
    }
    
    .form-header p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
        font-size: 1rem;
    }
    
    .form-body {
        padding: 2rem;
    }
    
    .form-section {
        margin-bottom: 2rem;
    }
    
    .section-title {
        color: #2d3748;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .section-title i {
        color: #4facfe;
    }
    
    .form-floating {
        position: relative;
        margin-bottom: 1.5rem;
    }
    
    .form-floating input,
    .form-floating select {
        height: 3.5rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
    }
    
    .form-floating input:focus,
    .form-floating select:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25);
        background: white;
    }
    
    .form-floating label {
        color: #4a5568;
        font-weight: 500;
        padding-left: 1rem;
        padding-top: 1rem;
    }
    
    .form-floating .required {
        color: #e53e3e;
    }
    
    .row-cols-md-2 > * {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }
    
    .btn-group-custom {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
        flex-wrap: wrap;
    }
    
    .btn-custom {
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        border: none;
        min-width: 150px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .btn-primary-custom {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }
    
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(79, 172, 254, 0.3);
        color: white;
    }
    
    .btn-secondary-custom {
        background: #f7fafc;
        color: #4a5568;
        border: 2px solid #e2e8f0;
    }
    
    .btn-secondary-custom:hover {
        background: #edf2f7;
        border-color: #cbd5e0;
        transform: translateY(-2px);
        color: #2d3748;
    }
    
    .address-select {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        border-radius: 12px;
        padding: 1rem;
    }
    
    .address-select option {
        background: white;
        color: #2d3748;
    }
    
    .progress-indicator {
        display: flex;
        justify-content: center;
        margin-bottom: 2rem;
    }
    
    .progress-step {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 1rem;
        font-weight: 600;
        color: #a0aec0;
        position: relative;
    }
    
    .progress-step.active {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }
    
    .progress-step::after {
        content: '';
        position: absolute;
        left: 100%;
        top: 50%;
        transform: translateY(-50%);
        width: 2rem;
        height: 2px;
        background: #e2e8f0;
    }
    
    .progress-step:last-child::after {
        display: none;
    }
    
    @media (max-width: 768px) {
        .client-details-container {
            padding: 1rem 0;
        }
        
        .form-body {
            padding: 1.5rem;
        }
        
        .form-header {
            padding: 1.5rem;
        }
        
        .form-header h2 {
            font-size: 1.5rem;
        }
        
        .btn-group-custom {
            flex-direction: column;
            align-items: center;
        }
        
        .btn-custom {
            width: 100%;
            max-width: 250px;
        }
        
        .progress-step {
            width: 35px;
            height: 35px;
            margin: 0 0.5rem;
        }
        
        .progress-step::after {
            width: 1rem;
        }
    }
</style>

<div class="client-details-container">
    <div class="container">
        <!-- Progress Indicator -->
        <!-- <div class="progress-indicator">
            <div class="progress-step active">1</div>
            <div class="progress-step active">2</div>
            <div class="progress-step">3</div>
        </div> -->
        
        <div class="form-card">
            <div class="form-header">
                <h2><i class="fas fa-user-edit"></i> Client Details</h2>
                <p>Please provide your contact and delivery information</p>
            </div>
            
            <div class="form-body">
                <form action="{{ route('quotations.save_client', $quotation->id) }}" method="POST">
                    @csrf
                    
                    <!-- Personal Information Section -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-user"></i>
                            Personal Information
                        </div>
                        
                        <div class="form-floating">
                <input type="text" id="fullName" name="fullName" class="form-control" placeholder="Enter your full name" required value="{{ old('fullName', isset($client) && $client ? $client->name : (auth('client')->check() ? auth('client')->user()->name : (auth()->check() ? (optional(auth()->user()->customer)->name ?? auth()->user()->username ?? auth()->user()->name ?? '') : '')) ) }}">
                            <label for="fullName">Full Name <span class="required">*</span></label>
            </div>

                        <div class="row row-cols-1 row-cols-md-2">
                            <div class="col">
                                <div class="form-floating">
                                    <input type="tel" id="phonenumber" name="phonenumber" class="form-control" placeholder="Enter Phone Number" required value="{{ old('phonenumber', isset($client) ? $client->phone : (auth('client')->check() ? auth('client')->user()->phone : (auth()->check() ? (auth()->user()->phone ?? '') : ''))) }}">
                                    <label for="phonenumber">Phone Number <span class="required">*</span></label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-floating">
                                    <input type="tel" id="whatsappnumber" name="whatsappnumber" class="form-control" placeholder="Enter WhatsApp Number" required value="{{ old('whatsappnumber', isset($client) ? $client->whatsapp_number : (auth('client')->check() ? auth('client')->user()->phone : (auth()->check() ? (auth()->user()->phone ?? '') : ''))) }}">
                                    <label for="whatsappnumber">WhatsApp Number <span class="required">*</span></label>
                                </div>
            </div>
            </div>

                        <div class="form-floating">
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter Email Address" value="{{ old('email', isset($client) ? $client->email : (auth('client')->check() ? auth('client')->user()->email : (auth()->check() ? (auth()->user()->email ?? '') : ''))) }}">
                            <label for="email">Email Address</label>
                        </div>
                    </div>
                    
                    <!-- Address Information Section -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-map-marker-alt"></i>
                            Delivery Address
            </div>

            @if(isset($addresses) && $addresses->count())
                        <div class="form-floating">
                            <select id="address_id" name="address_id" class="form-control address-select">
                    <option value="">-- Enter a new address --</option>
                    @foreach($addresses as $addr)
                        <option value="{{ $addr->id }}">{{ $addr->label ?? 'Address' }} - {{ $addr->address_line1 }}, {{ $addr->city }} {{ $addr->zip }}</option>
                    @endforeach
                </select>
                            <label for="address_id">Saved Addresses</label>
            </div>
            @endif

                        <div class="form-floating">
                <input type="text" id="address" name="address" class="form-control" placeholder="Enter Delivery Address" value="{{ old('address', isset($client) ? $client->address : '') }}">
                            <label for="address">Delivery Address <span class="required">*</span></label>
            </div>

                        <div class="row row-cols-1 row-cols-md-2">
                            <div class="col">
                                <div class="form-floating">
                                    <input type="text" id="city" name="city" class="form-control" placeholder="Enter City" value="{{ old('city', isset($client) ? $client->city : '') }}">
                                    <label for="city">City <span class="required">*</span></label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-floating">
                                    <input type="text" id="pincode" name="pincode" class="form-control" placeholder="Enter Pincode" value="{{ old('pincode', isset($client) ? $client->zip : '') }}">
                                    <label for="pincode">Pincode <span class="required">*</span></label>
                                </div>
                            </div>
                        </div>
                </div>

                    <!-- Business Information Section -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="fas fa-building"></i>
                            Business Information (Optional)
                </div>
                
                        <div class="form-floating">
                            <input type="text" id="company" name="company" class="form-control" placeholder="Enter Company Name" value="{{ old('company', isset($client) ? $client->company_name : '') }}">
                            <label for="company">Company Name</label>
            </div>

                        <div class="form-floating">
                            <input type="text" id="gst" name="gst" class="form-control" placeholder="Enter GST Number" value="{{ old('gst', isset($client) ? $client->gst_number : '') }}">
                            <label for="gst">GST Number</label>
                        </div>
            </div>

                    <!-- Action Buttons -->
                    <div class="btn-group-custom">
                        <button type="submit" class="btn-custom btn-primary-custom">
                            <i class="fas fa-save"></i>
                            Next & Save
                        </button>
                        <a href="{{ route('quotations.product_cart') }}" class="btn-custom btn-secondary-custom">
                            <i class="fas fa-arrow-left"></i>
                            Back to Cart
                        </a>
                    </div>
                </form>
            </div>
            </div>
    </div>

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" style="margin-top: 2rem; border-radius: 12px; border: none; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <i class="fas fa-info-circle"></i>
        {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="color: white;"></button>
        </div>
        @endif
    </div>

@if(session('just_confirmed_ids') && count(session('just_confirmed_ids')) > 1)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.querySelector('form'); // Assumes your main form is the first <form> on the page
        form.action = "{{ route('quotations.save_assign_client_bulk') }}";
        // Remove any previous hidden quotation_ids
        form.querySelectorAll('input[name="quotation_ids[]"]').forEach(e => e.remove());
        // Add hidden inputs for all confirmed quotation IDs
        @foreach(session('just_confirmed_ids') as $qid)
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'quotation_ids[]';
            input.value = "{{ $qid }}";
            form.appendChild(input);
        @endforeach
    });
</script>
@endif

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Additional JavaScript for enhanced UX -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add floating label animation
            const formInputs = document.querySelectorAll('.form-floating input, .form-floating select');
            
            formInputs.forEach(input => {
                // Check if input has value on load
                if (input.value) {
                    input.classList.add('has-value');
                }
                
                // Add class on focus/blur
                input.addEventListener('focus', function() {
                    this.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    this.classList.remove('focused');
                    if (this.value) {
                        this.classList.add('has-value');
                    } else {
                        this.classList.remove('has-value');
                    }
                });
                
                // Handle input changes
                input.addEventListener('input', function() {
                    if (this.value) {
                        this.classList.add('has-value');
                    } else {
                        this.classList.remove('has-value');
                    }
                });
            });
            
            // Address selection logic
            const addressSelect = document.getElementById('address_id');
            const addressInput = document.getElementById('address');
            const cityInput = document.getElementById('city');
            const pincodeInput = document.getElementById('pincode');
            
            if (addressSelect && addressInput) {
                addressSelect.addEventListener('change', function() {
                    if (this.value) {
                        // If an address is selected, you might want to auto-fill other fields
                        // This would require additional backend logic to get address details
                        addressInput.disabled = true;
                        cityInput.disabled = true;
                        pincodeInput.disabled = true;
                    } else {
                        addressInput.disabled = false;
                        cityInput.disabled = false;
                        pincodeInput.disabled = false;
                    }
                });
            }
            
            // Form validation enhancement
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const requiredFields = form.querySelectorAll('input[required], select[required]');
                    let isValid = true;
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            isValid = false;
                            field.classList.add('is-invalid');
                        } else {
                            field.classList.remove('is-invalid');
                        }
                    });
                    
                    if (!isValid) {
                        e.preventDefault();
                        // Show error message
                        const errorMsg = document.createElement('div');
                        errorMsg.className = 'alert alert-danger mt-3';
                        errorMsg.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Please fill in all required fields.';
                        
                        // Remove existing error messages
                        const existingErrors = form.querySelectorAll('.alert-danger');
                        existingErrors.forEach(error => error.remove());
                        
                        form.appendChild(errorMsg);
                        
                        // Scroll to first invalid field
                        const firstInvalid = form.querySelector('.is-invalid');
                        if (firstInvalid) {
                            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            firstInvalid.focus();
                        }
                    }
                });
            }
        });
    </script>

@endsection
