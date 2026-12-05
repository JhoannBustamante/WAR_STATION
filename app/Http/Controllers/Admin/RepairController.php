<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Technician\StoreRepairRequest;
use App\Http\Requests\Technician\UpdateRepairRequest;
use App\Models\Repair;
use App\Models\ServiceOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RepairController extends Controller
{
    public function create(ServiceOrder $orden): View
    {
        return view('admin.repairs.create', ['order' => $orden]);
    }

    public function store(StoreRepairRequest $request, ServiceOrder $orden): RedirectResponse
    {
        $data = $request->validated();
        $data['service_order_id'] = $orden->id;
        $data['repaired_by']      = auth()->id();

        Repair::create($data);

        return redirect()->route('admin.ordenes.show', $orden)
            ->with('success', 'Reparación registrada correctamente.');
    }

    public function show(Repair $reparacion): View
    {
        $reparacion->load(['serviceOrder', 'repairedBy']);
        return view('admin.repairs.show', ['repair' => $reparacion]);
    }

    public function edit(Repair $reparacion): View
    {
        return view('admin.repairs.edit', ['repair' => $reparacion]);
    }

    public function update(UpdateRepairRequest $request, Repair $reparacion): RedirectResponse
    {
        $reparacion->update($request->validated());
        return redirect()->route('admin.ordenes.show', $reparacion->service_order_id)
            ->with('success', 'Reparación actualizada correctamente.');
    }
}
