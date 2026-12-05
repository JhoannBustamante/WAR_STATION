<?php

namespace App\Http\Requests\Technician;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDiagnosticRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'findings'           => 'required|string|min:10',
            'recommended_action' => 'required|string',
            'diagnosis_date'     => 'required|date',
        ];
    }
}
