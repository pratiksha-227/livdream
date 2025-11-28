@extends($layout)

@section('styles')

<style>
    /* Apply consistent color scheme and modern styling */
    .advance-payment-container {
        background: transparent;
        min-height: 100vh;
        padding: 2rem 0;
    }
    
    .payment-header {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        padding: 2rem;
        text-align: center;
        margin: -1px -1px 0 -1px;
        border-radius: 20px 20px 0 0;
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
    
    .advance-payment-container h2 {
        color: #2d3748;
        font-weight: 600;
        font-size: 1.8rem;
        margin-bottom: 2rem;
    }
    
    .payment {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 0 0 20px 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border: none;
        border-radius: 20px;
    }
    
    .option-label {
        color: #4a5568;
        font-weight: 600;
        font-size: 1rem;
    }
    
    .input {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
    }
    
    .input:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25);
        background: white;
        outline: none;
    }
    
    .total-amt-input {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        font-weight: 700;
        font-size: 1.2rem;
        text-align: center;
    }
    
    .previous-payments-container {
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    
    .previous-payments-container .option-label {
        color: #2d3748 !important;
        font-weight: 600;
    }
    
    .remaining-amt-container {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
        border: none !important;
        border-radius: 12px !important;
        color: white;
        box-shadow: 0 4px 12px rgba(79, 172, 254, 0.3);
    }
    
    .remaining-amt-container .option-label {
        color: rgba(255, 255, 255, 0.9) !important;
        font-weight: 600;
    }
    
    #remaining_after_payment {
        background: rgba(255, 255, 255, 0.2) !important;
        border: 1px solid rgba(255, 255, 255, 0.3) !important;
        color: white !important;
        font-weight: 700;
        font-size: 1.1rem;
        text-align: center;
    }
    
    .payment-option {
        border: 2px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 1rem !important;
        transition: all 0.3s ease;
        background: white;
        cursor: pointer;
    }
    
    .payment-option:hover {
        border-color: #4facfe !important;
        box-shadow: 0 4px 12px rgba(79, 172, 254, 0.1);
    }
    
    .payment-option input[type="radio"]:checked + span {
        color: #4facfe;
        font-weight: 600;
    }
    
    .payment-option input[type="radio"] {
        accent-color: #4facfe;
    }
    
    .btn-confirm {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(79, 172, 254, 0.3);
        padding: 0.875rem 2rem;
        min-width: 150px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        height: 48px;
        cursor: pointer;
        font-size: 1rem;
    }
    
    .btn-confirm:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(79, 172, 254, 0.4);
        color: white;
    }
    
    .btn-outline-secondary {
        background: #f7fafc;
        color: #4a5568;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        padding: 0.875rem 2rem;
        min-width: 150px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        height: 48px;
        font-size: 1rem;
    }
    
    .btn-outline-secondary:hover {
        background: #edf2f7;
        border-color: #cbd5e0;
        transform: translateY(-2px);
        color: #2d3748;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .footer-options-container {
        display: flex;
        justify-content: space-around;
        margin-top: 2rem;
        flex-wrap: wrap;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }
    
    textarea {
        border: 2px solid #e2e8f0 !important;
        border-radius: 12px !important;
        font-size: 1rem !important;
        transition: all 0.3s ease !important;
        background: rgba(255, 255, 255, 0.8) !important;
        resize: vertical !important;
    }
    
    textarea:focus {
        border-color: #4facfe !important;
        box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25) !important;
        background: white !important;
        outline: none !important;
    }
    
    select {
        border: 2px solid #e2e8f0 !important;
        border-radius: 12px !important;
        font-size: 1rem !important;
        transition: all 0.3s ease !important;
        background: rgba(255, 255, 255, 0.8) !important;
    }
    
    select:focus {
        border-color: #4facfe !important;
        box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25) !important;
        background: white !important;
        outline: none !important;
    }
    
    /* Modal styling */
    #confirmationModal {
        background-color: rgba(0,0,0,0.5);
    }
    
    #confirmationModal > div {
        background: white !important;
        border-radius: 20px !important;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
        border: none !important;
    }
    
    #confirmationModal h3 {
        color: #2d3748 !important;
        font-weight: 600 !important;
    }
    
    #confirmationModal button {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
        color: white !important;
        border: none !important;
        border-radius: 12px !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
    }
    
    #confirmationModal button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(79, 172, 254, 0.4);
    }
    
    @media (max-width: 768px) {
        .advance-payment-container {
            padding: 1rem 0;
        }
        
        .advance-payment-container h2 {
            font-size: 1.5rem;
        }
        
        .payment {
            width: 90% !important;
        }
    }
