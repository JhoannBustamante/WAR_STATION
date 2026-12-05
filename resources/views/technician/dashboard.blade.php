@extends('layouts.app')
@section('title', 'Dashboard - Técnico')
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

<h2 class="mb-4">Mis Órdenes Asignadas</h2>

@if($orders->isEmpty())
<div class="alert alert-info">No tienes órdenes asignadas.</div>
@else
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Nº Orden</th><th>Cliente</th><th>Equipo</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->customer->name }}</td>
                    <td>{{ $order->equipment->brand }} {{ $order->equipment->model }}</td>
                    <td><span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">{{ $statusLabels[$order->status] ?? $order->status }}</span></td>
                    <td>{{ $order->created_at?->format('d/m/Y') }}</td>
                    <td><a href="{{ route('technician.ordenes.show', $order) }}" class="btn btn-sm btn-outline-info">Ver</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
