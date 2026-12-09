<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\SalesInvoice;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PaymentService
{
    public function allocateToInvoice(Payment $payment, SalesInvoice $invoice, string $amount): PaymentAllocation
    {
        return DB::transaction(function () use ($payment, $invoice, $amount) {
            $payment = Payment::where('id', $payment->id)->lockForUpdate()->firstOrFail();
            $invoice = SalesInvoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();

            if (bccomp($amount, '0.00', 2) <= 0) {
                throw new RuntimeException('Allocation amount must be positive.');
            }

            if (bccomp($amount, (string) $payment->unallocated_amount, 2) > 0) {
                throw new RuntimeException('Cannot allocate more than available payment balance.');
            }

            $invoiceBalance = bcsub((string) $invoice->grand_total, (string) $invoice->paid_amount, 2);
            if (bccomp($amount, $invoiceBalance, 2) > 0) {
                throw new RuntimeException('Cannot allocate more than invoice outstanding balance.');
            }

            $allocation = PaymentAllocation::create([
                'payment_id' => $payment->id,
                'allocatable_type' => SalesInvoice::class,
                'allocatable_id' => $invoice->id,
                'amount' => $amount,
            ]);

            $payment->update([
                'allocated_amount' => bcadd((string) $payment->allocated_amount, $amount, 2),
                'unallocated_amount' => bcsub((string) $payment->unallocated_amount, $amount, 2),
            ]);

            $newPaid = bcadd((string) $invoice->paid_amount, $amount, 2);
            $newStatus = bccomp($newPaid, (string) $invoice->grand_total, 2) >= 0 ? 'paid' : 'partial';

            $invoice->update([
                'paid_amount' => $newPaid,
                'payment_status' => $newStatus,
            ]);

            return $allocation;
        });
    }
}
