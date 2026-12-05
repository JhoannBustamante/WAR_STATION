<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCostRequest;
use App\Models\ServiceOrder;
use App\Services\CostCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CostController extends Controller
{
    public function show(ServiceOrder $order): View
    {
        $order->load(['cost', 'orderParts', 'labor']);
        return view('admin.orders.costs', compact('order'));
    }

    public function update(StoreCostRequest $request, ServiceOrder $order, CostCalculatorService $costService): RedirectResponse
    {
        $order->cost()->updateOrCreate(
            ['service_order_id' => $order->id],
            [
                'other_costs'        => $request->input('other_costs'),
                'other_costs_detail' => $request->input('other_costs_detail'),
            ]
        );

        $costService->recalculate($order->fresh());

        return back()->with('success', 'Costos actualizados correctamente.');
    }
}
