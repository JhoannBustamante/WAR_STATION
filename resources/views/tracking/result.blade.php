@extends('layouts.guest')

@section('title', 'Estado de tu reparación - WAR STATION')

@section('content')
@php
$statusLabels = [
    'recibido'           => 'Recibido',
    'en_diagnostico'     => 'En Diagnóstico',
    'en_reparacion'      => 'En Reparación',
    'esperando_repuesto' => 'Esperando Repuesto',
    'reparado'           => 'Reparado',
    'listo_para_entrega' => 'Listo para Entrega',
    'entregado'          => 'Entregado',
];
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        {{-- Header Card --}}
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Orden: {{ $publicData['order_number'] }}</h4>
                    <span class="badge bg-secondary fs-6">{{ $publicData['tracking_code'] }}</span>
                </div>
            </div>
            <div class="card-body">
                {{-- Equipment Info --}}
                <h5 class="card-title">Equipo</h5>
                <p class="mb-1"><strong>Tipo:</strong> {{ $publicData['equipment_type'] }}</p>
                <p class="mb-1"><strong>Marca:</strong> {{ $publicData['equipment_brand'] }}</p>
                <p class="mb-3"><strong>Modelo:</strong> {{ $publicData['equipment_model'] }}</p>

                <h5 class="card-title">Problema reportado</h5>
                <p class="mb-3">{{ $publicData['reported_problem'] }}</p>

                @if($publicData['estimated_delivery'])
                    <div class="alert alert-info mb-3">
                        <strong>📅 Fecha estimada de entrega:</strong> {{ $publicData['estimated_delivery'] }}
                    </div>
                @endif

                @if($publicData['customer_notes'])
                    <div class="alert alert-secondary mb-3">
                        <strong>📝 Nota para el cliente:</strong><br>
                        {{ $publicData['customer_notes'] }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Progress Bar --}}
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Progreso de la reparación</h5>
            </div>
            <div class="card-body">
                @php $currentIndex = $publicData['current_index']; @endphp
                <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
                    @foreach($publicData['statuses'] as $i => $status)
                        @php
                            if ($i < $currentIndex) {
                                $cls = 'bg-success text-white';
                                $icon = '✅';
                            } elseif ($i === $currentIndex) {
                                $cls = 'bg-primary text-white';
                                $icon = '🔄';
                            } else {
                                $cls = 'bg-light text-muted border';
                                $icon = '⬜';
                            }
                        @endphp
                        <div class="p-2 rounded text-center flex-fill {{ $cls }}" style="min-width: 100px;">
                            <div>{{ $icon }}</div>
                            <small>{{ $statusLabels[$status] ?? $status }}</small>
                        </div>
                    @endforeach
                </div>

                <div class="progress" style="height: 20px;">
                    <div class="progress-bar bg-success" role="progressbar"
                        style="width: {{ $currentIndex > 0 ? ($currentIndex / (count($publicData['statuses']) - 1)) * 100 : 0 }}%">
                    </div>
                </div>
                <p class="text-center mt-2 fw-semibold">
                    Estado actual: <span class="badge bg-primary fs-6">{{ $statusLabels[$publicData['status']] ?? $publicData['status'] }}</span>
                </p>
            </div>
        </div>

        {{-- Status History --}}
        @if(count($publicData['status_history']) > 0)
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Historial de estados</h5>
            </div>
            <ul class="list-group list-group-flush">
                @foreach($publicData['status_history'] as $h)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $statusLabels[$h['to_status']] ?? $h['to_status'] }}</span>
                        <small class="text-muted">{{ $h['changed_at'] }}</small>
                    </li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="text-center">
            <a href="{{ route('tracking.index') }}" class="btn btn-outline-secondary">← Consultar otra orden</a>
        </div>
    </div>
</div>
@endsection
