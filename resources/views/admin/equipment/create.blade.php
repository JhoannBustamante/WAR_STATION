@extends('layouts.app')
@section('title', 'Registrar Equipo')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Registrar Equipo</h2>
    <a href="{{ route('admin.equipos.index') }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.equipos.store') }}">
            @csrf
            @include('admin.equipment._form', ['equipment' => null, 'customers' => $customers, 'selectedCustomer' => $selectedCustomer ?? null])
            <button type="submit" class="btn btn-primary">Registrar equipo</button>
        </form>
    </div>
</div>
@endsection
