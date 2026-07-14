<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A cart can have many cart items
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
