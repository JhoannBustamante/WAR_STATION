@extends('layouts.app')
@section('title', 'Catálogo de Repuestos')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Catálogo de Repuestos</h2>
    <a href="{{ route('admin.catalogo-repuestos.create') }}" class="btn btn-primary">+ Nuevo repuesto</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Nombre</th><th>Unidad</th><th>Costo ref.</th><th>Activo</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($parts as $part)
                <tr>
                    <td>{{ $part->name }}</td>
                    <td>{{ $part->unit }}</td>
                    <td>${{ number_format($part->unit_cost, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $part->is_active ? 'success' : 'secondary' }}">
                            {{ $part->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.catalogo-repuestos.edit', $part) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        <form action="{{ route('admin.catalogo-repuestos.destroy', $part) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('¿Eliminar del catálogo?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">No hay repuestos en el catálogo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $parts->links() }}</div>
@endsection
