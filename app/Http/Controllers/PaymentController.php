<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Quotation;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'quotation_id' => 'required|exists:quotations,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_type' => 'required|string',
            'payment_description' => 'required|string',
            'remark' => 'nullable|string',
        ]);

        // Get the quotation
        $quotation = Quotation::findOrFail($request->quotation_id);
        
        // Calculate total paid amount including this payment
        $totalPaid = $quotation->payments->sum('amount') + $request->amount;
        $remainingAmount = $quotation->total_amount - $totalPaid;
        
        // Validate that payment doesn't exceed total amount
        if ($totalPaid > $quotation->total_amount) {
            return response()->json([
                'success' => false, 
                'message' => 'Payment amount exceeds the total quotation amount.'
            ], 400);
        }

        // Create the payment with new fields
        $payment = Payment::create([
            'quotation_id' => $request->quotation_id,
            'total_amount' => $quotation->total_amount,
            'amount' => $request->amount,
            'remaining_amount' => max(0, $remainingAmount),
            'payment_type' => $request->payment_type,
            'payment_description' => $request->payment_description,
            'remark' => $request->remark,
        ]);

        // Check if quotation is now fully paid
        $isFullyPaid = $remainingAmount <= 0;
        
        // Update quotation status if fully paid
        if ($isFullyPaid && $quotation->status !== 'paid') {
            $quotation->update(['status' => 'paid']);
        }

        return response()->json([
            'success' => true, 
            'payment_id' => $payment->id,
            'total_paid' => $totalPaid,
            'remaining_amount' => max(0, $remainingAmount),
            'is_fully_paid' => $isFullyPaid,
            'payment_type' => $request->payment_type
        ]);
    }
}
