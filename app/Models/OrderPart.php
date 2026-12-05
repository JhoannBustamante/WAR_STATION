<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderPart extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_order_id',
        'part_id',
        'part_name',
        'quantity',
        'unit_cost',
        'subtotal',
        'notes',
        'added_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity'  => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'subtotal'  => 'decimal:2',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (OrderPart $orderPart) {
            $orderPart->subtotal = $orderPart->quantity * $orderPart->unit_cost;
        });
    }

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class);
    }

    public function part()
    {
        return $this->belongsTo(Part::class);
    }

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
