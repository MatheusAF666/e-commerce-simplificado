<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;

class Product extends Model
{
    protected $guarded = [];

    public function OrderItem(){
        return $this->hasMany(OrderItem::class);
    }
        
        
    
}
