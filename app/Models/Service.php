<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;
    protected $fillable = ['category_id','name','slug','short_description','description','price','duration','revision_count','features','thumbnail','is_featured','is_active'];
    protected $casts = ['features' => 'array', 'price' => 'decimal:2', 'is_featured' => 'boolean', 'is_active' => 'boolean'];
    public function category() { return $this->belongsTo(Category::class); }
    public function images() { return $this->hasMany(ServiceImage::class); }
}
