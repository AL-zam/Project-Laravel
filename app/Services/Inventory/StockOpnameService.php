<?php

namespace App\Services\Inventory;

use App\Enums\OpnameItemStatus;
use App\Enums\StockOpnameStatus;
use App\Enums\StockTransactionType;
use App\Models\Item;
use App\Models\StockBalance;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\User;
use App\Services\AuditLogService;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockOpnameService
{
    public function __construct(
        private readonly StockMovementService $movementService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function createDraft(User $user, array $data): StockOpname
    {
        return DB::transaction(function () use ($user, $data): StockOpname {
            $clientId = $this->movementService->resolveClientId($user);
            $warehouse = $this->movementService->resolveActiveWarehouse($clientId, (int) $data['warehouse_id']);
            $opnameDate = isset($data['opname_date']) ? Carbon::parse($data['opname_date']) : now();

            $activeItems = Item::withoutGlobalScopes()
                ->where('client_id', $clientId)
                ->where('status', 'Aktif')
                ->orderBy('name')
                ->get(['id']);

            if ($activeItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'warehouse_id' => 'Belum ada barang aktif untuk dilakukan stock opname.',
                ]);
            }

            $code = $this->generateCode($clientId, $opnameDate);

            $opname = new StockOpname;
            $opname->fill([
                'warehouse_id' => $warehouse->id,
                'user_id' => $user->id,
                'code' => $code,
                'opname_date' => $opnameDate->toDateString(),
                'note' => $data['note'] ?? null,
            ]);
            // status dan client_id tidak masuk $fillable sehingga wajib ditetapkan lewat forceFill.
            $opname->forceFill([
                'client_id' => $clientId,
                'status' => StockOpnameStatus::DRAFT->value,
            ]);
            $opname->save();

            $balances = StockBalance::withoutGlobalScopes()
                ->where('client_id', $clientId)
                ->where('warehouse_id', $warehouse->id)
                ->pluck('quantity', 'item_id');

            foreach ($activeItems as $item) {
                $systemQty = round((float) ($balances[$item->id] ?? 0), 2);

                $detail = new StockOpnameDetail;
                $detail->fill([
                    'opname_id' => $opname->id,
                    'item_id' => $item->id,
                    'system_quantity' => $systemQty,
                    'physical_quantity' => null,
                    'difference_quantity' => 0,
                    'status_barang' => OpnameItemStatus::BELUM_DICEK->value,
                ]);
                $detail->forceFill(['client_id' => $clientId]);
                $detail->save();
            }

            $this->auditLogService->record(
                $user,
                'OPNAME_CREATED',
                $opname,
                "Membuat draf stock opname {$code} pada {$warehouse->name}",
                null,
                ['status' => StockOpnameStatus::DRAFT->value, 'item_count' => $activeItems->count()],
            );

            return $opname;
        });
    }

    public function updateDetails(User $user, StockOpname $opname, array $quantities): StockOpname
    {
        return DB::transaction(function () use ($user, $opname, $quantities): StockOpname {
            $locked = StockOpname::withoutGlobalScopes()
                ->where('client_id', $this->movementService->resolveClientId($user))
                ->whereKey($opname->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== StockOpnameStatus::DRAFT->value) {
                throw ValidationException::withMessages([
                    'opname' => 'Stock opname yang sudah dikonfirmasi atau dibatalkan tidak dapat diubah.',
                ]);
            }

            $details = StockOpnameDetail::withoutGlobalScopes()
                ->where('client_id', $locked->client_id)
                ->where('opname_id', $locked->id)
                ->get()
                ->keyBy('id');

            foreach ($quantities as $detailId => $rawPhysical) {
                $detail = $details->get((int) $detailId);
                if ($detail === null) {
                    continue;
                }

                $systemQty = round((float) $detail->system_quantity, 2);

                if ($rawPhysical === null || $rawPhysical === '') {
                    $detail->physical_quantity = null;
                    $detail->difference_quantity = 0;
                    $detail->status_barang = OpnameItemStatus::BELUM_DICEK->value;
                    $detail->save();

                    continue;
                }

                $physicalQty = round((float) $rawPhysical, 2);
                $diff = round($physicalQty - $systemQty, 2);

                $detail->physical_quantity = $physicalQty;
                $detail->difference_quantity = $diff;
                $detail->status_barang = OpnameItemStatus::fromQuantities($systemQty, $physicalQty)->value;
                $detail->save();
            }

            return $locked->fresh('details');
        });
    }

    public function confirm(User $user, StockOpname $opname): StockOpname
    {
        return DB::transaction(function () use ($user, $opname): StockOpname {
            $clientId = $this->movementService->resolveClientId($user);

            $locked = StockOpname::withoutGlobalScopes()
                ->where('client_id', $clientId)
                ->whereKey($opname->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== StockOpnameStatus::DRAFT->value) {
                throw ValidationException::withMessages([
                    'opname' => 'Stock opname sudah diproses sebelumnya dan tidak dapat dikonfirmasi ulang.',
                ]);
            }

            $details = StockOpnameDetail::withoutGlobalScopes()
                ->where('client_id', $clientId)
                ->where('opname_id', $locked->id)
                ->orderBy('item_id')
                ->get();

            if ($details->isEmpty()) {
                throw ValidationException::withMessages([
                    'opname' => 'Detail stock opname kosong.',
                ]);
            }

            $uncheckedCount = $details->filter(fn (StockOpnameDetail $d): bool => $d->physical_quantity === null)->count();
            if ($uncheckedCount > 0) {
                throw ValidationException::withMessages([
                    'opname' => "Masih ada {$uncheckedCount} barang berstatus Belum Dicek. Lengkapi seluruh stok fisik sebelum konfirmasi.",
                ]);
            }

            $adjustedCount = 0;

            foreach ($details as $detail) {
                $diff = round((float) $detail->difference_quantity, 2);
                if ($diff == 0.0) {
                    continue;
                }

                $this->movementService->recordWithinTransaction(
                    $user,
                    StockTransactionType::ADJUSTMENT,
                    $detail->item_id,
                    $locked->warehouse_id,
                    $diff,
                    [
                        'occurred_at' => now(),
                        'purpose' => "Hasil stock opname {$locked->code}",
                        'note' => "Sistem: {$detail->system_quantity}, Fisik: {$detail->physical_quantity}, Status: {$detail->status_barang}",
                    ],
                );

                $adjustedCount++;
            }

            $locked->forceFill([
                'status' => StockOpnameStatus::CONFIRMED->value,
                'confirmed_at' => now(),
            ])->save();

            $this->auditLogService->record(
                $user,
                'OPNAME_CONFIRMED',
                $locked,
                "Konfirmasi stock opname {$locked->code} ({$adjustedCount} penyesuaian stok)",
                ['status' => StockOpnameStatus::DRAFT->value],
                ['status' => StockOpnameStatus::CONFIRMED->value, 'adjusted_items' => $adjustedCount],
            );

            return $locked;
        });
    }

    public function cancel(User $user, StockOpname $opname): StockOpname
    {
        return DB::transaction(function () use ($user, $opname): StockOpname {
            $clientId = $this->movementService->resolveClientId($user);

            $locked = StockOpname::withoutGlobalScopes()
                ->where('client_id', $clientId)
                ->whereKey($opname->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== StockOpnameStatus::DRAFT->value) {
                throw ValidationException::withMessages([
                    'opname' => 'Hanya stock opname berstatus draf yang dapat dibatalkan.',
                ]);
            }

            $locked->forceFill([
                'status' => StockOpnameStatus::CANCELLED->value,
            ])->save();

            $this->auditLogService->record(
                $user,
                'OPNAME_CANCELLED',
                $locked,
                "Pembatalan stock opname {$locked->code}",
                ['status' => StockOpnameStatus::DRAFT->value],
                ['status' => StockOpnameStatus::CANCELLED->value],
            );

            return $locked;
        });
    }

    private function generateCode(int $clientId, CarbonInterface $date): string
    {
        $prefix = 'OPN-'.$date->format('Ymd').'-';

        $latest = StockOpname::withoutGlobalScopes()
            ->where('client_id', $clientId)
            ->where('code', 'like', $prefix.'%')->orderByDesc('id')
            ->value('code');

        $nextNumber = 1;
        if (is_string($latest) && preg_match('/(\d+)$/', $latest, $matches) === 1) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        $candidate = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

        while (StockOpname::withoutGlobalScopes()
            ->where('client_id', $clientId)
            ->where('code', $candidate)
            ->exists()) {
            $nextNumber++;
            $candidate = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }
}