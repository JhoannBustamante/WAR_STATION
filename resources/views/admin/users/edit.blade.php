@extends('layouts.app')
@section('title', 'Editar Usuario')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Editar Usuario</h2>
    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.usuarios.update', $user) }}">
            @csrf @method('PUT')
            @include('admin.users._form', ['user' => $user, 'isCreate' => false])
            <button type="submit" class="btn btn-primary">Actualizar usuario</button>
        </form>
    </div>
</div>
@endsection
