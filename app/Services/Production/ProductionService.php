<?php

namespace App\Services\Production;

use App\Models\InventoryMovement;
use App\Models\ProductionBatch;
use App\Services\Inventory\InventoryServiceContract;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ProductionService
{
    public function __construct(
        protected InventoryServiceContract $inventoryService
    ) {}

    public function postBatch(ProductionBatch $batch, ?int $userId = null): ProductionBatch
    {
        return DB::transaction(function () use ($batch, $userId) {
            $batch = ProductionBatch::where('id', $batch->id)
                ->lockForUpdate()
                ->with('consumptions')
                ->firstOrFail();

            if ($batch->status === 'posted') {
                throw new RuntimeException('Production batch is already posted.');
            }

            if (bccomp((string) $batch->produced_quantity, '0.0000', 4) <= 0) {
                throw new RuntimeException('Produced quantity must be greater than zero.');
            }

            $totalMaterialCost = '0.00';

            foreach ($batch->consumptions as $consumption) {
                $movementId = $this->inventoryService->recordMovement(
                    organizationId: $batch->organization_id,
                    productId: $consumption->product_id,
                    warehouseId: $batch->warehouse_id,
                    movementType: 'production_consumption',
                    quantity: '-'.ltrim((string) $consumption->actual_quantity, '-'),
                    unitCost: '0.0000',
                    referenceType: ProductionBatch::class,
                    referenceId: $batch->id,
                    createdBy: $userId,
                    notes: "Production Batch {$batch->batch_number}"
                );

                $movement = InventoryMovement::findOrFail($movementId);
                $consumption->update([
                    'unit_cost' => $movement->unit_cost,
                    'total_cost' => $movement->total_cost,
                ]);

                $totalMaterialCost = bcadd($totalMaterialCost, (string) $movement->total_cost, 2);
            }

            $totalCost = bcadd(
                $totalMaterialCost,
                bcadd((string) $batch->labour_cost, (string) $batch->overhead_cost, 2),
                2
            );

            $unitCost = bcdiv($totalCost, (string) $batch->produced_quantity, 4);

            $this->inventoryService->recordMovement(
                organizationId: $batch->organization_id,
                productId: $batch->product_id,
                warehouseId: $batch->warehouse_id,
                movementType: 'production_output',
                quantity: (string) $batch->produced_quantity,
                unitCost: $unitCost,
                referenceType: ProductionBatch::class,
                referenceId: $batch->id,
                createdBy: $userId,
                notes: "Production Output {$batch->batch_number}"
            );

            $batch->update([
                'material_cost' => $totalMaterialCost,
                'total_cost' => $totalCost,
                'unit_cost' => $unitCost,
                'status' => 'posted',
                'posted_at' => now(),
            ]);

            return $batch->fresh('consumptions');
        });
    }
}
