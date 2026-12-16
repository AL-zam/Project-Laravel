<?php

namespace App\Services\Inventory;

use App\Enums\StockTransactionType;
use App\Models\Item;
use App\Models\StockBalance;
use App\Models\StockTransaction;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\AuditLogService;
use App\Support\ClientContext;
use Carbon\CarbonInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementService
{
    public function __construct(
        private readonly ClientContext $clientContext,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function record(
        User $user,
        StockTransactionType $type,
        int $itemId,
        int $warehouseId,
        float $quantity,
        array $attributes = [],
    ): StockTransaction {
        return DB::transaction(function () use ($user, $type, $itemId, $warehouseId, $quantity, $attributes): StockTransaction {
            return $this->recordWithinTransaction(
                $user,
                $type,
                $itemId,
                $warehouseId,
                $quantity,
                $attributes,
            );
        });
    }

    public function recordWithinTransaction(
        User $user,
        StockTransactionType $type,
        int $itemId,
        int $warehouseId,
        float $quantity,
        array $attributes = [],
        ?StockBalance $lockedBalance = null,
    ): StockTransaction {
        $clientId = $this->resolveClientId($user);
        $item = $this->resolveActiveItem($clientId, $itemId);
        $warehouse = $this->resolveActiveWarehouse($clientId, $warehouseId);

        $balance = $lockedBalance ?? $this->lockOrCreateBalance($clientId, $item->id, $warehouse->id);
        $currentBalance = round((float) $balance->quantity, 2);
        $delta = $this->calculateDelta($type, $quantity);
        $nextBalance = round($currentBalance + $delta, 2);

        if ($nextBalance < 0) {
            throw ValidationException::withMessages([
                'quantity' => "Stok {$item->name} di {$warehouse->name} tidak mencukupi (tersedia: ".number_format($currentBalance, 2, ',', '.').').',
            ]);
        }

        $balance->quantity = $nextBalance;
        $balance->save();

        $occurredAt = isset($attributes['occurred_at'])
            ? Carbon::parse($attributes['occurred_at'])
            : now();

        $referenceCode = $attributes['reference_code']
            ?? $this->generateReferenceCode($clientId, $type, $occurredAt);

        $transaction = new StockTransaction;
        $transaction->fill([
            'item_id' => $item->id,
            'warehouse_id' => $warehouse->id,
            'user_id' => $user->id,
            'type' => $type->value,
            'quantity' => $this->normalizeRecordedQuantity($type, $quantity),
            'reference_code' => $referenceCode,
            'source' => $attributes['source'] ?? null,
            'destination' => $attributes['destination'] ?? null,
            'purpose' => $attributes['purpose'] ?? null,
            'note' => $attributes['note'] ?? null,
            'occurred_at' => $occurredAt,
            'balance_after' => $nextBalance,
        ]);
        $transaction->forceFill(['client_id' => $clientId]);
        $transaction->save();

        $this->auditLogService->record(
            $user,
            'STOCK_'.$type->value,
            $transaction,
            "{$type->label()} {$item->code} pada {$warehouse->code} ({$referenceCode})",
            ['balance' => $currentBalance],
            ['balance' => $nextBalance, 'quantity' => (float) $transaction->quantity],
        );

        return $transaction;
    }

    public function lockOrCreateBalance(int $clientId, int $itemId, int $warehouseId): StockBalance
    {
        $balance = StockBalance::withoutGlobalScopes()
            ->where('client_id', $clientId)
            ->where('item_id', $itemId)
            ->where('warehouse_id', $warehouseId)
            ->lockForUpdate()
            ->first();

        if ($balance !== null) {
            return $balance;
        }

        try {
            $created = new StockBalance;
            $created->fill([
                'item_id' => $itemId,
                'warehouse_id' => $warehouseId,
                'quantity' => 0,
            ]);
            $created->forceFill(['client_id' => $clientId]);
            $created->save();
        } catch (QueryException) {
            // Jika request paralel baru saja menyisipkan baris yang sama, ambil dan kunci barisnya.
        }

        return StockBalance::withoutGlobalScopes()
            ->where('client_id', $clientId)
            ->where('item_id', $itemId)
            ->where('warehouse_id', $warehouseId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function resolveClientId(User $user): int
    {
        $clientId = $this->clientContext->clientId() ?? $user->client_id;

        if ($clientId === null) {
            throw ValidationException::withMessages([
                'client' => 'Konteks client aktif tidak ditemukan.',
            ]);
        }

        return (int) $clientId;
    }

    public function resolveActiveItem(int $clientId, int $itemId): Item
    {
        $item = Item::withoutGlobalScopes()
            ->where('client_id', $clientId)
            ->whereKey($itemId)
            ->first();

        if ($item === null) {
            throw ValidationException::withMessages([
                'item_id' => 'Barang tidak ditemukan pada client aktif.',
            ]);
        }

        if ($item->status !== 'Aktif') {
            throw ValidationException::withMessages([
                'item_id' => "Barang {$item->name} berstatus nonaktif dan tidak dapat ditransaksikan.",
            ]);
        }

        return $item;
    }

    public function resolveActiveWarehouse(int $clientId, int $warehouseId, string $field = 'warehouse_id'): Warehouse
    {
        $warehouse = Warehouse::withoutGlobalScopes()
            ->where('client_id', $clientId)
            ->whereKey($warehouseId)
            ->first();

        if ($warehouse === null) {
            throw ValidationException::withMessages([
                $field => 'Gudang tidak ditemukan pada client aktif.',
            ]);
        }

        if ($warehouse->status !== 'Aktif') {
            throw ValidationException::withMessages([
                $field => "Gudang {$warehouse->name} berstatus nonaktif dan tidak dapat digunakan.",
            ]);
        }

        return $warehouse;
    }

    public function generateReferenceCode(
        int $clientId,
        StockTransactionType $type,
        ?CarbonInterface $occurredAt = null,
    ): string {
        $datePart = ($occurredAt ?? now())->format('Ymd');
        $prefix = $type->prefix().'-'.$datePart.'-';

        $latest = StockTransaction::withoutGlobalScopes()
            ->where('client_id', $clientId)
            ->where('reference_code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('reference_code');

        $nextNumber = 1;

        if (is_string($latest) && preg_match('/(\d+)$/', $latest, $matches) === 1) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        $candidate = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

        while (StockTransaction::withoutGlobalScopes()
            ->where('client_id', $clientId)
            ->where('reference_code', $candidate)
            ->exists()) {
            $nextNumber++;
            $candidate = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    private function calculateDelta(StockTransactionType $type, float $quantity): float
    {
        $rounded = round($quantity, 2);

        return match ($type) {
            StockTransactionType::OPENING => $this->requireNonNegative($rounded),
            StockTransactionType::IN, StockTransactionType::TRANSFER_IN => $this->requirePositive($rounded),
            StockTransactionType::OUT, StockTransactionType::TRANSFER_OUT => -$this->requirePositive($rounded),
            StockTransactionType::ADJUSTMENT => $this->requireNonZero($rounded),
        };
    }

    private function normalizeRecordedQuantity(StockTransactionType $type, float $quantity): float
    {
        $rounded = round($quantity, 2);

        return $type === StockTransactionType::ADJUSTMENT
            ? $rounded
            : abs($rounded);
    }

    private function requirePositive(float $value): float
    {
        if ($value <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah stok harus lebih dari 0.',
            ]);
        }

        return $value;
    }

    private function requireNonNegative(float $value): float
    {
        if ($value < 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah stok tidak boleh negatif.',
            ]);
        }

        return $value;
    }

    private function requireNonZero(float $value): float
    {
        if ($value == 0.0) {
            throw ValidationException::withMessages([
                'quantity' => 'Selisih penyesuaian tidak boleh 0.',
            ]);
        }

        return $value;
    }
}