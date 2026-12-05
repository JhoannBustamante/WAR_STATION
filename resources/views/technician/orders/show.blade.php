@extends('layouts.app')
@section('title', 'Orden ' . $orden->order_number)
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
$validTransitions = app(\App\Services\OrderStatusService::class)->getValidTransitions($orden->status);
@endphp

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h2 class="mb-1">{{ $orden->order_number }}</h2>
        <span class="badge bg-{{ $statusColors[$orden->status] ?? 'secondary' }} fs-6">{{ $statusLabels[$orden->status] ?? $orden->status }}</span>
    </div>
    <a href="{{ route('technician.ordenes.index') }}" class="btn btn-outline-secondary">← Mis Órdenes</a>
</div>

{{-- Customer & Equipment --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-secondary text-white">Cliente</div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ $orden->customer->name }}</strong></p>
                <p class="mb-1">{{ $orden->customer->document_type }} {{ $orden->customer->document_number }}</p>
                <p class="mb-0">📞 {{ $orden->customer->phone }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-secondary text-white">Equipo</div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ $orden->equipment->type }}</strong></p>
                <p class="mb-1">{{ $orden->equipment->brand }} {{ $orden->equipment->model }}</p>
                <p class="mb-0">S/N: {{ $orden->equipment->serial_number ?? '—' }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Reported problem --}}
<div class="card mb-4">
    <div class="card-header">Problema reportado</div>
    <div class="card-body">
        <p class="mb-2">{{ $orden->reported_problem }}</p>
        @if($orden->internal_notes)
            <div class="alert alert-secondary mb-0"><strong>Notas internas:</strong> {{ $orden->internal_notes }}</div>
        @endif
    </div>
</div>

{{-- Update status --}}
@if(!empty($validTransitions))
<div class="card mb-4">
    <div class="card-header bg-dark text-white">Actualizar estado</div>
    <div class="card-body">
        <form action="{{ route('technician.ordenes.status', $orden) }}" method="POST" class="row g-2">
            @csrf @method('PATCH')
            <div class="col-sm-auto">
                <select name="status" class="form-select">
                    @foreach($validTransitions as $s)
                        <option value="{{ $s }}">{{ $statusLabels[$s] ?? $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <input type="text" name="notes" class="form-control" placeholder="Nota opcional...">
            </div>
            <div class="col-sm-auto">
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Action buttons --}}
<div class="mb-4 d-flex flex-wrap gap-2">
    @if(!$orden->diagnostic)
        <a href="{{ route('technician.ordenes.diagnostico.create', $orden) }}" class="btn btn-outline-info">+ Diagnóstico</a>
    @endif
    @if(!$orden->repair)
        <a href="{{ route('technician.ordenes.reparacion.create', $orden) }}" class="btn btn-outline-warning">+ Reparación</a>
    @endif
    <a href="{{ route('technician.ordenes.repuestos.create', $orden) }}" class="btn btn-outline-secondary">+ Repuesto</a>
    <a href="{{ route('technician.ordenes.manoobra.create', $orden) }}" class="btn btn-outline-secondary">+ Mano de obra</a>
</div>

{{-- Diagnostic --}}
@if($orden->diagnostic)
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        Diagnóstico
        <a href="{{ route('technician.diagnostico.edit', $orden->diagnostic) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
    </div>
    <div class="card-body">
        <p><strong>Fecha:</strong> {{ $orden->diagnostic->diagnosis_date->format('d/m/Y') }}</p>
        <p><strong>Hallazgos:</strong> {{ $orden->diagnostic->findings }}</p>
        <p class="mb-0"><strong>Acción recomendada:</strong> {{ $orden->diagnostic->recommended_action }}</p>
    </div>
</div>
@endif

{{-- Repair --}}
@if($orden->repair)
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        Reparación
        <a href="{{ route('technician.reparacion.edit', $orden->repair) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
    </div>
    <div class="card-body">
        <p><strong>Fecha:</strong> {{ $orden->repair->repair_date->format('d/m/Y') }}</p>
        <p><strong>Trabajo:</strong> {{ $orden->repair->work_performed }}</p>
        <p class="mb-0"><strong>Exitosa:</strong> {{ $orden->repair->is_successful ? '✅ Sí' : '❌ No' }}</p>
    </div>
</div>
@endif

{{-- Costs (read-only) --}}
@if($orden->cost)
<div class="card mb-4 border-success">
    <div class="card-header bg-success text-white">Costos (solo lectura)</div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-3"><p class="text-muted mb-1">Repuestos</p><h5>${{ number_format($orden->cost->parts_total, 2) }}</h5></div>
            <div class="col-3"><p class="text-muted mb-1">M. de Obra</p><h5>${{ number_format($orden->cost->labor_total, 2) }}</h5></div>
            <div class="col-3"><p class="text-muted mb-1">Otros</p><h5>${{ number_format($orden->cost->other_costs, 2) }}</h5></div>
            <div class="col-3 border-start"><p class="text-muted mb-1">TOTAL</p><h4 class="text-success">${{ number_format($orden->cost->total, 2) }}</h4></div>
        </div>
    </div>
</div>
@endif

{{-- Status history --}}
<div class="card">
    <div class="card-header">Historial</div>
    <ul class="list-group list-group-flush">
        @foreach($orden->statusHistory->sortByDesc('changed_at') as $h)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span class="badge bg-{{ $statusColors[$h->to_status] ?? 'secondary' }}">{{ $statusLabels[$h->to_status] ?? $h->to_status }}</span>
            <small class="text-muted">{{ $h->changed_at->format('d/m/Y H:i') }}</small>
        </li>
        @endforeach
    </ul>
</div>
@endsection
