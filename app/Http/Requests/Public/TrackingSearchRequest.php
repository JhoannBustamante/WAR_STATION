<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

class TrackingSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tracking_code' => ['required', 'string', 'regex:/^WAR-\d{4}-[A-Z0-9]{6}$/i'],
        ];
    }

    public function messages(): array
    {
        return [
            'tracking_code.required' => 'El código de seguimiento es requerido.',
            'tracking_code.regex'    => 'El formato del código debe ser WAR-YYYY-XXXXXX.',
        ];
    }
}
