<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrderBelongsToTechnician
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== 'technician') {
            return $next($request);
        }

        // Try to resolve the order directly from route parameters present
        // in non-shallow URLs (e.g. tecnico/ordenes/{orden}/diagnostico/create).
        $order = $request->route('order') ?? $request->route('orden');

        // If it came as a raw string/int (not yet model-bound), load it.
        if ($order && !($order instanceof \App\Models\ServiceOrder)) {
            $order = \App\Models\ServiceOrder::find($order);
        }

        // On shallow URLs (e.g. tecnico/diagnostico/{diagnostico}) the parent
        // order parameter is absent. Resolve it from the bound sub-resource model.
        if (!$order) {
            foreach (['diagnostico', 'reparacion', 'repuesto', 'manoobra'] as $param) {
                $sub = $request->route($param);
                if ($sub && method_exists($sub, 'serviceOrder')) {
                    $order = $sub->serviceOrder;
                    break;
                }
            }
        }

        if ($order && $order->technician_id !== $user->id) {
            abort(403, 'Esta orden no te está asignada.');
        }

        return $next($request);
    }
}
