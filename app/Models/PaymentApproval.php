<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentApproval extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['approval_date' => 'datetime'];

    public function admin() { return $this->belongsTo(User::class, 'admin_id'); }
}