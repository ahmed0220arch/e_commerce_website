<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'image', 'title', 'description', 'price', 'discount_price', 'Qty'];

    public function category_product(){
        return $this->belongsTo(Category::class,"category_id","id");
    }
}
