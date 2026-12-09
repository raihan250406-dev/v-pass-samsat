<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Taxpayer extends Authenticatable
{
    protected $fillable = [
        'nopol',
        'chassis_last_5',
        'owner_name',
        'tax_paid_date',
    ];

    protected $casts = [
        'tax_paid_date' => 'date',
    ];

    public function claims()
    {
        return $this->hasMany(VoucherClaim::class);
    }
}