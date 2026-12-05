@extends('layouts.guest')
@section('title', 'Acceso denegado')
@section('content')
<div class="text-center py-5">
    <h1 class="display-1 fw-bold text-danger">403</h1>
    <h2>Acceso denegado</h2>
    <p class="text-muted">No tienes permiso para acceder a esta sección.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Volver al inicio</a>
</div>
@endsection
