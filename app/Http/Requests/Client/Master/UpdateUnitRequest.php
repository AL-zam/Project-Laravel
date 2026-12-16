<?php

namespace App\Http\Requests\Client\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'symbol' => trim((string) $this->input('symbol')),
        ]);
    }

    public function rules(): array
    {
        $clientId = $this->user()?->client_id;
        $unitId = $this->route('unit')?->getKey();

        return [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tb_units', 'name')
                    ->where('client_id', $clientId)
                    ->ignore($unitId),
            ],
            'symbol' => ['required', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama satuan wajib diisi.',
            'name.unique' => 'Nama satuan sudah digunakan pada client ini.',
            'symbol.required' => 'Simbol satuan wajib diisi.',
        ];
    }
}
