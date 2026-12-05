<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Http\Requests\Technician\StoreDiagnosticRequest;
use App\Http\Requests\Technician\UpdateDiagnosticRequest;
use App\Models\Diagnostic;
use App\Models\ServiceOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DiagnosticController extends Controller
{
    public function create(ServiceOrder $orden): View
    {
        return view('technician.diagnostics.create', ['order' => $orden]);
    }

    public function store(StoreDiagnosticRequest $request, ServiceOrder $orden): RedirectResponse
    {
        $data = $request->validated();
        $data['service_order_id'] = $orden->id;
        $data['diagnosed_by']     = auth()->id();

        Diagnostic::create($data);

        return redirect()->route('technician.ordenes.show', $orden)
            ->with('success', 'Diagnóstico registrado correctamente.');
    }

    public function show(Diagnostic $diagnostico): View
    {
        $diagnostico->load(['serviceOrder', 'diagnosedBy']);
        return view('technician.diagnostics.show', ['diagnostic' => $diagnostico]);
    }

    public function edit(Diagnostic $diagnostico): View
    {
        return view('technician.diagnostics.edit', ['diagnostic' => $diagnostico]);
    }

    public function update(UpdateDiagnosticRequest $request, Diagnostic $diagnostico): RedirectResponse
    {
        $diagnostico->update($request->validated());
        return redirect()->route('technician.ordenes.show', $diagnostico->service_order_id)
            ->with('success', 'Diagnóstico actualizado correctamente.');
    }
}
