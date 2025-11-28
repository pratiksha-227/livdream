@extends($layout)

@section('content')
<style>
    .payment-terms-container {
        background: transparent;
        min-height: 100vh;
        padding: 2rem 0;
    }
    
    .payment-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        max-width: 700px;
        margin: 0 auto;
        overflow: hidden;
    }
    
    .payment-header {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        padding: 2rem;
        text-align: center;
        margin: -1px -1px 0 -1px;
    }
    
    .payment-header h2 {
        margin: 0;
        font-weight: 600;
        font-size: 1.8rem;
    }
    
    .payment-header p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
        font-size: 1rem;
    }
    
    .payment-body {
        padding: 2rem;
        width: 100%;
        
    }
    
    .payment-section {
        margin-bottom: 2rem;
        width: 100%;
       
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
    
    .form-floating textarea {
        height: 8rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
        padding: 1rem;
        resize: vertical;
        width: 100%;
    }
    
    .form-floating textarea:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25);
        background: white;
        outline: none;
    }
    
    .form-floating label {
        color: #4a5568;
        font-weight: 500;
        padding-left: 1rem;
        padding-top: 1rem;
        position: absolute;
        top: 0;
        left: 0;
        pointer-events: none;
        transition: all 0.3s ease;
    }
    
    .form-floating textarea:focus + label,
    .form-floating textarea:not(:placeholder-shown) + label {
        transform: translateY(-0.5rem) scale(0.85);
        color: #4facfe;
    }
    
    .form-floating .required {
        color: #e53e3e;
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
        min-width: 120px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        height: 44px;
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
    
    @media (max-width: 768px) {
        .payment-terms-container {
            padding: 1rem 0;
        }
        
        .payment-body {
            padding: 1.5rem;
        }
        
        .payment-header {
            padding: 1.5rem;
        }
        
        .payment-header h2 {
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
    }
</style>

<div class="payment-terms-container">
    <div class="container">
        <div class="payment-card">
            <div class="payment-header">
                <h2><i class="fas fa-credit-card"></i> Payment Terms</h2>
                <p>Define your payment schedule and terms</p>
            </div>
            
            <div class="payment-body">
                <div class="payment-section">
                    <div class="section-title">
                        <i class="fas fa-file-contract"></i>
                        Payment Description
                    </div>
                    
                    <div class="form-floating">
                        <textarea id="payment-description" name="payment-description" class="form-control" rows="20" placeholder="Describe Payment Schedule"></textarea>
                        <label for="payment-description">Payment Schedule & Terms </label>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="btn-group-custom">
                    <a href="{{ route('quotations.quatations_summary', ['quotation_id' => $quotation->id]) }}" class="btn-custom btn-secondary-custom">
                        <i class="fas fa-arrow-left"></i>
                        Back
                    </a>
                    <a id="nextToPayment" href="{{ route('quotations.advanced_payment', ['quotation_id' => $quotation->id]) }}" class="btn-custom btn-primary-custom">
                        <i class="fas fa-arrow-right"></i>
                        Next
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@endsection