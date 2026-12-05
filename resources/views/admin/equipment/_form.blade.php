<div class="row">
    <div class="col-md-12 mb-3">
        <label class="form-label">Cliente *</label>
        <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
            <option value="">— Seleccionar cliente —</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}"
                    {{ old('customer_id', $equipment?->customer_id ?? $selectedCustomer?->id) == $c->id ? 'selected' : '' }}>
                    {{ $c->name }} ({{ $c->document_type }} {{ $c->document_number }})
                </option>
            @endforeach
        </select>
        @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Tipo *</label>
        <input type="text" name="type" class="form-control @error('type') is-invalid @enderror"
            placeholder="Laptop, Desktop, Celular..."
            value="{{ old('type', $equipment?->type) }}" required>
        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Marca *</label>
        <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror"
            value="{{ old('brand', $equipment?->brand) }}" required>
        @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Modelo *</label>
        <input type="text" name="model" class="form-control @error('model') is-invalid @enderror"
            value="{{ old('model', $equipment?->model) }}" required>
        @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Número de serie</label>
        <input type="text" name="serial_number" class="form-control @error('serial_number') is-invalid @enderror"
            value="{{ old('serial_number', $equipment?->serial_number) }}">
        @error('serial_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Color</label>
        <input type="text" name="color" class="form-control @error('color') is-invalid @enderror"
            value="{{ old('color', $equipment?->color) }}">
        @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label">Accesorios entregados</label>
        <textarea name="accessories" class="form-control" rows="2">{{ old('accessories', $equipment?->accessories) }}</textarea>
    </div>
    <div class="col-md-12 mb-3">
        <label class="form-label">Notas</label>
        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $equipment?->notes) }}</textarea>
    </div>
</div>
