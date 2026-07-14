<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
        "order_number",
        "full_name",
        "phone",
        "address",
        "email",
        "shipping_method",
        "status",
        "subtotal",
    ];

    // Each order belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // An order can have many order items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
