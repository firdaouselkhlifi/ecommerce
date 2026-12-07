<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    public function user()
{
    return $this->belongsTo(User::class);
}

public function cartItems()
{
    return $this->hasMany(CartItem::class);
}

public function getTotalPrice()
{
    $total = 0;
    foreach ($this->cartItems as $item) {
        $total += $item->quantity * $item->product->price;
    }
    return $total;
}
}
