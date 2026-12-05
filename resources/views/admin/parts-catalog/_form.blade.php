<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label">Nombre *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $part?->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Unidad *</label>
        <input type="text" name="unit" class="form-control @error('unit') is-invalid @enderror"
            value="{{ old('unit', $part?->unit ?? 'unidad') }}" required>
        @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Costo de referencia *</label>
        <input type="number" step="0.01" min="0" name="unit_cost" class="form-control @error('unit_cost') is-invalid @enderror"
            value="{{ old('unit_cost', $part?->unit_cost ?? 0) }}" required>
        @error('unit_cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="description" class="form-control" rows="2">{{ old('description', $part?->description) }}</textarea>
    </div>
    <div class="col-md-12 mb-3">
        <div class="form-check">
            <input type="checkbox" name="is_active" id="is_active" value="1" class="form-check-input"
                {{ old('is_active', $part?->is_active ?? true) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label">Repuesto activo</label>
        </div>
    </div>
</div>
