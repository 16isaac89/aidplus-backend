<?php

namespace App\Services\Inventory;

use App\Models\Good;
use App\Models\GoodStockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class GoodsInventoryService
{
    public function adjustStock(Good $good, int $quantity, string $movementType, User $actor, ?string $notes = null, ?string $referenceType = null, ?int $referenceId = null): GoodStockMovement
    {
        return DB::transaction(function () use ($good, $quantity, $movementType, $actor, $notes, $referenceType, $referenceId) {
            $good->refresh();

            $before = (int) $good->current_stock;
            $after = $before + $quantity;

            if ($after < 0) {
                throw new InvalidArgumentException('Insufficient stock for this movement.');
            }

            $good->update([
                'current_stock' => $after,
                'updated_by' => $actor->id,
            ]);

            return GoodStockMovement::create([
                'good_id' => $good->id,
                'movement_type' => $movementType,
                'quantity' => $quantity,
                'quantity_before' => $before,
                'quantity_after' => $after,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'notes' => $notes,
                'created_by' => $actor->id,
            ]);
        });
    }
}
