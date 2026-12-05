<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cost extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_order_id',
        'parts_total',
        'labor_total',
        'other_costs',
        'other_costs_detail',
        'total',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'parts_total'    => 'decimal:2',
            'labor_total'    => 'decimal:2',
            'other_costs'    => 'decimal:2',
            'total'          => 'decimal:2',
            'calculated_at'  => 'datetime',
        ];
    }

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class);
    }
}
