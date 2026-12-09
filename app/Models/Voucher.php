<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'merchant_id', 'title', 'description', 'discount_label',
        'quota', 'claimed_count', 'max_claim_days', 'max_use_days',
        'valid_until', 'status'
    ];

    protected $casts = [
        'valid_until' => 'datetime',
    ];

    public function merchant()
    {
        return $this->belongsTo(User::class, 'merchant_id');
    }

    public function claims()
    {
        return $this->hasMany(VoucherClaim::class);
    }
}