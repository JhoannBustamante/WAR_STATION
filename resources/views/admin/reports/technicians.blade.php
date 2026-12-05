@extends('layouts.app')
@section('title', 'Reporte de Técnicos')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Rendimiento de Técnicos</h2>
    <a href="{{ route('admin.reportes.index') }}" class="btn btn-outline-secondary">← Reportes</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Técnico</th><th>Total asignadas</th><th>En progreso</th><th>Entregadas</th></tr>
            </thead>
            <tbody>
                @forelse($technicians as $tech)
                <tr>
                    <td>{{ $tech->name }}</td>
                    <td>{{ $tech->orders_as_technician_count }}</td>
                    <td>{{ $tech->pending_orders }}</td>
                    <td>{{ $tech->completed_orders }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center">No hay técnicos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
