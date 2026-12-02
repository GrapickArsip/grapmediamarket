<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable=['title','slug','description','image','url','is_featured'];
    protected $casts=['is_featured'=>'boolean'];
}
