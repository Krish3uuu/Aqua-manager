<?php

namespace App\Services\Inventory;

interface InventoryServiceContract
{
    /**
     * Record an inventory movement and update weighted-average cost & balance atomically.
     *
     * @throws \RuntimeException if resulting stock would be negative
     */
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
    ): int;

    /**
     * Get current available stock quantity for a product in a warehouse.
     */
    public function getAvailableStock(int $organizationId, int $productId, int $warehouseId): string;
}
