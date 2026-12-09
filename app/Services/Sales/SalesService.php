<?php

namespace App\Services\Sales;

use App\Models\InventoryMovement;
use App\Models\SalesInvoice;
use App\Services\Inventory\InventoryServiceContract;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SalesService
{
    public function __construct(
        protected InventoryServiceContract $inventoryService
    ) {}

    public function postInvoice(SalesInvoice $invoice, ?int $userId = null): SalesInvoice
    {
        return DB::transaction(function () use ($invoice, $userId) {
            $invoice = SalesInvoice::where('id', $invoice->id)
                ->lockForUpdate()
                ->with('items')
                ->firstOrFail();

            if ($invoice->status === 'posted') {
                throw new RuntimeException('Sales invoice is already posted.');
            }

            $totalCogs = '0.00';

            foreach ($invoice->items as $item) {
                $movementId = $this->inventoryService->recordMovement(
                    organizationId: $invoice->organization_id,
                    productId: $item->product_id,
                    warehouseId: $invoice->warehouse_id,
                    movementType: 'sales_dispatch',
                    quantity: '-'.ltrim((string) $item->base_quantity, '-'),
                    unitCost: '0.0000',
                    referenceType: SalesInvoice::class,
                    referenceId: $invoice->id,
                    createdBy: $userId,
                    notes: "Sales Invoice {$invoice->invoice_number}"
                );

                $movement = InventoryMovement::findOrFail($movementId);
                $item->update(['cogs_amount' => $movement->total_cost]);
                $totalCogs = bcadd($totalCogs, (string) $movement->total_cost, 2);
            }

            $invoice->update([
                'cogs_amount' => $totalCogs,
                'status' => 'posted',
                'posted_at' => now(),
            ]);

            return $invoice->fresh('items');
        });
    }
}
