<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Nombre *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $user?->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $user?->email) }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Contraseña {{ $isCreate ? '*' : '(dejar vacío para no cambiar)' }}</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
            {{ $isCreate ? 'required' : '' }}>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Confirmar contraseña</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Rol *</label>
        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
            <option value="technician" {{ old('role', $user?->role) === 'technician' ? 'selected' : '' }}>Técnico</option>
            <option value="admin" {{ old('role', $user?->role) === 'admin' ? 'selected' : '' }}>Administrador</option>
        </select>
        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
            value="{{ old('phone', $user?->phone) }}">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3 d-flex align-items-end">
        <div class="form-check">
            <input type="checkbox" name="is_active" id="is_active" value="1" class="form-check-input"
                {{ old('is_active', $user?->is_active ?? true) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label">Usuario activo</label>
        </div>
    </div>
</div>
