<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePartCatalogRequest;
use App\Models\Part;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PartCatalogController extends Controller
{
    public function index(): View
    {
        $parts = Part::orderBy('name')->paginate(20);
        return view('admin.parts-catalog.index', compact('parts'));
    }

    public function create(): View
    {
        return view('admin.parts-catalog.create');
    }

    public function store(StorePartCatalogRequest $request): RedirectResponse
    {
        Part::create($request->validated());
        return redirect()->route('admin.catalogo-repuestos.index')
            ->with('success', 'Repuesto agregado al catálogo.');
    }

    public function show(Part $catalogoRepuesto): View
    {
        return view('admin.parts-catalog.show', ['part' => $catalogoRepuesto]);
    }

    public function edit(Part $catalogoRepuesto): View
    {
        return view('admin.parts-catalog.edit', ['part' => $catalogoRepuesto]);
    }

    public function update(StorePartCatalogRequest $request, Part $catalogoRepuesto): RedirectResponse
    {
        $catalogoRepuesto->update($request->validated());
        return redirect()->route('admin.catalogo-repuestos.index')
            ->with('success', 'Repuesto actualizado correctamente.');
    }

    public function destroy(Part $catalogoRepuesto): RedirectResponse
    {
        $catalogoRepuesto->delete();
        return redirect()->route('admin.catalogo-repuestos.index')
            ->with('success', 'Repuesto eliminado del catálogo.');
    }
}
