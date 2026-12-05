@extends('layouts.app')
@section('title', 'Reportes')
@section('content')
<h2 class="mb-4">Reportes</h2>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Órdenes de Servicio</h5>
                <p class="text-muted">Filtrar y exportar órdenes por estado, técnico y fechas.</p>
                <a href="{{ route('admin.reportes.orders') }}" class="btn btn-primary">Ver reporte</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Rendimiento de Técnicos</h5>
                <p class="text-muted">Ver órdenes completadas y en progreso por técnico.</p>
                <a href="{{ route('admin.reportes.technicians') }}" class="btn btn-primary">Ver reporte</a>
            </div>
        </div>
    </div>
</div>
@endsection
