<?php

namespace App\Http\Requests\Client\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'reason' => trim((string) $this->input('reason', '')),
            'note' => trim((string) $this->input('note', '')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $clientId = $this->user()?->client_id;

        return [
            'occurred_at' => ['required', 'date'],
            'item_id' => [
                'required',
                'integer',
                Rule::exists('tb_items', 'id')->where('client_id', $clientId),
            ],
            'warehouse_id' => [
                'required',
                'integer',
                Rule::exists('tb_warehouses', 'id')->where('client_id', $clientId),
            ],
            'actual_quantity' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'reason' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
            'submission_token' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'occurred_at.required' => 'Tanggal penyesuaian wajib diisi.',
            'item_id.required' => 'Barang wajib dipilih.',
            'item_id.exists' => 'Barang tidak valid untuk client ini.',
            'warehouse_id.required' => 'Gudang wajib dipilih.',
            'warehouse_id.exists' => 'Gudang tidak valid untuk client ini.',
            'actual_quantity.required' => 'Jumlah stok aktual wajib diisi.',
            'actual_quantity.min' => 'Jumlah stok aktual tidak boleh negatif.',
            'reason.required' => 'Alasan penyesuaian wajib diisi.',
        ];
    }
}