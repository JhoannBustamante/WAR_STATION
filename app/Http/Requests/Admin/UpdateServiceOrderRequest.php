<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'customer_id'       => 'sometimes|exists:customers,id',
            'equipment_id'      => 'sometimes|exists:equipment,id',
            'technician_id'     => 'nullable|exists:users,id',
            'reported_problem'  => 'sometimes|string|min:10|max:1000',
            'estimated_delivery'=> 'nullable|date',
            'customer_notes'    => 'nullable|string|max:2000',
            'internal_notes'    => 'nullable|string|max:2000',
        ];
    }
}
