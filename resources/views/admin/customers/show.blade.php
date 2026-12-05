@extends('layouts.app')
@section('title', 'Cliente: ' . $customer->name)
@section('content')
@php
$statusLabels = [
    'recibido' => 'Recibido', 'en_diagnostico' => 'En Diagnóstico',
    'en_reparacion' => 'En Reparación', 'esperando_repuesto' => 'Esperando Repuesto',
    'reparado' => 'Reparado', 'listo_para_entrega' => 'Listo para Entrega',
    'entregado' => 'Entregado',
];
$statusColors = [
    'recibido' => 'secondary', 'en_diagnostico' => 'info', 'en_reparacion' => 'primary',
    'esperando_repuesto' => 'warning', 'reparado' => 'success',
    'listo_para_entrega' => 'success', 'entregado' => 'dark',
];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>{{ $customer->name }}</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.clientes.edit', $customer) }}" class="btn btn-outline-primary">Editar</a>
        <a href="{{ route('admin.clientes.index') }}" class="btn btn-outline-secondary">← Volver</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">Información del cliente</div>
            <div class="card-body">
                <p><strong>Documento:</strong> {{ $customer->document_type }} {{ $customer->document_number }}</p>
                <p><strong>Teléfono:</strong> {{ $customer->phone }}</p>
                <p><strong>Email:</strong> {{ $customer->email ?? '—' }}</p>
                <p><strong>Dirección:</strong> {{ $customer->address ?? '—' }}</p>
                <p class="mb-0"><strong>Estado:</strong>
                    <span class="badge bg-{{ $customer->is_active ? 'success' : 'secondary' }}">
                        {{ $customer->is_active ? 'Activo' : 'Inactivo' }}
                    </span>
                </p>
            </div>
        </div>
    </div>
</div>

<h5>Equipos registrados</h5>
<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Tipo</th><th>Marca</th><th>Modelo</th><th>Serial</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($customer->equipment as $equip)
                <tr>
                    <td>{{ $equip->type }}</td>
                    <td>{{ $equip->brand }}</td>
                    <td>{{ $equip->model }}</td>
                    <td>{{ $equip->serial_number ?? '—' }}</td>
                    <td><a href="{{ route('admin.equipos.show', $equip) }}" class="btn btn-sm btn-outline-info">Ver</a></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">No hay equipos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<h5>Órdenes de servicio</h5>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Número</th><th>Equipo</th><th>Estado</th><th>Técnico</th><th>Fecha</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($customer->serviceOrders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->equipment->brand ?? '—' }} {{ $order->equipment->model ?? '' }}</td>
                    <td><span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">{{ $statusLabels[$order->status] ?? $order->status }}</span></td>
                    <td>{{ $order->technician?->name ?? 'Sin asignar' }}</td>
                    <td>{{ $order->created_at?->format('d/m/Y') }}</td>
                    <td><a href="{{ route('admin.ordenes.show', $order) }}" class="btn btn-sm btn-outline-info">Ver</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No hay órdenes registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
