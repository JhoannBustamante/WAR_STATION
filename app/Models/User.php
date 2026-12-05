<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password'  => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relationships

    public function ordersAsTechnician()
    {
        return $this->hasMany(ServiceOrder::class, 'technician_id');
    }

    public function ordersAsCreator()
    {
        return $this->hasMany(ServiceOrder::class, 'created_by');
    }

    public function diagnostics()
    {
        return $this->hasMany(Diagnostic::class, 'diagnosed_by');
    }

    public function repairs()
    {
        return $this->hasMany(Repair::class, 'repaired_by');
    }

    public function orderParts()
    {
        return $this->hasMany(OrderPart::class, 'added_by');
    }

    public function laborEntries()
    {
        return $this->hasMany(Labor::class, 'performed_by');
    }

    // Local scopes

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeTechnicians($query)
    {
        return $query->where('role', 'technician');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
