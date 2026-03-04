<?php

namespace App\Models;

use App\Models\User;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Model;


class Order extends Model
{
protected $fillable = [
    'users_id',
    'total_amount',
    'status',
];

public function User()
{
    return $this->belongsTo(User::class);
}

public function items()
{
    return $this->hasMany(OrderItem::class);
}
}
