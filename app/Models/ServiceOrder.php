<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'tracking_code',
        'customer_id',
        'equipment_id',
        'technician_id',
        'created_by',
        'reported_problem',
        'status',
        'estimated_delivery',
        'customer_notes',
        'internal_notes',
        'received_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'estimated_delivery' => 'date',
            'received_at'        => 'datetime',
            'delivered_at'       => 'datetime',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::created(function (ServiceOrder $order) {
            $order->updateQuietly([
                'order_number' => 'SO-' . now()->year . '-' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
            ]);

            Cost::create(['service_order_id' => $order->id]);

            OrderStatusHistory::create([
                'service_order_id' => $order->id,
                'changed_by'       => $order->created_by,
                'from_status'      => null,
                'to_status'        => 'recibido',
                'changed_at'       => now(),
            ]);
        });
    }

    // Relationships

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function diagnostic()
    {
        return $this->hasOne(Diagnostic::class);
    }

    public function repair()
    {
        return $this->hasOne(Repair::class);
    }

    public function orderParts()
    {
        return $this->hasMany(OrderPart::class);
    }

    public function labor()
    {
        return $this->hasMany(Labor::class);
    }

    public function cost()
    {
        return $this->hasOne(Cost::class);
    }
}
