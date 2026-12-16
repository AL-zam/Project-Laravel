<?php

namespace App\Http\Requests\Client\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWarehouseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => strtoupper(trim((string) $this->input('code'))),
            'name' => trim((string) $this->input('name')),
            'location' => trim((string) $this->input('location', '')) ?: null,
            'description' => trim((string) $this->input('description', '')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $clientId = $this->user()?->client_id;
        $warehouseId = $this->route('warehouse')?->getKey();

        return [
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('tb_warehouses', 'code')
                    ->where('client_id', $clientId)
                    ->ignore($warehouseId),
            ],
            'name' => ['required', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode gudang wajib diisi.',
            'code.unique' => 'Kode gudang sudah digunakan pada client ini.',
            'name.required' => 'Nama gudang wajib diisi.',
        ];
    }
}
