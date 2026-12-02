<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;
    protected $fillable = ['name', 'slug', 'description', 'icon', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function services() { return $this->hasMany(Service::class); }
}
