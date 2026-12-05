@extends('layouts.app')
@section('title', 'Editar Orden')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Editar Orden {{ $orden->order_number }}</h2>
    <a href="{{ route('admin.ordenes.show', $orden) }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.ordenes.update', $orden) }}">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Cliente</label>
                    <select name="customer_id" class="form-select">
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ $orden->customer_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Equipo</label>
                    <select name="equipment_id" class="form-select">
                        @foreach($equipment as $e)
                            <option value="{{ $e->id }}" {{ $orden->equipment_id == $e->id ? 'selected' : '' }}>
                                {{ $e->brand }} {{ $e->model }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Técnico</label>
                    <select name="technician_id" class="form-select">
                        <option value="">— Sin asignar —</option>
                        @foreach($technicians as $t)
                            <option value="{{ $t->id }}" {{ $orden->technician_id == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha estimada de entrega</label>
                    <input type="date" name="estimated_delivery" class="form-control"
                        value="{{ $orden->estimated_delivery?->format('Y-m-d') }}">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Problema reportado</label>
                    <textarea name="reported_problem" class="form-control" rows="3">{{ $orden->reported_problem }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Notas para el cliente</label>
                    <textarea name="customer_notes" class="form-control" rows="3">{{ $orden->customer_notes }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Notas internas</label>
                    <textarea name="internal_notes" class="form-control" rows="3">{{ $orden->internal_notes }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
        </form>
    </div>
</div>
@endsection
