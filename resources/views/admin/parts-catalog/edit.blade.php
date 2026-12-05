@extends('layouts.app')
@section('title', 'Editar Repuesto')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Editar Repuesto</h2>
    <a href="{{ route('admin.catalogo-repuestos.index') }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.catalogo-repuestos.update', $part) }}">
            @csrf @method('PUT')
            @include('admin.parts-catalog._form', ['part' => $part])
            <button type="submit" class="btn btn-primary">Actualizar</button>
        </form>
    </div>
</div>
@endsection
