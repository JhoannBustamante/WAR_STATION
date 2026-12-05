@extends('layouts.app')
@section('title', 'Nuevo Repuesto - Catálogo')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Nuevo Repuesto</h2>
    <a href="{{ route('admin.catalogo-repuestos.index') }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.catalogo-repuestos.store') }}">
            @csrf
            @include('admin.parts-catalog._form', ['part' => null])
            <button type="submit" class="btn btn-primary">Agregar al catálogo</button>
        </form>
    </div>
</div>
@endsection
