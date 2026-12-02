<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectBrief extends Model
{
    protected $fillable=['order_id','brief','answers'];
    protected $casts=['answers'=>'array'];
    public function order(){ return $this->belongsTo(Order::class); }
}
