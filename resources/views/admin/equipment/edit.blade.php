@extends('layouts.app')
@section('title', 'Editar Equipo')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Editar Equipo</h2>
    <a href="{{ route('admin.equipos.show', $equipment) }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.equipos.update', $equipment) }}">
            @csrf @method('PUT')
            @include('admin.equipment._form', ['equipment' => $equipment, 'customers' => $customers, 'selectedCustomer' => null])
            <button type="submit" class="btn btn-primary">Actualizar equipo</button>
        </form>
    </div>
</div>
@endsection
