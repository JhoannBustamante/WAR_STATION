@extends('layouts.app')
@section('title', 'Costos - Orden ' . $order->order_number)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Costos: {{ $order->order_number }}</h2>
    <a href="{{ route('admin.ordenes.show', $order) }}" class="btn btn-outline-secondary">← Volver</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white">Resumen calculado</div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-4">
                <p class="text-muted">Repuestos</p>
                <h4>${{ number_format($order->cost?->parts_total ?? 0, 2) }}</h4>
            </div>
            <div class="col-md-4">
                <p class="text-muted">Mano de obra</p>
                <h4>${{ number_format($order->cost?->labor_total ?? 0, 2) }}</h4>
            </div>
            <div class="col-md-4 border-start">
                <p class="text-muted">Total estimado</p>
                <h4>${{ number_format($order->cost?->total ?? 0, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">Otros costos</div>
    <div class="card-body">
        <form action="{{ route('admin.ordenes.costos.update', $order) }}" method="POST">
            @csrf @method('PATCH')
            <div class="mb-3">
                <label class="form-label">Otros costos (COP) *</label>
                <input type="number" step="0.01" min="0" name="other_costs" class="form-control"
                    value="{{ old('other_costs', $order->cost?->other_costs ?? 0) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Detalle de otros costos</label>
                <textarea name="other_costs_detail" class="form-control" rows="3">{{ old('other_costs_detail', $order->cost?->other_costs_detail) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Guardar y recalcular</button>
        </form>
    </div>
</div>
@endsection
