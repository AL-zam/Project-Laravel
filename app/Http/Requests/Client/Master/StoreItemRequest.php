<?php

namespace App\Http\Requests\Client\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItemRequest extends FormRequest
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
            'description' => trim((string) $this->input('description', '')) ?: null,
            'min_stock' => $this->input('min_stock') === null || $this->input('min_stock') === ''
                ? 0
                : $this->input('min_stock'),
        ]);
    }

    public function rules(): array
    {
        $clientId = $this->user()?->client_id;

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tb_items', 'code')->where('client_id', $clientId),
            ],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('tb_categories', 'id')
                    ->where('client_id', $clientId)
                    ->where('status', 'Aktif'),
            ],
            'brand_id' => [
                'required',
                'integer',
                Rule::exists('tb_brands', 'id')
                    ->where('client_id', $clientId)
                    ->where('status', 'Aktif'),
            ],
            'unit_id' => [
                'required',
                'integer',
                Rule::exists('tb_units', 'id')
                    ->where('client_id', $clientId)
                    ->where('status', 'Aktif'),
            ],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode barang wajib diisi.',
            'code.unique' => 'Kode barang sudah digunakan pada client ini.',
            'name.required' => 'Nama barang wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid atau tidak aktif pada client Anda.',
            'brand_id.required' => 'Merek wajib dipilih.',
            'brand_id.exists' => 'Merek tidak valid atau tidak aktif pada client Anda.',
            'unit_id.required' => 'Satuan wajib dipilih.',
            'unit_id.exists' => 'Satuan tidak valid atau tidak aktif pada client Anda.',
            'min_stock.min' => 'Stok minimum tidak boleh negatif.',
        ];
    }
}
