<?php

namespace App\Http\Requests\Client\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'description' => trim((string) $this->input('description', '')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $clientId = $this->user()?->client_id;
        $brandId = $this->route('brand')?->getKey();

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tb_brands', 'name')
                    ->where('client_id', $clientId)
                    ->ignore($brandId),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama merek wajib diisi.',
            'name.unique' => 'Nama merek sudah digunakan pada client ini.',
        ];
    }
}
