<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\TrackingSearchRequest;
use App\Models\ServiceOrder;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TrackingController extends Controller
{
    public function index(): View
    {
        return view('tracking.index');
    }

    public function search(TrackingSearchRequest $request): RedirectResponse
    {
        return redirect()->route('tracking.show', strtoupper($request->input('tracking_code')));
    }

    public function show(string $code): View
    {
        $order = ServiceOrder::where('tracking_code', strtoupper($code))
            ->with(['equipment', 'statusHistory'])
            ->first();

        if (!$order) {
            return view('tracking.index')->with('error', 'Código no encontrado. Verifique el código e intente nuevamente.');
        }

        $statuses = [
            'recibido',
            'en_diagnostico',
            'en_reparacion',
            'esperando_repuesto',
            'reparado',
            'listo_para_entrega',
            'entregado',
        ];

        $currentIndex = array_search($order->status, $statuses);

        $publicData = [
            'order_number'       => $order->order_number,
            'tracking_code'      => $order->tracking_code,
            'equipment_type'     => $order->equipment->type,
            'equipment_brand'    => $order->equipment->brand,
            'equipment_model'    => $order->equipment->model,
            'reported_problem'   => $order->reported_problem,
            'status'             => $order->status,
            'customer_notes'     => $order->customer_notes,
            'estimated_delivery' => $order->estimated_delivery?->format('d/m/Y'),
            'statuses'           => $statuses,
            'current_index'      => $currentIndex,
            'status_history'     => $order->statusHistory->map(fn($h) => [
                'to_status'  => $h->to_status,
                'changed_at' => $h->changed_at->format('d/m/Y H:i'),
            ]),
        ];

        return view('tracking.result', compact('publicData'));
    }
}
