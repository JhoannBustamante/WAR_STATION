<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'customer_id'       => 'required|exists:customers,id',
            'equipment_id'      => 'required|exists:equipment,id',
            'technician_id'     => 'nullable|exists:users,id',
            'reported_problem'  => 'required|string|min:10|max:1000',
            'estimated_delivery'=> 'nullable|date|after:today',
            'customer_notes'    => 'nullable|string|max:2000',
            'internal_notes'    => 'nullable|string|max:2000',
        ];
    }
}
