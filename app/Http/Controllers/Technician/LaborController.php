<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Http\Requests\Technician\StoreLaborRequest;
use App\Models\Labor;
use App\Models\ServiceOrder;
use App\Services\CostCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LaborController extends Controller
{
    public function index(ServiceOrder $orden): View
    {
        $orden->load(['labor.performedBy']);
        return view('technician.labor.index', ['order' => $orden]);
    }

    public function create(ServiceOrder $orden): View
    {
        return view('technician.labor.create', ['order' => $orden]);
    }

    public function store(StoreLaborRequest $request, ServiceOrder $orden, CostCalculatorService $costService): RedirectResponse
    {
        $data = $request->validated();
        $data['service_order_id'] = $orden->id;
        $data['performed_by']     = auth()->id();

        if ($request->filled('hours') && $request->filled('rate_per_hour')) {
            $data['subtotal'] = $data['hours'] * $data['rate_per_hour'];
        } else {
            $data['subtotal'] = $data['flat_cost'] ?? 0;
        }

        Labor::create($data);
        $costService->recalculate($orden);

        return redirect()->route('technician.ordenes.show', $orden)
            ->with('success', 'Mano de obra registrada correctamente.');
    }

    public function edit(Labor $manoobra): View
    {
        return view('technician.labor.edit', ['labor' => $manoobra]);
    }

    public function update(StoreLaborRequest $request, Labor $manoobra, CostCalculatorService $costService): RedirectResponse
    {
        $data = $request->validated();

        if ($request->filled('hours') && $request->filled('rate_per_hour')) {
            $data['subtotal'] = $data['hours'] * $data['rate_per_hour'];
        } else {
            $data['subtotal'] = $data['flat_cost'] ?? 0;
        }

        $manoobra->update($data);
        $costService->recalculate($manoobra->serviceOrder);

        return redirect()->route('technician.ordenes.show', $manoobra->service_order_id)
            ->with('success', 'Mano de obra actualizada correctamente.');
    }

    public function destroy(Labor $manoobra, CostCalculatorService $costService): RedirectResponse
    {
        $orderId = $manoobra->service_order_id;
        $order   = $manoobra->serviceOrder;
        $manoobra->delete();
        $costService->recalculate($order);

        return redirect()->route('technician.ordenes.show', $orderId)
            ->with('success', 'Mano de obra eliminada correctamente.');
    }
}
