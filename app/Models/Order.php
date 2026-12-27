<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = ['id'];

protected $casts = ['order_date' => 'datetime'];

public function customer()     { return $this->belongsTo(User::class, 'user_id'); }
public function items()        { return $this->hasMany(OrderItem::class); }
public function payment()      { return $this->hasOne(Payment::class); }
public function confirmation() { return $this->hasOne(OrderConfirmation::class); }
public function shipment()     { return $this->hasOne(Shipment::class); }
public function cancellation() { return $this->hasOne(OrderCancellation::class); }
public function histories()    { return $this->hasMany(OrderStatusHistory::class); }
}