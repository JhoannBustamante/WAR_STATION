@extends('layouts.app')
@section('title', 'Diagnóstico')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Diagnóstico</h2>
    <a href="{{ route('admin.ordenes.show', $diagnostic->service_order_id) }}" class="btn btn-outline-secondary">← Orden</a>
</div>
<div class="card">
    <div class="card-body">
        <p><strong>Fecha:</strong> {{ $diagnostic->diagnosis_date->format('d/m/Y') }}</p>
        <p><strong>Realizado por:</strong> {{ $diagnostic->diagnosedBy?->name }}</p>
        <p><strong>Hallazgos:</strong> {{ $diagnostic->findings }}</p>
        <p class="mb-0"><strong>Acción recomendada:</strong> {{ $diagnostic->recommended_action }}</p>
    </div>
</div>
@endsection
