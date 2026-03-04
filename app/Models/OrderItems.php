<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;
use App\Models\Post;

class OrderItems extends Model
{
protected $fillable = [
    'users_id',
    'order_id',
    'posts_id',
    'quantity',
    'price',
];

    public function order()
{
    return $this->belongsTo(Order::class);
}

public function post()
{
    return $this->belongsTo(Post::class, 'posts_id');
}
}
