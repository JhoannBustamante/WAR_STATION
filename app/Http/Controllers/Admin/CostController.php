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
    public function show(ServiceOrder $orden): View
    {
        $orden->load(['cost', 'orderParts', 'labor']);
        return view('admin.orders.costs', ['orden' => $orden]);
    }

    public function update(StoreCostRequest $request, ServiceOrder $orden, CostCalculatorService $costService): RedirectResponse
    {
        $orden->cost()->updateOrCreate(
            ['service_order_id' => $orden->id],
            [
                'other_costs'        => $request->input('other_costs'),
                'other_costs_detail' => $request->input('other_costs_detail'),
            ]
        );

        $costService->recalculate($orden->fresh());

        return back()->with('success', 'Costos actualizados correctamente.');
    }
}
