<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title',
        'description',
        'price',
        'default_image',
        'hover_image',
        'alt_text',
        'category_id'
    ];
    
    // Add this relationship
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}