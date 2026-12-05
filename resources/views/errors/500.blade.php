@extends('layouts.guest')
@section('title', 'Error del servidor')
@section('content')
<div class="text-center py-5">
    <h1 class="display-1 fw-bold text-danger">500</h1>
    <h2>Error interno del servidor</h2>
    <p class="text-muted">Ha ocurrido un error inesperado. Por favor intenta nuevamente.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Volver al inicio</a>
</div>
@endsection
