@extends('layouts.app')
@section('title', 'Editar Repuesto')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Editar Repuesto</h2>
    <a href="{{ route('technician.ordenes.show', $orderPart->service_order_id) }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('technician.repuestos.update', $orderPart) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nombre del repuesto *</label>
                <input type="text" name="part_name" class="form-control" value="{{ old('part_name', $orderPart->part_name) }}" required>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Cantidad *</label>
                    <input type="number" step="0.01" min="0.01" name="quantity" class="form-control"
                        value="{{ old('quantity', $orderPart->quantity) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Costo unitario *</label>
                    <input type="number" step="0.01" min="0" name="unit_cost" class="form-control"
                        value="{{ old('unit_cost', $orderPart->unit_cost) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Notas</label>
                    <input type="text" name="notes" class="form-control" value="{{ old('notes', $orderPart->notes) }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
        </form>
    </div>
</div>
@endsection
