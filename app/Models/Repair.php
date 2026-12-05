<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repair extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_order_id',
        'repaired_by',
        'work_performed',
        'repair_date',
        'is_successful',
        'failure_reason',
    ];

    protected function casts(): array
    {
        return [
            'repair_date'    => 'date',
            'is_successful'  => 'boolean',
        ];
    }

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class);
    }

    public function repairedBy()
    {
        return $this->belongsTo(User::class, 'repaired_by');
    }
}
