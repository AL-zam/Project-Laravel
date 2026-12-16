<?php

namespace App\Services\Inventory;

use App\Enums\StockTransactionType;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockTransferService
{
    public function __construct(
        private readonly StockMovementService $movementService,
    ) {}

    public function transfer(User $user, array $data): array
    {
        return DB::transaction(function () use ($user, $data): array {
            $clientId = $this->movementService->resolveClientId($user);
            $itemId = (int) $data['item_id'];
            $fromWarehouseId = (int) $data['from_warehouse_id'];
            $toWarehouseId = (int) $data['to_warehouse_id'];
            $quantity = (float) $data['quantity'];

            if ($fromWarehouseId === $toWarehouseId) {
                throw ValidationException::withMessages([
                    'to_warehouse_id' => 'Gudang tujuan harus berbeda dari gudang asal.',
                ]);
            }

            $this->movementService->resolveActiveItem($clientId, $itemId);
            $fromWarehouse = $this->movementService->resolveActiveWarehouse($clientId, $fromWarehouseId, 'from_warehouse_id');
            $toWarehouse = $this->movementService->resolveActiveWarehouse($clientId, $toWarehouseId, 'to_warehouse_id');

            // Kunci baris saldo berdasarkan urutan ID gudang menaik untuk mencegah deadlock antar-transfer paralel.
            $orderedIds = [$fromWarehouseId, $toWarehouseId];
            sort($orderedIds);

            $lockedBalances = [];
            foreach ($orderedIds as $warehouseId) {
                $lockedBalances[$warehouseId] = $this->movementService->lockOrCreateBalance($clientId, $itemId, $warehouseId);
            }

            $occurredAt = isset($data['occurred_at']) ? Carbon::parse($data['occurred_at']) : now();
            $referenceCode = $this->movementService->generateReferenceCode($clientId, StockTransactionType::TRANSFER_OUT, $occurredAt);

            $outTransaction = $this->movementService->recordWithinTransaction(
                $user,
                StockTransactionType::TRANSFER_OUT,
                $itemId,
                $fromWarehouseId,
                $quantity,
                [
                    'occurred_at' => $occurredAt,
                    'reference_code' => $referenceCode,
                    'source' => $fromWarehouse->name,
                    'destination' => $toWarehouse->name,
                    'purpose' => $data['purpose'] ?? 'Pemindahan barang antar-gudang',
                    'note' => $data['note'] ?? null,
                ],
                $lockedBalances[$fromWarehouseId],
            );

            $inTransaction = $this->movementService->recordWithinTransaction(
                $user,
                StockTransactionType::TRANSFER_IN,
                $itemId,
                $toWarehouseId,
                $quantity,
                [
                    'occurred_at' => $occurredAt,
                    'reference_code' => $referenceCode,
                    'source' => $fromWarehouse->name,
                    'destination' => $toWarehouse->name,
                    'purpose' => $data['purpose'] ?? 'Pemindahan barang antar-gudang',
                    'note' => $data['note'] ?? null,
                ],
                $lockedBalances[$toWarehouseId],
            );

            return [
                'reference_code' => $referenceCode,
                'out' => $outTransaction,
                'in' => $inTransaction,
            ];
        });
    }
}