<?php

namespace App\Services;

use App\Models\Cost;
use App\Models\ServiceOrder;

class CostCalculatorService
{
    public function recalculate(ServiceOrder $order): void
    {
        $partsTotal = $order->orderParts()->sum('subtotal');
        $laborTotal = $order->labor()->sum('subtotal');

        Cost::updateOrCreate(
            ['service_order_id' => $order->id],
            [
                'parts_total'   => $partsTotal,
                'labor_total'   => $laborTotal,
                'total'         => $partsTotal + $laborTotal + ($order->cost?->other_costs ?? 0),
                'calculated_at' => now(),
            ]
        );
    }
}
