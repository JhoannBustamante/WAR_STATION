@extends('layouts.app')
@section('title', 'Registrar Mano de Obra')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Mano de obra - {{ $order->order_number }}</h2>
    <a href="{{ route('technician.ordenes.show', $order) }}" class="btn btn-outline-secondary">← Volver</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('technician.ordenes.manoobra.store', $order) }}">
            @csrf
            @include('admin.labor._form', ['labor' => null])
            <input type="hidden" name="performed_by" value="{{ auth()->id() }}">
            <button type="submit" class="btn btn-primary">Registrar</button>
        </form>
    </div>
</div>
@endsection
