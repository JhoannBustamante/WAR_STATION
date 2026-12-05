@extends('layouts.app')
@section('title', 'Clientes - Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Clientes</h2>
    <a href="{{ route('admin.clientes.create') }}" class="btn btn-primary">+ Nuevo cliente</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group" style="max-width:400px">
        <input type="text" name="search" class="form-control" placeholder="Buscar por nombre, documento o teléfono..."
            value="{{ request('search') }}">
        <button class="btn btn-outline-secondary" type="submit">Buscar</button>
        @if(request('search'))
            <a href="{{ route('admin.clientes.index') }}" class="btn btn-outline-danger">✕</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Documento</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Activo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->document_type }} {{ $customer->document_number }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->email ?? '—' }}</td>
                    <td>
                        <span class="badge bg-{{ $customer->is_active ? 'success' : 'secondary' }}">
                            {{ $customer->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.clientes.show', $customer) }}" class="btn btn-sm btn-outline-info">Ver</a>
                        <a href="{{ route('admin.clientes.edit', $customer) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No hay clientes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $customers->links() }}</div>
@endsection
