@extends('layouts.app')
@section('title', 'Crear Usuario')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Crear Usuario</h2>
    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.usuarios.store') }}">
            @csrf
            @include('admin.users._form', ['user' => null, 'isCreate' => true])
            <button type="submit" class="btn btn-primary">Crear usuario</button>
        </form>
    </div>
</div>
@endsection
