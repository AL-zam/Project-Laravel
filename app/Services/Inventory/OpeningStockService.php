<?php

namespace App\Services\Inventory;

use App\Enums\StockTransactionType;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OpeningStockService
{
    public function __construct(
        private readonly StockMovementService $movementService,
    ) {}

    public function record(User $user, array $data): StockTransaction
    {
        return DB::transaction(function () use ($user, $data): StockTransaction {
            $clientId = $this->movementService->resolveClientId($user);
            $itemId = (int) $data['item_id'];
            $warehouseId = (int) $data['warehouse_id'];

            $this->movementService->resolveActiveItem($clientId, $itemId);
            $this->movementService->resolveActiveWarehouse($clientId, $warehouseId);

            $balance = $this->movementService->lockOrCreateBalance($clientId, $itemId, $warehouseId);

            $alreadyHasOpening = StockTransaction::withoutGlobalScopes()
                ->where('client_id', $clientId)
                ->where('item_id', $itemId)
                ->where('warehouse_id', $warehouseId)
                ->where('type', StockTransactionType::OPENING->value)
                ->exists();

            if ($alreadyHasOpening || (float) $balance->quantity > 0) {
                throw ValidationException::withMessages([
                    'item_id' => 'Stok awal untuk barang dan gudang ini sudah pernah ditetapkan. Gunakan Penyesuaian Stok (Adjustment) untuk mengubah saldo.',
                ]);
            }

            return $this->movementService->recordWithinTransaction(
                $user,
                StockTransactionType::OPENING,
                $itemId,
                $warehouseId,
                (float) $data['quantity'],
                [
                    'occurred_at' => $data['occurred_at'] ?? now(),
                    'purpose' => 'Pencatatan stok awal',
                    'note' => $data['note'] ?? null,
                ],
                $balance,
            );
        });
    }
}