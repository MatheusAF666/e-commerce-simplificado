<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;
use App\Models\User;

class Order extends Model
{
    protected $guarded = [];

    public function OrderItem(){
        return $this->hasMany(OrderItem::class);
    }
    public function User(){
        return $this->belongsTo(User::class);
    }
}
