<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnostic extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_order_id',
        'diagnosed_by',
        'findings',
        'recommended_action',
        'diagnosis_date',
    ];

    protected function casts(): array
    {
        return [
            'diagnosis_date' => 'date',
        ];
    }

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class);
    }

    public function diagnosedBy()
    {
        return $this->belongsTo(User::class, 'diagnosed_by');
    }
}
