<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentNotification extends Model
{
    protected $fillable=['order_id','transaction_id','signature','payload','is_valid'];
    protected $casts=['payload'=>'array','is_valid'=>'boolean'];
}
