<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\ServiceOrder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $orders = ServiceOrder::where('technician_id', auth()->id())
            ->with(['customer', 'equipment', 'cost'])
            ->orderBy('id', 'desc')
            ->get();

        return view('technician.dashboard', compact('orders'));
    }
}
