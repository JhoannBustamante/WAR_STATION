<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:recibido,en_diagnostico,en_reparacion,esperando_repuesto,reparado,listo_para_entrega,entregado',
            'notes'  => 'nullable|string|max:1000',
        ];
    }
}
