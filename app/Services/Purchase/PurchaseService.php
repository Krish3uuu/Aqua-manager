<?php

namespace App\Services\Purchase;

use App\Models\Purchase;
use App\Services\Inventory\InventoryServiceContract;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PurchaseService
{
    public function __construct(
        protected InventoryServiceContract $inventoryService
    ) {}

    public function postPurchase(Purchase $purchase, ?int $userId = null): Purchase
    {
        return DB::transaction(function () use ($purchase, $userId) {
            $purchase = Purchase::where('id', $purchase->id)->lockForUpdate()->with('items')->firstOrFail();

            if ($purchase->status === 'posted') {
                throw new RuntimeException('Purchase bill is already posted.');
            }

            foreach ($purchase->items as $item) {
                $this->inventoryService->recordMovement(
                    organizationId: $purchase->organization_id,
                    productId: $item->product_id,
                    warehouseId: $purchase->warehouse_id,
                    movementType: 'purchase_receipt',
                    quantity: (string) $item->base_quantity,
                    unitCost: (string) $item->unit_price,
                    referenceType: Purchase::class,
                    referenceId: $purchase->id,
                    createdBy: $userId,
                    notes: "Purchase Bill {$purchase->bill_number}"
                );
            }

            $purchase->update([
                'status' => 'posted',
                'posted_at' => now(),
            ]);

            return $purchase->fresh('items');
        });
    }
}
