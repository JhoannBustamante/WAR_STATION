@extends('layouts.app')
@section('title', 'Repuesto: ' . $part->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>{{ $part->name }}</h2>
    <a href="{{ route('admin.catalogo-repuestos.index') }}" class="btn btn-outline-secondary">← Catálogo</a>
</div>
<div class="card">
    <div class="card-body">
        <p><strong>Unidad:</strong> {{ $part->unit }}</p>
        <p><strong>Costo de referencia:</strong> ${{ number_format($part->unit_cost, 2) }}</p>
        <p><strong>Descripción:</strong> {{ $part->description ?? '—' }}</p>
        <p class="mb-0"><strong>Activo:</strong> {{ $part->is_active ? 'Sí' : 'No' }}</p>
    </div>
</div>
@endsection
