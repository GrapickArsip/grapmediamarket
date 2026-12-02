<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use SoftDeletes;
    protected $fillable=['code','type','value','minimum_total','starts_at','expires_at','usage_limit','used_count','is_active'];
    protected $casts=['value'=>'decimal:2','minimum_total'=>'decimal:2','starts_at'=>'datetime','expires_at'=>'datetime','is_active'=>'boolean'];
}