</style>
@endsection

@section('content')

<div class="advance-payment-container d-flex flex-column align-items-center" >
  <div class="payment-header">
    <h2><i class="fas fa-credit-card"></i> Advance Payment</h2>
    <p>Process your payment for the quotation</p>
  </div>

  <div class="card w-50 p-20 payment" >
    
    <div class="total-amt-container d-flex flex-column" style="margin-bottom: 20px;">
      <label class="option-label mb-2" style="text-align:left">Total Amount</label>
      <input type="text" class="input total-amt-input p-8 w-100" value="₹{{ number_format($quotation->total_amount, 2) }}" readonly style="padding: 8px; width: 100%; background-color: #f5f5f5;">
    </div>

    <!-- Previous Payments Summary -->
    @php
        $totalPaid = $quotation->payments->sum('amount');
        $remainingAmount = $quotation->total_amount - $totalPaid;
    @endphp
    
    @if($totalPaid > 0)
    <div class="previous-payments-container d-flex flex-column" style="margin-bottom: 20px; padding: 15px; background-color: #f8f9fa; border-radius: 8px; border: 1px solid #dee2e6;">
      <label class="option-label mb-2" style="text-align:left; font-weight: bold; color: #495057;">Previous Payments</label>
      <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
        <span>Total Paid:</span>
        <span style="font-weight: bold; color: #28a745;">₹{{ number_format($totalPaid, 2) }}</span>
      </div>
      <div style="display: flex; justify-content: space-between;">
        <span>Remaining Amount:</span>
        <span style="font-weight: bold; color: #dc3545;">₹{{ number_format($remainingAmount, 2) }}</span>
      </div>
    </div>
    @endif

    <div class="amt-input-container d-flex flex-column" style="margin-bottom: 20px;">
      <label for="amount" class="option-label mb-2" style="text-align:left">Payment Amount</label>
      <input type="number" id="amount" class="input amt-input p-8 w-100" placeholder="0.00" step="0.01" min="0.01" max="{{ $remainingAmount }}" style="padding: 8px; width: 100%;">
    </div>

    <!-- Remaining Amount Display -->
    <div class="remaining-amt-container d-flex flex-column" style="margin-bottom: 20px; padding: 15px; background-color: #e7f3ff; border-radius: 8px; border: 1px solid #b3d9ff;">
      <label class="option-label mb-2" style="text-align:left; font-weight: bold; color: #0056b3;">Remaining After This Payment</label>
      <input type="text" id="remaining_after_payment" class="input p-8 w-100" value="₹{{ number_format($remainingAmount, 2) }}" readonly style="padding: 8px; width: 100%; background-color: #ffffff; border: 1px solid #b3d9ff; color: #0056b3; font-weight: bold;">
    </div>

    <div class="payment-type-container d-flex flex-column" style="margin-bottom: 20px;">
      <label class="option-label mb-2" style="text-align:left">Payment Type</label>
      <select id="payment_type" class="input p-8 w-100" style="padding: 8px; width: 100%;">
        <option value="advance">Advance</option>
        <option value="partial">Partial</option>
        <option value="full">Full</option>
      </select>
    </div>

    <div class="payment-options d-flex flex-column">
      <div class="d-flex" style="display: flex; justify-content: space-between; margin-bottom: 10px;">
        <label class="payment-option">
          <input type="radio" name="payment_description" value="Cash" class="input">
          <span>Cash</span>
        </label>
        <label class="payment-option">
          <input type="radio" name="payment_description" value="Cheque" class="input">
          <span>Cheque</span>
        </label>
      </div>
      <div class="d-flex" style="display: flex; justify-content: space-between;">
        <label class="payment-option">
          <input type="radio" name="payment_description" value="IMPS/RTGS/NEFT" class="input">
          <span>IMPS/RTGS/NEFT</span>
        </label>
        <label class="payment-option">
          <input type="radio" name="payment_description" value="UPI" class="input">
          <span>UPI</span>
        </label>
      </div>
    </div>

    <div class="remark-container" style="margin-top: 20px;">
      <label for="remark" class="option-label" style="font-weight: bold; margin-bottom: 5px; text-align: left; display: block;">Remark</label>
      <textarea id="remark" placeholder="Remark" style="width: 100%; padding: 8px;"></textarea>
    </div>
    <input type="hidden" id="quotation_id" value="{{ $quotation->id }}">
    <input type="hidden" id="total_amount" value="{{ $quotation->total_amount }}">
    <input type="hidden" id="total_paid" value="{{ $totalPaid }}">
  </div>

  <div class="footer-options-container">
    <a href="{{ route('quotations.payment_terms') }}" class="btn-outline-secondary">
      <i class="fas fa-arrow-left"></i>
      Back
    </a>
    <button class="btn-confirm" id="confirmBtn">
      <i class="fas fa-credit-card"></i>
      Pay
    </button>
  </div>
