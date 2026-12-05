<div class="mb-3">
    <label class="form-label">Fecha de reparación *</label>
    <input type="date" name="repair_date" class="form-control @error('repair_date') is-invalid @enderror"
        value="{{ old('repair_date', $repair?->repair_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
    @error('repair_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label">Trabajo realizado *</label>
    <textarea name="work_performed" class="form-control @error('work_performed') is-invalid @enderror"
        rows="4" required minlength="10">{{ old('work_performed', $repair?->work_performed) }}</textarea>
    @error('work_performed')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3 form-check">
    <input type="checkbox" name="is_successful" id="is_successful" value="1" class="form-check-input"
        onchange="document.getElementById('failure_reason_group').style.display = this.checked ? 'none' : 'block'"
        {{ old('is_successful', $repair?->is_successful ?? true) ? 'checked' : '' }}>
    <label for="is_successful" class="form-check-label">Reparación exitosa</label>
</div>
<div class="mb-3" id="failure_reason_group"
    style="display: {{ old('is_successful', $repair?->is_successful ?? true) ? 'none' : 'block' }}">
    <label class="form-label">Motivo del fracaso</label>
    <textarea name="failure_reason" class="form-control @error('failure_reason') is-invalid @enderror"
        rows="2">{{ old('failure_reason', $repair?->failure_reason) }}</textarea>
    @error('failure_reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
