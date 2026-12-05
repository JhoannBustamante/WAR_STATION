@extends('layouts.app')
@section('title', 'Equipos')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Equipos</h2>
    <a href="{{ route('admin.equipos.create') }}" class="btn btn-primary">+ Registrar equipo</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Tipo</th><th>Marca</th><th>Modelo</th><th>Serial</th><th>Cliente</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @forelse($equipment as $equip)
                <tr>
                    <td>{{ $equip->type }}</td>
                    <td>{{ $equip->brand }}</td>
                    <td>{{ $equip->model }}</td>
                    <td>{{ $equip->serial_number ?? '—' }}</td>
                    <td>{{ $equip->customer->name }}</td>
                    <td>
                        <a href="{{ route('admin.equipos.show', $equip) }}" class="btn btn-sm btn-outline-info">Ver</a>
                        <a href="{{ route('admin.equipos.edit', $equip) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No hay equipos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $equipment->links() }}</div>
@endsection
