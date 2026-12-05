<?php

namespace App\Http\Requests\Technician;

use Illuminate\Foundation\Http\FormRequest;

class StoreLaborRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'description'  => 'required|string|max:255',
            'hours'        => 'nullable|numeric|min:0.1',
            'rate_per_hour'=> 'nullable|numeric|min:0',
            'flat_cost'    => 'nullable|numeric|min:0',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $hasHourly = $this->filled('hours') && $this->filled('rate_per_hour');
            $hasFlat   = $this->filled('flat_cost');

            if (!$hasHourly && !$hasFlat) {
                $validator->errors()->add('flat_cost', 'Debe ingresar horas+tarifa o costo fijo.');
            }
        });
    }
}
