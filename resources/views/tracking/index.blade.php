@extends('layouts.guest')

@section('title', 'Consultar mi reparación - WAR STATION')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center py-4">
                <h2 class="mb-1">🔍 Consulta tu reparación</h2>
                <p class="mb-0 text-light opacity-75">Ingresa tu código de seguimiento para ver el estado</p>
            </div>
            <div class="card-body p-4">
                @if(isset($error))
                    <div class="alert alert-warning">
                        <strong>{{ $error }}</strong>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $e)
                            <p class="mb-0">{{ $e }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('tracking.search') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="tracking_code" class="form-label fw-semibold">Código de seguimiento</label>
                        <input type="text" name="tracking_code" id="tracking_code"
                            class="form-control form-control-lg @error('tracking_code') is-invalid @enderror"
                            placeholder="Ej: WAR-2026-X7K92M"
                            value="{{ old('tracking_code') }}"
                            style="text-transform: uppercase; letter-spacing: 2px;"
                            required>
                        @error('tracking_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-dark btn-lg w-100">Consultar</button>
                </form>

                <hr class="my-4">
                <p class="text-muted text-center small mb-0">
                    El código de seguimiento fue entregado al momento de registrar el equipo para reparación.
                    Tiene el formato <strong>WAR-YYYY-XXXXXX</strong>.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
