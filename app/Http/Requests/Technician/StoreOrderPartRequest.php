<?php

namespace App\Http\Requests\Technician;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderPartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'part_id'   => 'nullable|exists:parts,id',
            'part_name' => 'required|string|max:150',
            'quantity'  => 'required|numeric|min:0.01',
            'unit_cost' => 'required|numeric|min:0',
            'notes'     => 'nullable|string',
        ];
    }
}
