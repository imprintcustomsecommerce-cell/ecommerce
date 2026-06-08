<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImagePair extends Model
{
    protected $fillable = [
        'product_id', 'image_url_default', 'image_url_hover', 
        'alt_text', 'display_order'
    ];
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}