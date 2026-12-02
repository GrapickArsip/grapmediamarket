<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectFile extends Model
{
    protected $fillable=['order_id','uploaded_by','name','path','type'];
    public function order(){ return $this->belongsTo(Order::class); }
}
