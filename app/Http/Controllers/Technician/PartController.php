<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Http\Requests\Technician\StoreOrderPartRequest;
use App\Models\OrderPart;
use App\Models\Part;
use App\Models\ServiceOrder;
use App\Services\CostCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PartController extends Controller
{
    public function index(ServiceOrder $orden): View
    {
        $orden->load(['orderParts.part', 'orderParts.addedBy']);
        return view('technician.order-parts.index', ['order' => $orden]);
    }

    public function create(ServiceOrder $orden): View
    {
        $parts = Part::where('is_active', true)->orderBy('name')->get();
        return view('technician.order-parts.create', ['order' => $orden, 'parts' => $parts]);
    }

    public function store(StoreOrderPartRequest $request, ServiceOrder $orden, CostCalculatorService $costService): RedirectResponse
    {
        $data = $request->validated();
        $data['service_order_id'] = $orden->id;
        $data['added_by']         = auth()->id();

        OrderPart::create($data);
        $costService->recalculate($orden);

        return redirect()->route('technician.ordenes.show', $orden)
            ->with('success', 'Repuesto agregado correctamente.');
    }

    public function edit(OrderPart $repuesto): View
    {
        $parts = Part::where('is_active', true)->orderBy('name')->get();
        return view('technician.order-parts.edit', ['orderPart' => $repuesto, 'parts' => $parts]);
    }

    public function update(StoreOrderPartRequest $request, OrderPart $repuesto, CostCalculatorService $costService): RedirectResponse
    {
        $repuesto->update($request->validated());
        $costService->recalculate($repuesto->serviceOrder);

        return redirect()->route('technician.ordenes.show', $repuesto->service_order_id)
            ->with('success', 'Repuesto actualizado correctamente.');
    }

    public function destroy(OrderPart $repuesto, CostCalculatorService $costService): RedirectResponse
    {
        $orderId = $repuesto->service_order_id;
        $order   = $repuesto->serviceOrder;
        $repuesto->delete();
        $costService->recalculate($order);

        return redirect()->route('technician.ordenes.show', $orderId)
            ->with('success', 'Repuesto eliminado correctamente.');
    }
}
