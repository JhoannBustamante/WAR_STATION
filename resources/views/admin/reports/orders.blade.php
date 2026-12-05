@extends('layouts.app')
@section('title', 'Reporte de Órdenes')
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
    <h2>Reporte de Órdenes</h2>
    <a href="{{ route('admin.reportes.index') }}" class="btn btn-outline-secondary">← Reportes</a>
</div>

<form method="GET" class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="status" class="form-select">
                    <option value="">Todos</option>
                    @foreach($statuses as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ $statusLabels[$s] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Técnico</label>
                <select name="technician_id" class="form-select">
                    <option value="">Todos</option>
                    @foreach($technicians as $t)
                        <option value="{{ $t->id }}" {{ request('technician_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Desde</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Hasta</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </div>
    </div>
</form>

@if(isset($orders))
<p class="text-muted">{{ $orders->total() }} resultados encontrados.</p>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Nº Orden</th><th>Cliente</th><th>Equipo</th><th>Estado</th><th>Técnico</th><th>Fecha</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->customer->name }}</td>
                    <td>{{ $order->equipment->brand }} {{ $order->equipment->model }}</td>
                    <td><span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">{{ $statusLabels[$order->status] ?? $order->status }}</span></td>
                    <td>{{ $order->technician?->name ?? '—' }}</td>
                    <td>{{ $order->created_at?->format('d/m/Y') }}</td>
                    <td><a href="{{ route('admin.ordenes.show', $order) }}" class="btn btn-sm btn-outline-info">Ver</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endif
@endsection
