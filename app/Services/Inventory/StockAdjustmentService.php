<?php

namespace App\Services\Inventory;

use App\Enums\StockTransactionType;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockAdjustmentService
{
    public function __construct(
        private readonly StockMovementService $movementService,
    ) {}

    public function adjust(User $user, array $data): StockTransaction
    {
        return DB::transaction(function () use ($user, $data): StockTransaction {
            $clientId = $this->movementService->resolveClientId($user);
            $itemId = (int) $data['item_id'];
            $warehouseId = (int) $data['warehouse_id'];
            $actualQuantity = round((float) $data['actual_quantity'], 2);

            $this->movementService->resolveActiveItem($clientId, $itemId);
            $this->movementService->resolveActiveWarehouse($clientId, $warehouseId);

            $balance = $this->movementService->lockOrCreateBalance($clientId, $itemId, $warehouseId);
            $systemQuantity = round((float) $balance->quantity, 2);
            $difference = round($actualQuantity - $systemQuantity, 2);

            if ($difference == 0.0) {
                throw ValidationException::withMessages([
                    'actual_quantity' => 'Stok aktual sama dengan stok sistem saat ini ('.number_format($systemQuantity, 2, ',', '.').'). Tidak ada selisih untuk disesuaikan.',
                ]);
            }

            return $this->movementService->recordWithinTransaction(
                $user,
                StockTransactionType::ADJUSTMENT,
                $itemId,
                $warehouseId,
                $difference,
                [
                    'occurred_at' => $data['occurred_at'] ?? now(),
                    'purpose' => $data['reason'],
                    'note' => $data['note'] ?? null,
                ],
                $balance,
            );
        });
    }
}