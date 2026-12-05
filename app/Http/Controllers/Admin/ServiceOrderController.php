<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceOrderRequest;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Http\Requests\Admin\UpdateServiceOrderRequest;
use App\Models\Customer;
use App\Models\Equipment;
use App\Models\ServiceOrder;
use App\Models\User;
use App\Services\OrderStatusService;
use App\Services\TrackingCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceOrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = ServiceOrder::with(['customer', 'equipment', 'technician']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $orders = $query->orderBy('id', 'desc')->paginate(20)->withQueryString();

        $statuses = [
            'recibido', 'en_diagnostico', 'en_reparacion',
            'esperando_repuesto', 'reparado', 'listo_para_entrega', 'entregado',
        ];

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function create(): View
    {
        $customers   = Customer::where('is_active', true)->orderBy('name')->get();
        $equipment   = Equipment::with('customer')->orderBy('id', 'desc')->get();
        $technicians = User::active()->technicians()->orderBy('name')->get();
        return view('admin.orders.create', compact('customers', 'equipment', 'technicians'));
    }

    public function store(StoreServiceOrderRequest $request, TrackingCodeService $trackingService): RedirectResponse
    {
        $data = $request->validated();
        $data['tracking_code'] = $trackingService->generate();
        $data['created_by']    = auth()->id();

        $order = ServiceOrder::create($data);

        return redirect()->route('admin.ordenes.show', $order)
            ->with('success', 'Orden de servicio creada. Código: ' . $order->tracking_code);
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

        $statuses = [
            'recibido', 'en_diagnostico', 'en_reparacion',
            'esperando_repuesto', 'reparado', 'listo_para_entrega', 'entregado',
        ];

        $technicians = User::active()->technicians()->orderBy('name')->get();

        return view('admin.orders.show', compact('orden', 'statuses', 'technicians'));
    }

    public function edit(ServiceOrder $orden): View
    {
        $customers   = Customer::where('is_active', true)->orderBy('name')->get();
        $equipment   = Equipment::with('customer')->orderBy('id', 'desc')->get();
        $technicians = User::active()->technicians()->orderBy('name')->get();
        return view('admin.orders.edit', compact('orden', 'customers', 'equipment', 'technicians'));
    }

    public function update(UpdateServiceOrderRequest $request, ServiceOrder $orden): RedirectResponse
    {
        $orden->update($request->validated());
        return redirect()->route('admin.ordenes.show', $orden)
            ->with('success', 'Orden actualizada correctamente.');
    }

    public function destroy(ServiceOrder $orden): RedirectResponse
    {
        $orden->delete();
        return redirect()->route('admin.ordenes.index')
            ->with('success', 'Orden eliminada correctamente.');
    }

    public function assign(Request $request, ServiceOrder $order): RedirectResponse
    {
        $request->validate([
            'technician_id' => 'required|exists:users,id',
        ]);

        $tech = User::findOrFail($request->input('technician_id'));

        if ($tech->role !== 'technician') {
            return back()->with('error', 'El usuario seleccionado no es un técnico.');
        }

        $order->update(['technician_id' => $tech->id]);

        return back()->with('success', 'Técnico asignado correctamente.');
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
