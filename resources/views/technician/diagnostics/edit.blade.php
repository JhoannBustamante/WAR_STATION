@extends('layouts.app')
@section('title', 'Editar Diagnóstico')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Editar Diagnóstico</h2>
    <a href="{{ route('technician.ordenes.show', $diagnostic->service_order_id) }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('technician.diagnostico.update', $diagnostic) }}">
            @csrf @method('PUT')
            @include('admin.diagnostics._form', ['diagnostic' => $diagnostic])
            <button type="submit" class="btn btn-primary">Actualizar diagnóstico</button>
        </form>
    </div>
</div>
@endsection
