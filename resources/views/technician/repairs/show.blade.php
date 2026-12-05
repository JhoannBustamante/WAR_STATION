@extends('layouts.app')
@section('title', 'Reparación')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Reparación</h2>
    <a href="{{ route('technician.ordenes.show', $repair->service_order_id) }}" class="btn btn-outline-secondary">← Orden</a>
</div>
<div class="card">
    <div class="card-body">
        <p><strong>Fecha:</strong> {{ $repair->repair_date->format('d/m/Y') }}</p>
        <p><strong>Trabajo realizado:</strong> {{ $repair->work_performed }}</p>
        <p class="mb-0"><strong>Exitosa:</strong> {{ $repair->is_successful ? '✅ Sí' : '❌ No' }}</p>
    </div>
</div>
@endsection
