<?php

namespace App\Services\Jar;

use App\Models\JarDeposit;
use App\Models\JarDepositTransaction;
use App\Models\JarMovement;
use Illuminate\Support\Facades\DB;

class JarService
{
    public function recordMovement(
        int $organizationId,
        int $customerId,
        int $productId,
        string $movementType,
        int $quantity,
        string $date,
        ?int $userId = null
    ): JarMovement {
        return JarMovement::create([
            'organization_id' => $organizationId,
            'customer_id' => $customerId,
            'product_id' => $productId,
            'movement_type' => $movementType,
            'quantity' => $quantity,
            'movement_date' => $date,
            'created_by' => $userId,
        ]);
    }

    public function getPendingJars(int $organizationId, int $customerId): int
    {
        $delivered = (int) JarMovement::where('organization_id', $organizationId)
            ->where('customer_id', $customerId)
            ->where('movement_type', 'delivered')
            ->sum('quantity');

        $returned = (int) JarMovement::where('organization_id', $organizationId)
            ->where('customer_id', $customerId)
            ->where('movement_type', 'returned')
            ->sum('quantity');

        return $delivered - $returned;
    }

    public function recordDeposit(
        int $organizationId,
        int $customerId,
        string $amount,
        string $type,
        string $date,
        ?int $paymentAccountId = null,
        ?int $userId = null
    ): JarDeposit {
        return DB::transaction(function () use ($organizationId, $customerId, $amount, $type, $date, $paymentAccountId, $userId) {
            $deposit = JarDeposit::firstOrCreate(
                ['organization_id' => $organizationId, 'customer_id' => $customerId],
                ['deposit_balance' => '0.00']
            );

            $delta = $type === 'collection' ? $amount : '-'.$amount;
            $deposit->update([
                'deposit_balance' => bcadd((string) $deposit->deposit_balance, $delta, 2),
            ]);

            JarDepositTransaction::create([
                'jar_deposit_id' => $deposit->id,
                'transaction_type' => $type,
                'amount' => $amount,
                'transaction_date' => $date,
                'payment_account_id' => $paymentAccountId,
                'created_by' => $userId,
            ]);

            return $deposit->fresh();
        });
    }
}
