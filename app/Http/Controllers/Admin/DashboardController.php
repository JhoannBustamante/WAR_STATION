<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalOrders   = ServiceOrder::count();
        $statusCounts  = ServiceOrder::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $ordersToday   = ServiceOrder::whereDate('created_at', today())->count();
        $activeTechs   = User::active()->technicians()->count();

        return view('admin.dashboard', compact(
            'totalOrders',
            'statusCounts',
            'ordersToday',
            'activeTechs'
        ));
    }
}
