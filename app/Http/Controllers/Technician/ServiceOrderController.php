<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\ServiceOrder;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceOrderController extends Controller
{
    public function index(): View
    {
        $orders = ServiceOrder::where('technician_id', auth()->id())
            ->with(['customer', 'equipment'])
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('technician.orders.index', compact('orders'));
    }

    public function show(ServiceOrder $orden): View
    {
        $orden->load([
            'customer', 'equipment', 'technician', 'creator',
            'diagnostic.diagnosedBy', 'repair.repairedBy',
            'orderParts.part', 'orderParts.addedBy',
            'labor.performedBy',
            'cost',
            'statusHistory.changedBy',
        ]);

        return view('technician.orders.show', compact('orden'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, ServiceOrder $order, OrderStatusService $statusService): RedirectResponse
    {
        try {
            $statusService->transition(
                $order,
                $request->input('status'),
                auth()->user(),
                $request->input('notes')
            );
            return back()->with('success', 'Estado actualizado correctamente.');
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
