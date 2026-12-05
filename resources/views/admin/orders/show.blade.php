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
@endphp

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h2 class="mb-1">{{ $orden->order_number }}</h2>
        <code>{{ $orden->tracking_code }}</code>
        <button class="btn btn-sm btn-outline-secondary ms-2"
            onclick="navigator.clipboard.writeText('{{ $orden->tracking_code }}').then(() => alert('¡Copiado!'))">
            Copiar código
        </button>
        <span class="badge bg-{{ $statusColors[$orden->status] ?? 'secondary' }} ms-2">{{ $statusLabels[$orden->status] ?? $orden->status }}</span>
    </div>
    <div class="d-flex flex-wrap gap-1">
        <a href="{{ route('admin.ordenes.edit', $orden) }}" class="btn btn-sm btn-outline-primary">Editar</a>
        <a href="{{ route('admin.ordenes.index') }}" class="btn btn-sm btn-outline-secondary">← Volver</a>
    </div>
</div>

{{-- Customer & Equipment --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-secondary text-white">Cliente</div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ $orden->customer->name }}</strong></p>
                <p class="mb-1">{{ $orden->customer->document_type }} {{ $orden->customer->document_number }}</p>
                <p class="mb-0">📞 {{ $orden->customer->phone }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-secondary text-white">Equipo</div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ $orden->equipment->type }}</strong></p>
                <p class="mb-1">{{ $orden->equipment->brand }} {{ $orden->equipment->model }}</p>
                <p class="mb-0">S/N: {{ $orden->equipment->serial_number ?? '—' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-secondary text-white">Técnico asignado</div>
            <div class="card-body">
                <p class="mb-2">{{ $orden->technician?->name ?? 'Sin asignar' }}</p>
                <form action="{{ route('admin.ordenes.assign', $orden) }}" method="POST" class="d-flex gap-2">
                    @csrf @method('PATCH')
                    <select name="technician_id" class="form-select form-select-sm">
                        @foreach($technicians as $t)
                            <option value="{{ $t->id }}" {{ $orden->technician_id == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Asignar</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Status update --}}
<div class="card mb-4">
    <div class="card-header bg-dark text-white">Cambiar estado</div>
    <div class="card-body">
        <form action="{{ route('admin.ordenes.status', $orden) }}" method="POST" class="row g-2">
            @csrf @method('PATCH')
            <div class="col-sm-auto">
                <select name="status" class="form-select">
                    @foreach($statuses as $s)
                        <option value="{{ $s }}" {{ $orden->status === $s ? 'selected' : '' }}>{{ $statusLabels[$s] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <input type="text" name="notes" class="form-control" placeholder="Nota opcional...">
            </div>
            <div class="col-sm-auto">
                <button type="submit" class="btn btn-primary">Actualizar estado</button>
            </div>
        </form>
    </div>
</div>

{{-- Reported problem + notes --}}
<div class="card mb-4">
    <div class="card-header">Problema reportado</div>
    <div class="card-body">
        <p class="mb-3">{{ $orden->reported_problem }}</p>
        <div class="row">
            <div class="col-md-6">
                <strong>Notas para el cliente:</strong>
                <p class="mt-1">{{ $orden->customer_notes ?? 'Sin notas' }}</p>
            </div>
            <div class="col-md-6">
                <strong>Notas internas:</strong>
                <p class="mt-1">{{ $orden->internal_notes ?? 'Sin notas' }}</p>
            </div>
        </div>
        @if($orden->estimated_delivery)
            <p><strong>Fecha estimada de entrega:</strong> {{ $orden->estimated_delivery->format('d/m/Y') }}</p>
        @endif
    </div>
</div>

{{-- Diagnostic --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Diagnóstico</span>
        @if(!$orden->diagnostic)
            <a href="{{ route('admin.ordenes.diagnostico.create', $orden) }}" class="btn btn-sm btn-outline-primary">+ Agregar</a>
        @else
            <a href="{{ route('admin.diagnostico.edit', $orden->diagnostic) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
        @endif
    </div>
    <div class="card-body">
        @if($orden->diagnostic)
            <p><strong>Fecha:</strong> {{ $orden->diagnostic->diagnosis_date->format('d/m/Y') }}</p>
            <p><strong>Hallazgos:</strong> {{ $orden->diagnostic->findings }}</p>
            <p class="mb-0"><strong>Acción recomendada:</strong> {{ $orden->diagnostic->recommended_action }}</p>
        @else
            <p class="text-muted mb-0">Sin diagnóstico registrado.</p>
        @endif
    </div>
</div>

{{-- Repair --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Reparación</span>
        @if(!$orden->repair)
            <a href="{{ route('admin.ordenes.reparacion.create', $orden) }}" class="btn btn-sm btn-outline-primary">+ Agregar</a>
        @else
            <a href="{{ route('admin.reparacion.edit', $orden->repair) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
        @endif
    </div>
    <div class="card-body">
        @if($orden->repair)
            <p><strong>Fecha:</strong> {{ $orden->repair->repair_date->format('d/m/Y') }}</p>
            <p><strong>Trabajo realizado:</strong> {{ $orden->repair->work_performed }}</p>
            <p class="mb-0"><strong>Exitosa:</strong> {{ $orden->repair->is_successful ? '✅ Sí' : '❌ No' }}</p>
            @if(!$orden->repair->is_successful)
                <p class="mb-0"><strong>Motivo:</strong> {{ $orden->repair->failure_reason }}</p>
            @endif
        @else
            <p class="text-muted mb-0">Sin reparación registrada.</p>
        @endif
    </div>
</div>

{{-- Parts used --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Repuestos utilizados</span>
        <a href="{{ route('admin.ordenes.repuestos.create', $orden) }}" class="btn btn-sm btn-outline-primary">+ Agregar</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light">
                <tr><th>Repuesto</th><th>Cantidad</th><th>Costo unit.</th><th>Subtotal</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($orden->orderParts as $part)
                <tr>
                    <td>{{ $part->part_name }}</td>
                    <td>{{ $part->quantity }}</td>
                    <td>${{ number_format($part->unit_cost, 2) }}</td>
                    <td>${{ number_format($part->subtotal, 2) }}</td>
                    <td>
                        <a href="{{ route('admin.repuestos.edit', $part) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        <form action="{{ route('admin.repuestos.destroy', $part) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('¿Eliminar repuesto?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">Sin repuestos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Labor --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Mano de obra</span>
        <a href="{{ route('admin.ordenes.manoobra.create', $orden) }}" class="btn btn-sm btn-outline-primary">+ Agregar</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light">
                <tr><th>Descripción</th><th>Horas</th><th>Tarifa/h</th><th>Costo fijo</th><th>Subtotal</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($orden->labor as $labor)
                <tr>
                    <td>{{ $labor->description }}</td>
                    <td>{{ $labor->hours ?? '—' }}</td>
                    <td>{{ $labor->rate_per_hour ? '$' . number_format($labor->rate_per_hour, 2) : '—' }}</td>
                    <td>{{ $labor->flat_cost ? '$' . number_format($labor->flat_cost, 2) : '—' }}</td>
                    <td>${{ number_format($labor->subtotal, 2) }}</td>
                    <td>
                        <a href="{{ route('admin.manoobra.edit', $labor) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        <form action="{{ route('admin.manoobra.destroy', $labor) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('¿Eliminar?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Sin mano de obra registrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Costs Summary --}}
@if($orden->cost)
<div class="card mb-4 border-success">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <span>Resumen de costos</span>
        <a href="{{ route('admin.ordenes.costos.show', $orden) }}" class="btn btn-sm btn-light">Editar costos</a>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-3">
                <p class="text-muted mb-1">Repuestos</p>
                <h5>${{ number_format($orden->cost->parts_total, 2) }}</h5>
            </div>
            <div class="col-md-3">
                <p class="text-muted mb-1">Mano de obra</p>
                <h5>${{ number_format($orden->cost->labor_total, 2) }}</h5>
            </div>
            <div class="col-md-3">
                <p class="text-muted mb-1">Otros costos</p>
                <h5>${{ number_format($orden->cost->other_costs, 2) }}</h5>
            </div>
            <div class="col-md-3 border-start">
                <p class="text-muted mb-1">TOTAL</p>
                <h4 class="text-success fw-bold">${{ number_format($orden->cost->total, 2) }}</h4>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Status History --}}
<div class="card mb-4">
    <div class="card-header">Historial de estados</div>
    <ul class="list-group list-group-flush">
        @forelse($orden->statusHistory->sortByDesc('changed_at') as $h)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-{{ $statusColors[$h->to_status] ?? 'secondary' }}">{{ $statusLabels[$h->to_status] ?? $h->to_status }}</span>
                @if($h->notes) <small class="text-muted ms-2">{{ $h->notes }}</small> @endif
            </div>
            <small class="text-muted">{{ $h->changedBy?->name }} · {{ $h->changed_at->format('d/m/Y H:i') }}</small>
        </li>
        @empty
        <li class="list-group-item text-muted">Sin historial.</li>
        @endforelse
    </ul>
</div>
@endsection
