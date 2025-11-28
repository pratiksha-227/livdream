<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;
use App\Models\Quotation;

class UpdateExistingPaymentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all payments that don't have total_amount or remaining_amount set
        $payments = Payment::whereNull('total_amount')
            ->orWhereNull('remaining_amount')
            ->get();

        foreach ($payments as $payment) {
            $quotation = $payment->quotation;
            
            if ($quotation) {
                // Calculate total paid up to this payment
                $previousPayments = Payment::where('quotation_id', $quotation->id)
                    ->where('id', '<', $payment->id)
                    ->sum('amount');
                
                $totalPaidUpToThisPayment = $previousPayments + $payment->amount;
                $remainingAmount = $quotation->total_amount - $totalPaidUpToThisPayment;
                
                // Update the payment with calculated values
                $payment->update([
                    'total_amount' => $quotation->total_amount,
                    'remaining_amount' => max(0, $remainingAmount)
                ]);
            }
        }
        
        $this->command->info('Updated ' . $payments->count() . ' existing payments with total_amount and remaining_amount.');
    }
} 