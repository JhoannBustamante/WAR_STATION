<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCustomerRequest;
use App\Http\Requests\Admin\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Customer::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('document_number', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('admin.customers.create');
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $customer = Customer::create($request->validated());
        return redirect()->route('admin.clientes.show', $customer)
            ->with('success', 'Cliente creado correctamente.');
    }

    public function show(Customer $cliente): View
    {
        $cliente->load(['equipment', 'serviceOrders.statusHistory', 'serviceOrders.technician']);
        return view('admin.customers.show', ['customer' => $cliente]);
    }

    public function edit(Customer $cliente): View
    {
        return view('admin.customers.edit', ['customer' => $cliente]);
    }

    public function update(UpdateCustomerRequest $request, Customer $cliente): RedirectResponse
    {
        $cliente->update($request->validated());
        return redirect()->route('admin.clientes.show', $cliente)
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Customer $cliente): RedirectResponse
    {
        $cliente->delete();
        return redirect()->route('admin.clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }

    public function history(Customer $customer): View
    {
        $customer->load(['equipment', 'serviceOrders.statusHistory', 'serviceOrders.technician', 'serviceOrders.equipment']);
        return view('admin.customers.show', compact('customer'));
    }
}
