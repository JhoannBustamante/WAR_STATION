@extends('layouts.app')
@section('title', 'Reparación')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Reparación</h2>
    <a href="{{ route('admin.ordenes.show', $repair->service_order_id) }}" class="btn btn-outline-secondary">← Orden</a>
</div>
<div class="card">
    <div class="card-body">
        <p><strong>Fecha:</strong> {{ $repair->repair_date->format('d/m/Y') }}</p>
        <p><strong>Realizada por:</strong> {{ $repair->repairedBy?->name }}</p>
        <p><strong>Trabajo realizado:</strong> {{ $repair->work_performed }}</p>
        <p class="mb-0"><strong>Exitosa:</strong> {{ $repair->is_successful ? '✅ Sí' : '❌ No' }}</p>
        @if(!$repair->is_successful)
            <p><strong>Motivo:</strong> {{ $repair->failure_reason }}</p>
        @endif
    </div>
</div>
@endsection
