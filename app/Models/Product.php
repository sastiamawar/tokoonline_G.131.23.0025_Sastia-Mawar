<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $table = 'products';

    protected $fillable = [
        'produk_name',
        'produk_code',
        'price',
        'tanggal_masuk',
        'quantity',
        'product_description_short',
        'product_description_long'
    ];

    public function categories(){
        return $this->belongsToMany(Category::class, 'product_categories');
    }
    
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'product_tags', 'product_id', 'tag_id');
    }
}