<?php

namespace App\Http\Requests\Client\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'purpose' => trim((string) $this->input('purpose', '')) ?: null,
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
            'from_warehouse_id' => [
                'required',
                'integer',
                Rule::exists('tb_warehouses', 'id')->where('client_id', $clientId),
            ],
            'to_warehouse_id' => [
                'required',
                'integer',
                'different:from_warehouse_id',
                Rule::exists('tb_warehouses', 'id')->where('client_id', $clientId),
            ],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:999999999999.99'],
            'purpose' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
            'submission_token' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'occurred_at.required' => 'Tanggal transfer wajib diisi.',
            'item_id.required' => 'Barang wajib dipilih.',
            'item_id.exists' => 'Barang tidak valid untuk client ini.',
            'from_warehouse_id.required' => 'Gudang asal wajib dipilih.',
            'from_warehouse_id.exists' => 'Gudang asal tidak valid untuk client ini.',
            'to_warehouse_id.required' => 'Gudang tujuan wajib dipilih.',
            'to_warehouse_id.different' => 'Gudang tujuan harus berbeda dari gudang asal.',
            'to_warehouse_id.exists' => 'Gudang tujuan tidak valid untuk client ini.',
            'quantity.required' => 'Jumlah transfer wajib diisi.',
            'quantity.gt' => 'Jumlah transfer harus lebih dari 0.',
        ];
    }
}