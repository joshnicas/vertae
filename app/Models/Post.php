<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'stock',
        'status',
        'badge',
        'image',
    ];

    public function orderItems()
{
    return $this->hasMany(OrderItem::class, 'posts_id');
}
}
