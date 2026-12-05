<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $technicians = User::active()->technicians()->orderBy('name')->get();
        $statuses = [
            'recibido', 'en_diagnostico', 'en_reparacion',
            'esperando_repuesto', 'reparado', 'listo_para_entrega', 'entregado',
        ];
        return view('admin.reports.index', compact('technicians', 'statuses'));
    }

    public function orders(Request $request): View
    {
        $query = ServiceOrder::with(['customer', 'equipment', 'technician']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($techId = $request->input('technician_id')) {
            $query->where('technician_id', $techId);
        }

        if ($from = $request->input('date_from')) {
            $query->whereDate('received_at', '>=', $from);
        }

        if ($to = $request->input('date_to')) {
            $query->whereDate('received_at', '<=', $to);
        }

        $orders      = $query->orderBy('id', 'desc')->paginate(50)->withQueryString();
        $technicians = User::active()->technicians()->orderBy('name')->get();
        $statuses    = [
            'recibido', 'en_diagnostico', 'en_reparacion',
            'esperando_repuesto', 'reparado', 'listo_para_entrega', 'entregado',
        ];

        return view('admin.reports.orders', compact('orders', 'technicians', 'statuses'));
    }

    public function technicians(Request $request): View
    {
        $technicians = User::technicians()->withCount([
            'ordersAsTechnician',
            'ordersAsTechnician as completed_orders' => function ($q) {
                $q->where('status', 'entregado');
            },
            'ordersAsTechnician as pending_orders' => function ($q) {
                $q->whereNotIn('status', ['entregado', 'recibido']);
            },
        ])->orderBy('name')->get();

        return view('admin.reports.technicians', compact('technicians'));
    }
}
