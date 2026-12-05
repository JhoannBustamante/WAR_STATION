<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label">Nombre *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $customer?->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Tipo de documento *</label>
        <select name="document_type" class="form-select @error('document_type') is-invalid @enderror" required>
            @foreach(['CC','NIT','CE','PAS','OTRO'] as $type)
                <option value="{{ $type }}" {{ old('document_type', $customer?->document_type) === $type ? 'selected' : '' }}>{{ $type }}</option>
            @endforeach
        </select>
        @error('document_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Número de documento *</label>
        <input type="text" name="document_number" class="form-control @error('document_number') is-invalid @enderror"
            value="{{ old('document_number', $customer?->document_number) }}" required>
        @error('document_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Teléfono *</label>
        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
            value="{{ old('phone', $customer?->phone) }}" required>
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $customer?->email) }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label">Dirección</label>
        <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
            value="{{ old('address', $customer?->address) }}">
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label">Notas</label>
        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="2">{{ old('notes', $customer?->notes) }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-12 mb-3">
        <div class="form-check">
            <input type="checkbox" name="is_active" id="is_active" value="1" class="form-check-input"
                {{ old('is_active', $customer?->is_active ?? true) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label">Cliente activo</label>
        </div>
    </div>
</div>
