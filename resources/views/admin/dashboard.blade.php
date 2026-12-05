@extends('layouts.app')

@section('title', 'Dashboard - WAR STATION Admin')

@section('content')
<h2 class="mb-4">Dashboard</h2>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h6 class="card-title">Total Órdenes</h6>
                <p class="card-text display-6 fw-bold">{{ $totalOrders }}</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h6 class="card-title">Órdenes Hoy</h6>
                <p class="card-text display-6 fw-bold">{{ $ordersToday }}</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h6 class="card-title">Técnicos Activos</h6>
                <p class="card-text display-6 fw-bold">{{ $activeTechs }}</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card text-dark bg-warning">
            <div class="card-body">
                <h6 class="card-title">En espera de repuesto</h6>
                <p class="card-text display-6 fw-bold">{{ $statusCounts['esperando_repuesto'] ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<h5 class="mb-3">Órdenes por estado</h5>
<div class="row g-3">
    @foreach([
        'recibido' => ['Recibido', 'secondary'],
        'en_diagnostico' => ['En Diagnóstico', 'info'],
        'en_reparacion' => ['En Reparación', 'primary'],
        'esperando_repuesto' => ['Esperando Repuesto', 'warning'],
        'reparado' => ['Reparado', 'success'],
        'listo_para_entrega' => ['Listo para Entrega', 'success'],
        'entregado' => ['Entregado', 'dark'],
    ] as $key => [$label, $color])
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card border-{{ $color }}">
                <div class="card-body text-center">
                    <span class="badge bg-{{ $color }} mb-2">{{ $label }}</span>
                    <p class="display-6 fw-bold mb-0">{{ $statusCounts[$key] ?? 0 }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4 d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.ordenes.create') }}" class="btn btn-primary">+ Nueva Orden</a>
    <a href="{{ route('admin.clientes.create') }}" class="btn btn-outline-primary">+ Nuevo Cliente</a>
    <a href="{{ route('admin.reportes.index') }}" class="btn btn-outline-secondary">Ver Reportes</a>
</div>
@endsection
