<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    protected $fillable = [

        'tracking_code',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_address',
        'clothing_image',
        'weight',
        'total_price',
        'status',
        'order_date',
        'finish_date',
        'notes'

    ];
}
