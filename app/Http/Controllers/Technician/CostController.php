<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\ServiceOrder;
use Illuminate\View\View;

class CostController extends Controller
{
    public function show(ServiceOrder $order): View
    {
        $order->load(['cost', 'orderParts', 'labor']);
        return view('technician.orders.show', ['orden' => $order]);
    }
}
