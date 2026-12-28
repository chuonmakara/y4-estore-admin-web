<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['collected_at' => 'datetime', 'refunded_at' => 'datetime'];

    public function order()     { return $this->belongsTo(Order::class); }
    public function approvals() { return $this->hasMany(PaymentApproval::class); }
}