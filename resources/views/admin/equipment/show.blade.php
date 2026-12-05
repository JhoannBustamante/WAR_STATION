@extends('layouts.app')
@section('title', 'Equipo: ' . $equipment->brand . ' ' . $equipment->model)
@section('content')
@php
$statusColors = [
    'recibido' => 'secondary', 'en_diagnostico' => 'info', 'en_reparacion' => 'primary',
    'esperando_repuesto' => 'warning', 'reparado' => 'success',
    'listo_para_entrega' => 'success', 'entregado' => 'dark',
];
@endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>{{ $equipment->type }}: {{ $equipment->brand }} {{ $equipment->model }}</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.equipos.edit', $equipment) }}" class="btn btn-outline-primary">Editar</a>
        <a href="{{ route('admin.equipos.index') }}" class="btn btn-outline-secondary">← Volver</a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <p><strong>Cliente:</strong> <a href="{{ route('admin.clientes.show', $equipment->customer) }}">{{ $equipment->customer->name }}</a></p>
        <p><strong>Serial:</strong> {{ $equipment->serial_number ?? '—' }}</p>
        <p><strong>Color:</strong> {{ $equipment->color ?? '—' }}</p>
        <p><strong>Accesorios:</strong> {{ $equipment->accessories ?? '—' }}</p>
        <p class="mb-0"><strong>Notas:</strong> {{ $equipment->notes ?? '—' }}</p>
    </div>
</div>

<h5>Órdenes de servicio</h5>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Número</th><th>Estado</th><th>Técnico</th><th>Fecha</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($equipment->serviceOrders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td><span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">{{ $order->status }}</span></td>
                    <td>{{ $order->technician?->name ?? 'Sin asignar' }}</td>
                    <td>{{ $order->created_at?->format('d/m/Y') }}</td>
                    <td><a href="{{ route('admin.ordenes.show', $order) }}" class="btn btn-sm btn-outline-info">Ver</a></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">No hay órdenes registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
