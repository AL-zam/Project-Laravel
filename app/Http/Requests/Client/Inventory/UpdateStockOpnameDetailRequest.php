<?php

namespace App\Http\Requests\Client\Inventory;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStockOpnameDetailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'physical_quantities' => ['required', 'array', 'min:1'],
            'physical_quantities.*' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'physical_quantities.required' => 'Daftar jumlah fisik wajib dikirim.',
            'physical_quantities.*.numeric' => 'Jumlah fisik harus berupa angka.',
            'physical_quantities.*.min' => 'Jumlah fisik tidak boleh negatif.',
        ];
    }
}