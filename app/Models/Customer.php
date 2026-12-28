<?php

namespace App\Models;

class Customer extends User
{
    protected $table = 'users';

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }
}