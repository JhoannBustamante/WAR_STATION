<div class="mb-3">
    <label class="form-label">Descripción *</label>
    <input type="text" name="description" class="form-control @error('description') is-invalid @enderror"
        value="{{ old('description', $labor?->description) }}" required>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" id="use_hourly" onchange="toggleCostType(this.checked)"
            {{ old('hours') || $labor?->hours ? 'checked' : '' }}>
        <label class="form-check-label" for="use_hourly">Cobrar por horas (desactivar para costo fijo)</label>
    </div>
</div>

<div class="row" id="hourly_fields" style="{{ old('hours') || $labor?->hours ? '' : 'display:none' }}">
    <div class="col-md-4 mb-3">
        <label class="form-label">Horas</label>
        <input type="number" step="0.1" min="0.1" name="hours" class="form-control"
            value="{{ old('hours', $labor?->hours) }}">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Tarifa por hora</label>
        <input type="number" step="0.01" min="0" name="rate_per_hour" class="form-control"
            value="{{ old('rate_per_hour', $labor?->rate_per_hour) }}">
    </div>
</div>

<div class="mb-3" id="flat_cost_field" style="{{ old('hours') || $labor?->hours ? 'display:none' : '' }}">
    <label class="form-label">Costo fijo</label>
    <input type="number" step="0.01" min="0" name="flat_cost" class="form-control"
        value="{{ old('flat_cost', $labor?->flat_cost) }}">
    @error('flat_cost')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
</div>

<script>
function toggleCostType(isHourly) {
    document.getElementById('hourly_fields').style.display   = isHourly ? '' : 'none';
    document.getElementById('flat_cost_field').style.display = isHourly ? 'none' : '';
}
</script>
