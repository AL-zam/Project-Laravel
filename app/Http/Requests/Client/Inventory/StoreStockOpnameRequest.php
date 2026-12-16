<?php

namespace App\Http\Requests\Client\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockOpnameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'note' => trim((string) $this->input('note', '')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $clientId = $this->user()?->client_id;

        return [
            'opname_date' => ['required', 'date'],
            'warehouse_id' => [
                'required',
                'integer',
                Rule::exists('tb_warehouses', 'id')->where('client_id', $clientId),
            ],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'opname_date.required' => 'Tanggal stock opname wajib diisi.',
            'warehouse_id.required' => 'Gudang wajib dipilih.',
            'warehouse_id.exists' => 'Gudang tidak valid untuk client ini.',
        ];
    }
}