@extends('layouts.app')
@section('title', 'Repuestos - Orden')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Repuestos - {{ $order->order_number }}</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.ordenes.repuestos.create', $order) }}" class="btn btn-primary">+ Agregar</a>
        <a href="{{ route('admin.ordenes.show', $order) }}" class="btn btn-outline-secondary">← Volver</a>
    </div>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Repuesto</th><th>Cantidad</th><th>Costo unit.</th><th>Subtotal</th><th>Nota</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($order->orderParts as $part)
                <tr>
                    <td>{{ $part->part_name }}</td>
                    <td>{{ $part->quantity }}</td>
                    <td>${{ number_format($part->unit_cost, 2) }}</td>
                    <td>${{ number_format($part->subtotal, 2) }}</td>
                    <td>{{ $part->notes ?? '—' }}</td>
                    <td>
                        <a href="{{ route('admin.repuestos.edit', $part) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        <form action="{{ route('admin.repuestos.destroy', $part) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('¿Eliminar?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Sin repuestos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
