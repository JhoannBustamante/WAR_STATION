<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Labor extends Model
{
    use HasFactory;

    protected $table = 'labor';

    protected $fillable = [
        'service_order_id',
        'description',
        'hours',
        'rate_per_hour',
        'flat_cost',
        'subtotal',
        'performed_by',
    ];

    protected function casts(): array
    {
        return [
            'hours'        => 'decimal:2',
            'rate_per_hour'=> 'decimal:2',
            'flat_cost'    => 'decimal:2',
            'subtotal'     => 'decimal:2',
        ];
    }

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class);
    }

    public function performedBy()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
