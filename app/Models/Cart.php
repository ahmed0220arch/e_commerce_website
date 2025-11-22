<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'name', 'email', 'product_id', 'price', 'title', 'image', 'Qty'];
}
