<?php

namespace App\Services\Inventory;

use App\Models\InventoryBalance;
use App\Models\InventoryMovement;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InventoryService implements InventoryServiceContract
{
    public function recordMovement(
        int $organizationId,
        int $productId,
        int $warehouseId,
        string $movementType,
        string $quantity,
        string $unitCost,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?int $batchId = null,
        ?int $createdBy = null,
        ?string $notes = null
    ): int {
        return DB::transaction(function () use (
            $organizationId, $productId, $warehouseId, $movementType,
            $quantity, $unitCost, $referenceType, $referenceId,
            $batchId, $createdBy, $notes
        ) {
            $balance = InventoryBalance::where('organization_id', $organizationId)
                ->where('product_id', $productId)
                ->where('warehouse_id', $warehouseId)
                ->lockForUpdate()
                ->first();

            if (! $balance) {
                $balance = InventoryBalance::create([
                    'organization_id' => $organizationId,
                    'product_id' => $productId,
                    'warehouse_id' => $warehouseId,
                    'quantity_on_hand' => '0.0000',
                    'reserved_quantity' => '0.0000',
                    'damaged_quantity' => '0.0000',
                    'weighted_avg_cost' => '0.0000',
                    'total_value' => '0.00',
                ]);
                $balance = InventoryBalance::where('id', $balance->id)->lockForUpdate()->firstOrFail();
            }

            $qtyDelta = (string) $quantity;
            $currentQty = (string) $balance->quantity_on_hand;
            $newQty = bcadd($currentQty, $qtyDelta, 4);

            if (bccomp($newQty, '0.0000', 4) < 0) {
                throw new RuntimeException("Insufficient stock for product #{$productId} in warehouse #{$warehouseId}.");
            }

            $effectiveUnitCost = $unitCost;
            if (bccomp($qtyDelta, '0.0000', 4) > 0) {
                // Incoming stock: recalculate weighted-average cost
                $existingValue = bcmul($currentQty, (string) $balance->weighted_avg_cost, 4);
                $incomingValue = bcmul($qtyDelta, $unitCost, 4);
                $newTotalValue = bcadd($existingValue, $incomingValue, 4);
                $newWac = bccomp($newQty, '0.0000', 4) > 0
                    ? bcdiv($newTotalValue, $newQty, 4)
                    : '0.0000';
            } else {
                // Outgoing stock: use existing weighted-average cost
                $effectiveUnitCost = (string) $balance->weighted_avg_cost;
                $newWac = (string) $balance->weighted_avg_cost;
                $newTotalValue = bcmul($newQty, $newWac, 4);
            }

            $movementTotalCost = bcmul(ltrim($qtyDelta, '-'), $effectiveUnitCost, 2);
            $roundedTotalValue = bcadd($newTotalValue, '0', 2);

            $balance->update([
                'quantity_on_hand' => $newQty,
                'weighted_avg_cost' => $newWac,
                'total_value' => $roundedTotalValue,
            ]);

            $movement = InventoryMovement::create([
                'organization_id' => $organizationId,
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'batch_id' => $batchId,
                'movement_type' => $movementType,
                'quantity' => $qtyDelta,
                'unit_cost' => $effectiveUnitCost,
                'total_cost' => $movementTotalCost,
                'balance_after' => $newQty,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'created_by' => $createdBy,
                'notes' => $notes,
            ]);

            return $movement->id;
        });
    }

    public function getAvailableStock(int $organizationId, int $productId, int $warehouseId): string
    {
        $balance = InventoryBalance::where('organization_id', $organizationId)
            ->where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();

        if (! $balance) {
            return '0.0000';
        }

        return bcsub((string) $balance->quantity_on_hand, (string) $balance->reserved_quantity, 4);
    }
}
