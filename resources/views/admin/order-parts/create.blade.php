@extends('layouts.app')
@section('title', 'Agregar Repuesto')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Agregar Repuesto - {{ $order->order_number }}</h2>
    <a href="{{ route('admin.ordenes.show', $order) }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.ordenes.repuestos.store', $order) }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Del catálogo (opcional)</label>
                <select id="part_catalog" class="form-select">
                    <option value="">— Escribir nombre manualmente —</option>
                    @foreach($parts as $p)
                        <option value="{{ $p->id }}" data-name="{{ $p->name }}" data-cost="{{ $p->unit_cost }}">
                            {{ $p->name }} (${{ number_format($p->unit_cost, 2) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Nombre del repuesto *</label>
                <input type="text" name="part_name" id="part_name" class="form-control @error('part_name') is-invalid @enderror"
                    value="{{ old('part_name') }}" required>
                <input type="hidden" name="part_id" id="part_id" value="">
                @error('part_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Cantidad *</label>
                    <input type="number" step="0.01" min="0.01" name="quantity" class="form-control @error('quantity') is-invalid @enderror"
                        value="{{ old('quantity', 1) }}" required>
                    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Costo unitario *</label>
                    <input type="number" step="0.01" min="0" name="unit_cost" id="unit_cost"
                        class="form-control @error('unit_cost') is-invalid @enderror"
                        value="{{ old('unit_cost', 0) }}" required>
                    @error('unit_cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Notas</label>
                    <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Agregar repuesto</button>
        </form>
    </div>
</div>
<script>
document.getElementById('part_catalog').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    if (opt.value) {
        document.getElementById('part_id').value   = opt.value;
        document.getElementById('part_name').value = opt.dataset.name;
        document.getElementById('unit_cost').value = opt.dataset.cost;
    } else {
        document.getElementById('part_id').value = '';
    }
});
</script>
@endsection
