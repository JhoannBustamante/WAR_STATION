@extends('layouts.app')
@section('title', 'Órdenes de Servicio')
@section('content')
@php
$statusLabels = [
    'recibido' => 'Recibido', 'en_diagnostico' => 'En Diagnóstico', 'en_reparacion' => 'En Reparación',
    'esperando_repuesto' => 'Esperando Repuesto', 'reparado' => 'Reparado',
    'listo_para_entrega' => 'Listo para Entrega', 'entregado' => 'Entregado',
];
$statusColors = [
    'recibido' => 'secondary', 'en_diagnostico' => 'info', 'en_reparacion' => 'primary',
    'esperando_repuesto' => 'warning', 'reparado' => 'success',
    'listo_para_entrega' => 'success', 'entregado' => 'dark',
];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Órdenes de Servicio</h2>
    <a href="{{ route('admin.ordenes.create') }}" class="btn btn-primary">+ Nueva orden</a>
</div>

<form method="GET" class="mb-3 row g-2">
    <div class="col-sm-auto">
        <select name="status" class="form-select">
            <option value="">Todos los estados</option>
            @foreach($statuses as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ $statusLabels[$s] }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-auto">
        <button type="submit" class="btn btn-outline-secondary">Filtrar</button>
        @if(request('status'))
            <a href="{{ route('admin.ordenes.index') }}" class="btn btn-outline-danger">Limpiar</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Nº Orden</th><th>Código</th><th>Cliente</th><th>Equipo</th><th>Técnico</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td><code>{{ $order->tracking_code }}</code></td>
                    <td>{{ $order->customer->name }}</td>
                    <td>{{ $order->equipment->brand }} {{ $order->equipment->model }}</td>
                    <td>{{ $order->technician?->name ?? '—' }}</td>
                    <td><span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">{{ $statusLabels[$order->status] ?? $order->status }}</span></td>
                    <td>{{ $order->created_at?->format('d/m/Y') }}</td>
                    <td><a href="{{ route('admin.ordenes.show', $order) }}" class="btn btn-sm btn-outline-info">Ver</a></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center">No hay órdenes registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
