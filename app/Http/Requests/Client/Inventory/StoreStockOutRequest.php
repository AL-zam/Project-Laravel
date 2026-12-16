<?php

namespace App\Http\Requests\Client\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockOutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'destination' => trim((string) $this->input('destination', '')),
            'purpose' => trim((string) $this->input('purpose', '')),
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
            'quantity' => ['required', 'numeric', 'gt:0', 'max:999999999999.99'],
            'destination' => ['required', 'string', 'max:150'],
            'purpose' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
            'submission_token' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'occurred_at.required' => 'Tanggal keluar wajib diisi.',
            'item_id.required' => 'Barang wajib dipilih.',
            'item_id.exists' => 'Barang tidak valid untuk client ini.',
            'warehouse_id.required' => 'Gudang asal wajib dipilih.',
            'warehouse_id.exists' => 'Gudang asal tidak valid untuk client ini.',
            'quantity.required' => 'Jumlah barang keluar wajib diisi.',
            'quantity.gt' => 'Jumlah barang keluar harus lebih dari 0.',
            'destination.required' => 'Tujuan atau penerima barang wajib diisi.',
            'purpose.required' => 'Keperluan pengeluaran wajib diisi.',
        ];
    }
}