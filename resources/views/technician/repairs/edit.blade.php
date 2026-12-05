@extends('layouts.app')
@section('title', 'Editar Reparación')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Editar Reparación</h2>
    <a href="{{ route('technician.ordenes.show', $repair->service_order_id) }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('technician.reparacion.update', $repair) }}">
            @csrf @method('PUT')
            @include('admin.repairs._form', ['repair' => $repair])
            <button type="submit" class="btn btn-primary">Actualizar reparación</button>
        </form>
    </div>
</div>
@endsection
