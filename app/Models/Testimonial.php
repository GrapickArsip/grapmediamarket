<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable=['customer_name','position','content','rating','is_active'];
    protected $casts=['rating'=>'integer','is_active'=>'boolean'];
}