</div>

<div id="confirmationModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000;">
  <div style="background: #fff; padding: 20px; border-radius: 12px; text-align: center; width: 400px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
    <img src="img\Screenshot 2025-04-05 161843.png" alt="" style="width:30%;height:30%">
    <h3 style="margin-bottom: 10px; font-size: 20px; font-weight: bold;">Payment Successful</h3>
    <p id="paymentMessage" style="margin-bottom: 20px; font-size: 14px;">Your payment has been processed successfully.</p>
    <button onclick="closeModal()" style="padding: 10px 20px; background-color: #4EE6B1; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">Done</button>
  </div>
</div>

<script>
            console.log('Advanced payment page loaded successfully');
            console.log('Quotation ID:', '{{ $quotation->id }}');
            console.log('Total Amount:', '{{ $quotation->total_amount }}');
            
            document.querySelectorAll(".payment-option input").forEach((input) => {
                input.addEventListener("change", function () {
                    document.querySelectorAll(".payment-option").forEach(opt => {
                        opt.style.border = "1px solid #ccc";
                    });

                    this.closest(".payment-option").style.border = "1px solid #007bff";
                });
            });

            // Calculate remaining amount when payment amount changes
            document.getElementById("amount").addEventListener("input", function() {
                calculateRemainingAmount();
            });

            // Calculate remaining amount when payment type changes
            document.getElementById("payment_type").addEventListener("change", function() {
                calculateRemainingAmount();
            });

            function calculateRemainingAmount() {
                const totalAmount = parseFloat(document.getElementById("total_amount").value);
                const totalPaid = parseFloat(document.getElementById("total_paid").value);
                const paymentAmount = parseFloat(document.getElementById("amount").value) || 0;
                const paymentType = document.getElementById("payment_type").value;
                
                let remainingAmount = totalAmount - totalPaid - paymentAmount;
                
                // Ensure remaining amount doesn't go below 0
                if (remainingAmount < 0) {
                    remainingAmount = 0;
                }
                
                document.getElementById("remaining_after_payment").value = "₹" + remainingAmount.toFixed(2);
                
                // Update payment type based on amount
                if (paymentAmount >= (totalAmount - totalPaid)) {
                    document.getElementById("payment_type").value = "full";
                } else if (paymentAmount > 0) {
                    document.getElementById("payment_type").value = "partial";
                }
            }

            document.getElementById("confirmBtn").addEventListener("click", function () {
                
                const amount = parseFloat(document.getElementById("amount").value);
                const paymentDescription = document.querySelector('input[name="payment_description"]:checked');
                const remark = document.getElementById("remark").value;
                const quotationId = document.getElementById("quotation_id").value;
                const paymentType = document.getElementById("payment_type").value;
                const totalAmount = parseFloat(document.getElementById("total_amount").value);
                const totalPaid = parseFloat(document.getElementById("total_paid").value);
                const remainingAmount = totalAmount - totalPaid - amount;

                // Validation
                if (!amount || amount <= 0) {
                    alert('Please enter a valid payment amount.');
                    return;
                }

                if (!paymentDescription) {
                    alert('Please select a payment method.');
                    return;
                }

                if (amount > (totalAmount - totalPaid)) {
                    alert('Payment amount cannot exceed the remaining amount.');
                    return;
                }

                
                fetch('{{ route('payments.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        quotation_id: quotationId,
                        amount: amount,
                        payment_type: paymentType,
                        payment_description: paymentDescription.value,
                        remark: remark
                    })
                })
                .then(response => {
                    console.log('Response received:', response);
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.success) {
                        // Update payment message based on server response
                        let message = 'Your payment has been processed successfully.';
                        
                        if (data.is_fully_paid) {
                            message = 'Payment completed! The quotation is now fully paid.';
                        } else if (data.payment_type === 'advance') {
                            message = `Advance payment of ₹${amount.toFixed(2)} received. Remaining amount: ₹${data.remaining_amount.toFixed(2)}`;
                        } else if (data.payment_type === 'partial') {
                            message = `Partial payment of ₹${amount.toFixed(2)} received. Remaining amount: ₹${data.remaining_amount.toFixed(2)}`;
                        } else if (data.payment_type === 'full') {
                            message = 'Full payment completed! The quotation is now fully paid.';
                        }
                        
                        document.getElementById("paymentMessage").textContent = message;
                        document.getElementById("confirmationModal").style.display = "flex";
                    } else {
                        console.log(data);
                        alert(data.message || 'Payment failed!');
                    }
                })
                .catch((error) => {
                    console.error('Fetch error:', error);
                    alert('Payment failed! Error: ' + error.message);
                });
            });

            function closeModal() {
                document.getElementById("confirmationModal").style.display = "none";
                
                // Redirect based on user type
                @php
                    // Check authentication guards and user types
                    $webUser = auth()->guard('web')->user();
                    $clientUser = auth()->guard('client')->user();
                    
                    $redirectRoute = '';
                    $userTypeName = '';
                    
                    if ($webUser && isset($webUser->usertype)) {
                        if ($webUser->usertype == 1) {
                            // Admin: redirect to homepage
                            $redirectRoute = route('dashboard');
                            $userTypeName = 'Admin';
                        } elseif ($webUser->usertype == 2) {
                            // Employee: redirect to create quotation page
                            $redirectRoute = route('quotations.create_quotation');
                            $userTypeName = 'Employee';
                        } elseif ($webUser->usertype == 3) {
                            // Customer: redirect to customer dashboard after payment completion
                            $redirectRoute = route('customer.dashboard') . '?payment=success';
                            $userTypeName = 'Customer';
                        }
                    } elseif ($clientUser) {
                        // Client user: redirect to customer dashboard after payment completion
                        $redirectRoute = route('customer.dashboard') . '?payment=success';
                        $userTypeName = 'Client';
                    } else {
                        // Fallback to dashboard
                        $redirectRoute = route('dashboard');
                        $userTypeName = 'Unknown';
                    }
                @endphp
                
                
                // Add a small delay to ensure console logs are visible
                setTimeout(() => {
                    window.location.href = "{{ $redirectRoute }}";
                }, 100);
            }

    </script>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@endsection