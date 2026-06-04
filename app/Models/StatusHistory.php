<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusHistory extends Model
{
    protected $fillable = [
        'order_id',
        'status',
        'updated_by'
    ];

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }
}
