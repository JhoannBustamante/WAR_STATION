@extends('layouts.app')
@section('title', 'Mano de Obra - Orden')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Mano de obra - {{ $order->order_number }}</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('technician.ordenes.manoobra.create', $order) }}" class="btn btn-primary">+ Agregar</a>
        <a href="{{ route('technician.ordenes.show', $order) }}" class="btn btn-outline-secondary">← Volver</a>
    </div>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Descripción</th><th>Horas</th><th>Tarifa</th><th>Costo fijo</th><th>Subtotal</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($order->labor as $labor)
                <tr>
                    <td>{{ $labor->description }}</td>
                    <td>{{ $labor->hours ?? '—' }}</td>
                    <td>{{ $labor->rate_per_hour ? '$' . number_format($labor->rate_per_hour, 2) : '—' }}</td>
                    <td>{{ $labor->flat_cost ? '$' . number_format($labor->flat_cost, 2) : '—' }}</td>
                    <td>${{ number_format($labor->subtotal, 2) }}</td>
                    <td>
                        <a href="{{ route('technician.manoobra.edit', $labor) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        <form action="{{ route('technician.manoobra.destroy', $labor) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('¿Eliminar?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Sin mano de obra.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
