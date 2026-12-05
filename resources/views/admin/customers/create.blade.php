@extends('layouts.app')
@section('title', 'Nuevo Cliente')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Nuevo Cliente</h2>
    <a href="{{ route('admin.clientes.index') }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.clientes.store') }}">
            @csrf
            @include('admin.customers._form', ['customer' => null])
            <button type="submit" class="btn btn-primary">Crear cliente</button>
        </form>
    </div>
</div>
@endsection
