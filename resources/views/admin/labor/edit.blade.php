@extends('layouts.app')
@section('title', 'Editar Mano de Obra')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Editar Mano de Obra</h2>
    <a href="{{ route('admin.ordenes.show', $labor->service_order_id) }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.manoobra.update', $labor) }}">
            @csrf @method('PUT')
            @include('admin.labor._form', ['labor' => $labor, 'technicians' => $technicians])
            <button type="submit" class="btn btn-primary">Actualizar</button>
        </form>
    </div>
</div>
@endsection
