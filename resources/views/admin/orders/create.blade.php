@extends('layouts.app')
@section('title', 'Nueva Orden de Servicio')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Nueva Orden de Servicio</h2>
    <a href="{{ route('admin.ordenes.index') }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.ordenes.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Cliente *</label>
                    <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">— Seleccionar cliente —</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Equipo *</label>
                    <select name="equipment_id" id="equipment_id" class="form-select @error('equipment_id') is-invalid @enderror" required>
                        <option value="">— Seleccionar equipo —</option>
                        @foreach($equipment as $e)
                            <option value="{{ $e->id }}" data-customer="{{ $e->customer_id }}" {{ old('equipment_id') == $e->id ? 'selected' : '' }}>
                                {{ $e->brand }} {{ $e->model }} ({{ $e->customer->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('equipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Técnico asignado</label>
                    <select name="technician_id" class="form-select @error('technician_id') is-invalid @enderror">
                        <option value="">— Sin asignar —</option>
                        @foreach($technicians as $t)
                            <option value="{{ $t->id }}" {{ old('technician_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                        @endforeach
                    </select>
                    @error('technician_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha estimada de entrega</label>
                    <input type="date" name="estimated_delivery" class="form-control @error('estimated_delivery') is-invalid @enderror"
                        value="{{ old('estimated_delivery') }}">
                    @error('estimated_delivery')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Problema reportado *</label>
                    <textarea name="reported_problem" class="form-control @error('reported_problem') is-invalid @enderror"
                        rows="3" required minlength="10">{{ old('reported_problem') }}</textarea>
                    @error('reported_problem')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Notas para el cliente</label>
                    <textarea name="customer_notes" class="form-control" rows="3">{{ old('customer_notes') }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Notas internas</label>
                    <textarea name="internal_notes" class="form-control" rows="3">{{ old('internal_notes') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Crear orden</button>
        </form>
    </div>
</div>

<script>
document.getElementById('customer_id').addEventListener('change', function() {
    const customerId = this.value;
    const equipSelect = document.getElementById('equipment_id');
    Array.from(equipSelect.options).forEach(opt => {
        if (!opt.value) return;
        opt.style.display = (!customerId || opt.dataset.customer === customerId) ? '' : 'none';
    });
    equipSelect.value = '';
});
</script>
@endsection
