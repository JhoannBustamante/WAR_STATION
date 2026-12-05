<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        $customerId = $this->route('cliente')?->id;

        return [
            'name'            => 'required|string|max:150',
            'document_type'   => 'required|in:CC,NIT,CE,PAS,OTRO',
            'document_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('customers', 'document_number')->ignore($customerId),
            ],
            'phone'           => 'required|string|max:20',
            'email'           => 'nullable|email|max:150',
            'address'         => 'nullable|string|max:255',
            'notes'           => 'nullable|string',
            'is_active'       => 'boolean',
        ];
    }
}
