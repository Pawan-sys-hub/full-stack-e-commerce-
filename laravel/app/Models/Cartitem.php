<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cartitem extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    // Each cart item belongs to a cart
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }
    // Each cart item belongs to a product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Each cart item belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
