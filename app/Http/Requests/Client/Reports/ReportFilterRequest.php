<?php

namespace App\Http\Requests\Client\Reports;

use Illuminate\Foundation\Http\FormRequest;

class ReportFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->user()->client_id !== null
            && $this->user()->role === 'Admin Client';
    }

    public function rules(): array
    {
        return [
            'date_from' => ['nullable', 'date'],
            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],
            'item_id' => ['nullable', 'integer', 'min:1'],
            'warehouse_id' => ['nullable', 'integer', 'min:1'],
            'category_id' => ['nullable', 'integer', 'min:1'],
            'search' => ['nullable', 'string', 'max:150'],
            'type' => [
                'nullable',
                'in:IN,OUT,OPENING,ADJUSTMENT,TRANSFER_IN,TRANSFER_OUT',
            ],
        ];
    }
}
