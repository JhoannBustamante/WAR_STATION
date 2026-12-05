<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEquipmentRequest;
use App\Http\Requests\Admin\UpdateEquipmentRequest;
use App\Models\Customer;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(): View
    {
        $equipment = Equipment::with('customer')->orderBy('id', 'desc')->paginate(20);
        return view('admin.equipment.index', compact('equipment'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        $selectedCustomer = $request->query('customer_id') ? Customer::find($request->query('customer_id')) : null;
        return view('admin.equipment.create', compact('customers', 'selectedCustomer'));
    }

    public function store(StoreEquipmentRequest $request): RedirectResponse
    {
        $equip = Equipment::create($request->validated());
        return redirect()->route('admin.equipos.show', $equip)
            ->with('success', 'Equipo registrado correctamente.');
    }

    public function show(Equipment $equipo): View
    {
        $equipo->load(['customer', 'serviceOrders.technician']);
        return view('admin.equipment.show', ['equipment' => $equipo]);
    }

    public function edit(Equipment $equipo): View
    {
        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        return view('admin.equipment.edit', ['equipment' => $equipo, 'customers' => $customers]);
    }

    public function update(UpdateEquipmentRequest $request, Equipment $equipo): RedirectResponse
    {
        $equipo->update($request->validated());
        return redirect()->route('admin.equipos.show', $equipo)
            ->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipment $equipo): RedirectResponse
    {
        $equipo->delete();
        return redirect()->route('admin.equipos.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }
}
