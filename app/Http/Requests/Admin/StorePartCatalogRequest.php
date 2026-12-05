<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePartCatalogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string',
            'unit'        => 'required|string|max:30',
            'unit_cost'   => 'required|numeric|min:0',
            'is_active'   => 'boolean',
        ];
    }
}
