@extends('layouts.app')
@section('title', 'Registrar Diagnóstico')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Diagnóstico - {{ $order->order_number }}</h2>
    <a href="{{ route('technician.ordenes.show', $order) }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('technician.ordenes.diagnostico.store', $order) }}">
            @csrf
            @include('admin.diagnostics._form', ['diagnostic' => null])
            <button type="submit" class="btn btn-primary">Registrar diagnóstico</button>
        </form>
    </div>
</div>
@endsection
