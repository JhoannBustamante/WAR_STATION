<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        $userId = $this->route('usuario')?->id;

        return [
            'name'      => 'required|string|max:100',
            'email'     => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($userId)],
            'password'  => 'nullable|string|min:8|confirmed',
            'role'      => 'required|in:admin,technician',
            'phone'     => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ];
    }
}
