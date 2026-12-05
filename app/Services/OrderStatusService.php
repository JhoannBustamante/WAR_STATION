<?php

namespace App\Services;

use App\Models\OrderStatusHistory;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderStatusService
{
    private const TRANSITIONS = [
        'recibido'           => ['en_diagnostico'],
        'en_diagnostico'     => ['en_reparacion', 'esperando_repuesto'],
        'en_reparacion'      => ['esperando_repuesto', 'reparado'],
        'esperando_repuesto' => ['en_reparacion'],
        'reparado'           => ['listo_para_entrega'],
        'listo_para_entrega' => ['entregado'],
        'entregado'          => [],
    ];

    public function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::TRANSITIONS[$from] ?? []);
    }

    public function getValidTransitions(string $from): array
    {
        return self::TRANSITIONS[$from] ?? [];
    }

    public function transition(ServiceOrder $order, string $toStatus, User $changedBy, ?string $notes = null): void
    {
        if (!$this->canTransition($order->status, $toStatus)) {
            throw new \InvalidArgumentException(
                "Transición inválida: de '{$order->status}' a '{$toStatus}'."
            );
        }

        DB::transaction(function () use ($order, $toStatus, $changedBy, $notes) {
            $fromStatus = $order->status;

            $order->update([
                'status'       => $toStatus,
                'delivered_at' => $toStatus === 'entregado' ? now() : $order->delivered_at,
            ]);

            OrderStatusHistory::create([
                'service_order_id' => $order->id,
                'changed_by'       => $changedBy->id,
                'from_status'      => $fromStatus,
                'to_status'        => $toStatus,
                'notes'            => $notes,
                'changed_at'       => now(),
            ]);
        });
    }
}
