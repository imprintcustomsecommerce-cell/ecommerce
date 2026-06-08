<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_code', 'title', 'price', 'category', 
        'description', 'is_featured'
    ];
    
    protected $casts = [
        'is_featured' => 'boolean',
        'price' => 'decimal:2'
    ];
    
    public function imagePair()
    {
        return $this->hasOne(ProductImagePair::class);
    }
    
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}