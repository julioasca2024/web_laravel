<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'category', 'image', 'price', 'currency', 'active'];
    protected $casts = ['price' => 'decimal:2', 'active' => 'boolean'];
}
