<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrderBelongsToTechnician
{
    public function handle(Request $request, Closure $next): Response
    {
        $order = $request->route('order') ?? $request->route('orden');
        $user  = $request->user();

        if ($user && $user->role === 'technician' && $order && $order->technician_id !== $user->id) {
            abort(403, 'Esta orden no te está asignada.');
        }

        return $next($request);
    }
}
