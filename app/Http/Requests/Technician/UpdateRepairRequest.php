<?php

namespace App\Http\Requests\Technician;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRepairRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'work_performed' => 'required|string|min:10',
            'repair_date'    => 'required|date',
            'is_successful'  => 'boolean',
            'failure_reason' => 'nullable|required_if:is_successful,0|string',
        ];
    }
}
