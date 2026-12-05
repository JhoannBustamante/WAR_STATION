<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'customer_id'   => 'required|exists:customers,id',
            'type'          => 'required|string|max:80',
            'brand'         => 'required|string|max:80',
            'model'         => 'required|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'color'         => 'nullable|string|max:50',
            'accessories'   => 'nullable|string',
            'notes'         => 'nullable|string',
        ];
    }
}
