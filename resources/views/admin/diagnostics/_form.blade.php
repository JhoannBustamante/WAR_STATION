<div class="mb-3">
    <label class="form-label">Fecha del diagnóstico *</label>
    <input type="date" name="diagnosis_date" class="form-control @error('diagnosis_date') is-invalid @enderror"
        value="{{ old('diagnosis_date', $diagnostic?->diagnosis_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
    @error('diagnosis_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label">Hallazgos técnicos *</label>
    <textarea name="findings" class="form-control @error('findings') is-invalid @enderror"
        rows="4" required minlength="10">{{ old('findings', $diagnostic?->findings) }}</textarea>
    @error('findings')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label">Acción recomendada *</label>
    <textarea name="recommended_action" class="form-control @error('recommended_action') is-invalid @enderror"
        rows="3" required>{{ old('recommended_action', $diagnostic?->recommended_action) }}</textarea>
    @error('recommended_action')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
