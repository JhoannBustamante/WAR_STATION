@extends('layouts.app')
@section('title', 'Editar Cliente')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Editar Cliente</h2>
    <a href="{{ route('admin.clientes.show', $customer) }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.clientes.update', $customer) }}">
            @csrf @method('PUT')
            @include('admin.customers._form', ['customer' => $customer])
            <button type="submit" class="btn btn-primary">Actualizar cliente</button>
        </form>
    </div>
</div>
@endsection
