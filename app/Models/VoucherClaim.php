<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoucherClaim extends Model
{
    protected $fillable = [
        'taxpayer_id', 'voucher_id', 'redeem_code',
        'status', 'claimed_at', 'use_deadline', 'used_at'
    ];

    protected $casts = [
        'claimed_at' => 'datetime',
        'use_deadline' => 'datetime',
        'used_at' => 'datetime',
    ];

    public function taxpayer()
    {
        return $this->belongsTo(Taxpayer::class);
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }
}