@extends('layouts.guest')
@section('title', 'Página no encontrada')
@section('content')
<div class="text-center py-5">
    <h1 class="display-1 fw-bold text-secondary">404</h1>
    <h2>Página no encontrada</h2>
    <p class="text-muted">El recurso que buscas no existe.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Volver al inicio</a>
</div>
@endsection
